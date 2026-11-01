<?php

namespace Tests\Unit;

use App\Services\VirusScanner;
use RuntimeException;
use Tests\TestCase;

class VirusScannerTest extends TestCase
{
    private array $processes = [];
    private string $file;

    protected function setUp(): void
    {
        parent::setUp();

        $this->file = tempnam(sys_get_temp_dir(), 'scan');
        config(['services.clamav.enabled' => true, 'services.clamav.timeout' => 5]);
    }

    protected function tearDown(): void
    {
        foreach ($this->processes as $process) {
            proc_terminate($process);
        }

        @unlink($this->file);

        parent::tearDown();
    }

    public function test_clean_file_returns_null(): void
    {
        $this->startFakeClamd();
        file_put_contents($this->file, 'isi file biasa');

        $this->assertNull((new VirusScanner)->scan($this->file));
    }

    public function test_infected_file_returns_signature(): void
    {
        $this->startFakeClamd();
        file_put_contents($this->file, 'isi file FAKE-VIRUS');

        $this->assertSame('Fake-Signature', (new VirusScanner)->scan($this->file));
    }

    public function test_content_after_the_first_chunk_is_scanned(): void
    {
        $this->startFakeClamd();
        file_put_contents($this->file, str_repeat('a', 5 * 1024 * 1024) . 'FAKE-VIRUS');

        $this->assertSame('Fake-Signature', (new VirusScanner)->scan($this->file));
    }

    public function test_error_reply_is_not_treated_as_clean(): void
    {
        $this->startFakeClamd('INSTREAM size limit exceeded. ERROR');
        file_put_contents($this->file, 'isi file');

        $this->expectException(RuntimeException::class);

        (new VirusScanner)->scan($this->file);
    }

    public function test_unreachable_clamd_is_not_treated_as_clean(): void
    {
        config(['services.clamav.socket' => 'tcp://127.0.0.1:1']);
        file_put_contents($this->file, 'isi file');

        $this->expectException(RuntimeException::class);

        (new VirusScanner)->scan($this->file);
    }

    public function test_disabled_scanner_skips_scan(): void
    {
        config(['services.clamav.enabled' => false, 'services.clamav.socket' => 'tcp://127.0.0.1:1']);
        file_put_contents($this->file, 'isi file FAKE-VIRUS');

        $this->assertNull((new VirusScanner)->scan($this->file));
    }

    private function startFakeClamd(?string $fixedReply = null): void
    {
        $command = [PHP_BINARY, base_path('tests/Fixtures/fake_clamd.php')];

        if ($fixedReply !== null) {
            $command[] = $fixedReply;
        }

        $process = proc_open($command, [1 => ['pipe', 'w']], $pipes);
        $this->processes[] = $process;

        $port = (int) fgets($pipes[1]);

        config(['services.clamav.socket' => "tcp://127.0.0.1:{$port}"]);
    }
}
