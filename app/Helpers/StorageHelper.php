<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\HeaderUtils;

class StorageHelper
{
    public static function temporaryPublicUrl(string $path, int $minutes = 5): string
    {
        $url = Storage::disk('s3')->temporaryUrl($path, now()->addMinutes($minutes));

        return str_replace(
            rtrim(config('filesystems.disks.s3.endpoint'), '/'),
            rtrim(config('filesystems.disks.s3.url'), '/'),
            $url
        );
    }

    public static function publicUrl(string $path): string
    {
        $endpoint = rtrim(config('filesystems.disks.s3.url'), '/');
        return $endpoint . '/' . ltrim($path, '/');
    }

    /**
     * Nama file unik untuk attachment. Suffix acak mencegah file saling menimpa
     * (judul tiket sama di hari yang sama / setelah attachment dihapus) dan membuat
     * nama file tidak bisa ditebak. Ekstensi diambil dari isi file, bukan nama kiriman client.
     */
    public static function attachmentFileName(string $username, string $date, string $title, int $suffix, $file): string
    {
        $random = Str::lower(Str::random(10));

        return "{$username}-{$date}-{$title}-{$suffix}-{$random}." . $file->extension();
    }

    // Nama asli dari client hanya untuk ditampilkan: buang karakter kontrol & batasi panjang
    public static function safeOriginalName(string $name): string
    {
        $name = preg_replace('/[\x00-\x1F\x7F]/u', '', $name) ?? '';

        return Str::limit(basename($name), 200, '') ?: 'attachment';
    }

    // Hanya tipe ini yang boleh ditampilkan inline (preview), sisanya dipaksa download
    private const INLINE_MIMES = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];

    /**
     * Stream file private dari S3 lewat aplikasi, supaya hanya user yang lolos
     * pengecekan otorisasi yang bisa melihat file (bucket tidak perlu public).
     */
    public static function privateFileResponse(string $path, ?string $mime, string $downloadName)
    {
        $disk = Storage::disk('s3');

        if (!$disk->exists($path)) {
            abort(404);
        }

        $inline      = in_array($mime, self::INLINE_MIMES, true);
        $contentType = $inline ? $mime : 'application/octet-stream';
        $safeName    = str_replace(['"', '/', '\\', '%', "\r", "\n"], '', $downloadName) ?: 'attachment';
        $disposition = HeaderUtils::makeDisposition(
            $inline ? HeaderUtils::DISPOSITION_INLINE : HeaderUtils::DISPOSITION_ATTACHMENT,
            $safeName,
            Str::ascii($safeName) ?: 'attachment'
        );

        return response($disk->get($path), 200, [
            'Content-Type'            => $contentType,
            'Content-Disposition'     => $disposition,
            'X-Content-Type-Options'  => 'nosniff',
            'Cache-Control'           => 'private, no-store',
        ]);
    }
}
