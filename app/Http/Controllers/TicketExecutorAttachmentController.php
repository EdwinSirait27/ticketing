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
use App\Jobs\UploadAttachmentToS3ForExecutor;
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
        'files'   => ['nullable', 'array', 'max:10'],
        'files.*' => [
            'required',
            'file',
            'max:5048',
            'mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,zip,txt',
        ],
    ]);

    $ticket = Tickets::findOrFail($ticketId);

    // Executor hanya boleh upload ke tiket yang dia handle
    // Admin boleh upload ke tiket manapun
    if ($user->hasRole('executor') && $ticket->executor_id !== $user->id) {
        abort(403, 'You are not allowed to upload executor attachments for this ticket.');
    }

    // Batasi total bukti pengerjaan per tiket
    $existingCount = TicketExecutorAttachment::where('ticket_id', $ticket->id)->count();
    $uploadCount   = count($request->file('files', []));

    if ($existingCount + $uploadCount > 10) {
        return response()->json([
            'message' => "Cannot upload {$uploadCount} files. Current: {$existingCount}, max: 10.",
        ], 422);
    }

    $username    = Str::slug($user->username ?? $user->id);
    $s3Folder    = "tix-executor-attachments/{$username}";
    $attachments = [];

    foreach ($request->file('files', []) as $index => $file) {
        $date     = now()->format('Y-m-d');
        $title    = Str::slug($ticket->title);
        $suffix   = $existingCount + $index + 1;
        $fileName = StorageHelper::attachmentFileName($username, $date, $title, $suffix, $file);

        $tempPath = Storage::disk('local')->putFileAs(
            "temp-attachments/{$username}",
            $file,
            $fileName
        );

        if (!$tempPath) {
            Log::error('EXECUTOR_ATTACHMENT_TEMP_FAILED', [
                'ticket_id'     => $ticketId,
                'original_name' => $file->getClientOriginalName(),
            ]);
            continue;
        }

        try {
            $attachment = TicketExecutorAttachment::create([
                'id'            => (string) Str::uuid(),
                'ticket_id'     => $ticketId,
                'executor_id'   => $user->id,
                'file_name'     => $fileName,
                'file_path'     => "{$s3Folder}/{$fileName}",
                'original_name' => StorageHelper::safeOriginalName($file->getClientOriginalName()),
                'mime_type'     => $file->getMimeType(),
                'size'          => $file->getSize(),
                'status'        => 'pending',
            ]);
        } catch (\Throwable $e) {
            Log::error('EXECUTOR_ATTACHMENT_CREATE_FAILED', [
                'ticket_id' => $ticketId,
                'error'     => $e->getMessage(),
            ]);
            continue;
        }
        UploadAttachmentToS3ForExecutor::dispatch(
            $attachment->id,
            $tempPath,
            $s3Folder,
            $fileName
        )->onQueue('ticket-heavy');

        Log::info('EXECUTOR_ATTACHMENT_QUEUED', [
            'ticket_id'     => $ticketId,
            'attachment_id' => $attachment->id,
            'file_name'     => $fileName,
            'user_id'       => $user->id,
        ]);

        $attachments[] = [
            'id'            => $attachment->id,
            'original_name' => $attachment->original_name,
            'mime_type'     => $attachment->mime_type,
            'size'          => $attachment->size,
            'status'        => 'pending',
            'uploaded_at'   => $attachment->created_at->toDateTimeString(),
        ];
    }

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
