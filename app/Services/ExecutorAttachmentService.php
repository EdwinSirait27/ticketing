<?php

namespace App\Services;

use App\Helpers\StorageHelper;
use App\Jobs\UploadAttachmentToS3ForExecutor;
use App\Models\TicketExecutorAttachment;
use App\Models\Tickets;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExecutorAttachmentService
{
    public const MAX_FILES = 10;

    // Aturan validasi file bukti pengerjaan (dipakai upload AJAX dan saat ambil tiket)
    public const FILE_RULES = ['required', 'file', 'max:5048', 'mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,zip,txt'];

    public static function existingCount(Tickets $ticket): int
    {
        return TicketExecutorAttachment::where('ticket_id', $ticket->id)->count();
    }

    /**
     * Simpan file ke temp lokal, buat record, lalu antre upload ke S3.
     *
     * @param  UploadedFile[]  $files
     * @return TicketExecutorAttachment[]
     */
    public static function store(Tickets $ticket, User $user, array $files): array
    {
        $existingCount = self::existingCount($ticket);
        $username      = Str::slug($user->username ?? $user->id);
        $s3Folder      = "tix-executor-attachments/{$username}";
        $date          = now()->format('Y-m-d');
        $title         = Str::slug($ticket->title);
        $attachments   = [];

        foreach (array_values($files) as $index => $file) {
            $fileName = StorageHelper::attachmentFileName($username, $date, $title, $existingCount + $index + 1, $file);

            $tempPath = Storage::disk('local')->putFileAs("temp-attachments/{$username}", $file, $fileName);

            if (!$tempPath) {
                Log::error('EXECUTOR_ATTACHMENT_TEMP_FAILED', [
                    'ticket_id'     => $ticket->id,
                    'original_name' => $file->getClientOriginalName(),
                ]);
                continue;
            }

            try {
                $attachment = TicketExecutorAttachment::create([
                    'id'            => (string) Str::uuid(),
                    'ticket_id'     => $ticket->id,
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
                    'ticket_id' => $ticket->id,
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
                'ticket_id'     => $ticket->id,
                'attachment_id' => $attachment->id,
                'file_name'     => $fileName,
                'user_id'       => $user->id,
            ]);

            $attachments[] = $attachment;
        }

        return $attachments;
    }
}
