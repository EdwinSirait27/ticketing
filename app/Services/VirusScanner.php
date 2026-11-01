<?php

namespace App\Services;

use RuntimeException;

/**
 * Scan file lewat daemon ClamAV (clamd) dengan perintah INSTREAM, supaya isi file
 * dikirim lewat socket dan clamd tidak perlu punya akses baca ke folder aplikasi.
 */
class VirusScanner
{
    private const CHUNK_SIZE = 8192;

    /**
     * @return string|null Nama signature jika terinfeksi, null jika bersih.
     * @throws RuntimeException Jika scan tidak bisa diselesaikan. Pemanggil tidak boleh
     *                          menganggap file bersih saat exception ini terjadi.
     */
    public function scan(string $path): ?string
    {
        // Default true: config cache lama yang belum punya key ini tidak boleh mematikan scan
        if (!config('services.clamav.enabled', true)) {
            return null;
        }

        $file = @fopen($path, 'rb');

        if ($file === false) {
            throw new RuntimeException("Cannot open file for virus scan: {$path}");
        }

        try {
            $socket = $this->connect();

            try {
                $this->write($socket, "zINSTREAM\0");

                while (!feof($file)) {
                    $chunk = fread($file, self::CHUNK_SIZE);

                    if ($chunk === false) {
                        throw new RuntimeException("Cannot read file for virus scan: {$path}");
                    }

                    if ($chunk !== '') {
                        $this->write($socket, pack('N', strlen($chunk)) . $chunk);
                    }
                }

                $this->write($socket, pack('N', 0));

                return $this->parseReply($this->readReply($socket));
            } finally {
                fclose($socket);
            }
        } finally {
            fclose($file);
        }
    }

    /** @return resource */
    private function connect()
    {
        $address = config('services.clamav.socket');
        $timeout = (int) config('services.clamav.timeout');

        $socket = @stream_socket_client($address, $errorCode, $errorMessage, $timeout);

        if ($socket === false) {
            throw new RuntimeException("Cannot connect to ClamAV at {$address}: {$errorMessage}");
        }

        stream_set_timeout($socket, $timeout);

        return $socket;
    }

    /** @param resource $socket */
    private function write($socket, string $data): void
    {
        while ($data !== '') {
            $written = @fwrite($socket, $data);

            if ($written === false || $written === 0) {
                throw new RuntimeException('ClamAV connection lost while sending file.');
            }

            $data = substr($data, $written);
        }
    }

    /** @param resource $socket */
    private function readReply($socket): string
    {
        $reply = '';

        while (!feof($socket) && !str_contains($reply, "\0")) {
            $chunk = fread($socket, 1024);

            if ($chunk === false || stream_get_meta_data($socket)['timed_out']) {
                throw new RuntimeException('Timed out waiting for ClamAV reply.');
            }

            $reply .= $chunk;
        }

        return trim($reply, "\0\r\n ");
    }

    // Selain balasan "OK" dan "FOUND" dianggap gagal scan, bukan dianggap bersih
    private function parseReply(string $reply): ?string
    {
        if ($reply === 'stream: OK') {
            return null;
        }

        if (preg_match('/^stream: (.+) FOUND$/', $reply, $matches)) {
            return $matches[1];
        }

        throw new RuntimeException('Unexpected ClamAV reply: ' . ($reply ?: '(empty)'));
    }
}
