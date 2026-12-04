<?php

namespace App\Http\Controllers;

use App\Models\TicketExecutorAttachment;
use App\Models\Tickets;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\DriveHelper;
use App\Jobs\DeleteAttachmentFromS3ForExecutor;
use App\Services\ExecutorAttachmentService;
use App\Helpers\StorageHelper;

class TicketExecutorAttachmentController extends Controller
{
  public function store(Request $request, $ticketId): JsonResponse
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    // Hanya admin dan executor yang boleh upload
    if (!$user->hasAnyRole(['admin', 'executor'])) {
        abort(403, 'You are not allowed to upload executor attachments.');
    }

    $request->validate([
        'files'   => ['nullable', 'array', 'max:' . ExecutorAttachmentService::MAX_FILES],
        'files.*' => ExecutorAttachmentService::FILE_RULES,
    ]);

    $ticket = Tickets::findOrFail($ticketId);

    // Executor hanya boleh upload ke tiket yang dia handle
    // Admin boleh upload ke tiket manapun
    if ($user->hasRole('executor') && $ticket->executor_id !== $user->id) {
        abort(403, 'You are not allowed to upload executor attachments for this ticket.');
    }

    // Batasi total bukti pengerjaan per tiket
    $existingCount = ExecutorAttachmentService::existingCount($ticket);
    $uploadCount   = count($request->file('files', []));
    $max           = ExecutorAttachmentService::MAX_FILES;

    if ($existingCount + $uploadCount > $max) {
        return response()->json([
            'message' => "Cannot upload {$uploadCount} files. Current: {$existingCount}, max: {$max}.",
        ], 422);
    }

    $attachments = array_map(fn ($attachment) => [
        'id'            => $attachment->id,
        'original_name' => $attachment->original_name,
        'mime_type'     => $attachment->mime_type,
        'size'          => $attachment->size,
        'status'        => 'pending',
        'uploaded_at'   => $attachment->created_at->toDateTimeString(),
    ], ExecutorAttachmentService::store($ticket, $user, $request->file('files', [])));

    return response()->json([
        'message'     => 'Bukti pengerjaan berhasil diupload.',
        'attachments' => $attachments,
    ], 201);
}

public function destroy($attachmentId): JsonResponse
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    if (!$user->hasAnyRole(['admin', 'executor'])) {
        abort(403, 'You are not allowed to delete executor attachments.');
    }

    $attachment = TicketExecutorAttachment::findOrFail($attachmentId);
    $ticket     = $attachment->ticket;

    if (!$ticket) {
        abort(404, 'Ticket not found.');
    }

    if ($user->hasRole('executor') && $attachment->executor_id !== $user->id) {
        abort(403, 'You are not allowed to delete this attachment.');
    }

    $filePath = $attachment->file_path;
    $attachment->delete();

    DeleteAttachmentFromS3ForExecutor::dispatch($filePath)->onQueue('ticket-heavy');

    Log::info('EXECUTOR_ATTACHMENT_DELETED', [
        'attachment_id' => $attachmentId,
        'ticket_id'     => $ticket->id, // ambil dari relasi
        'file_path'     => $filePath,
        'user_id'       => $user->id,
    ]);

    return response()->json(['success' => true, 'message' => 'Attachment berhasil dihapus.']);
}
// public function signedUrlForExecutor(string $attachmentId)
// {
//     /** @var \App\Models\User $user */
//     $user = Auth::user();

//     $attachment = TicketExecutorAttachment::where('id', $attachmentId)
//         ->where('status', 'uploaded')
//         ->firstOrFail();

//     // Boleh akses: admin, executor, atau pemilik tiket (human)
//     $isTicketOwner = $attachment->ticket?->user_id === $user->id;

//     if (!$isTicketOwner && !$user->hasAnyRole(['admin', 'executor', 'human'])) {
//         abort(403);
//     }

//     $url = Storage::disk('s3')->temporaryUrl(
//         $attachment->file_path,
//         now()->addMinutes(5)
//     );

//     return response()->json([
//         'url'       => $url,
//         'file_name' => $attachment->original_name ?? $attachment->file_name,
//         'mime_type' => $attachment->mime_type,
//     ]);
// }
public function signedUrlForExecutor(string $attachmentId)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $attachment = TicketExecutorAttachment::where('id', $attachmentId)
        ->where('status', 'uploaded')
        ->firstOrFail();

    $this->authorizeView($attachment);

    // URL mengarah ke aplikasi (bukan langsung ke bucket) agar tetap dicek otorisasinya
    $url = route('attachmentsforexecutor.file', $attachment->id);

    return response()->json([
        'url'       => $url,
        'file_name' => $attachment->original_name ?? $attachment->file_name,
        'mime_type' => $attachment->mime_type,
    ]);
}

public function file(string $attachmentId)
{
    $attachment = TicketExecutorAttachment::where('id', $attachmentId)
        ->where('status', 'uploaded')
        ->firstOrFail();

    $this->authorizeView($attachment);

    return StorageHelper::privateFileResponse(
        $attachment->file_path,
        $attachment->mime_type,
        $attachment->original_name ?? $attachment->file_name
    );
}

// Admin & executor boleh lihat semua; human hanya untuk tiket miliknya sendiri
private function authorizeView(TicketExecutorAttachment $attachment): void
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $isTicketOwner = $attachment->ticket?->user_id === $user->id;

    if (!$isTicketOwner && !$user->hasAnyRole(['admin', 'executor'])) {
        abort(403);
    }
}
}
