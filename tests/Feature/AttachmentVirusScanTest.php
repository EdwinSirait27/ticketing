<?php

namespace Tests\Feature;

use App\Jobs\UploadAttachmentToS3;
use App\Jobs\UploadAttachmentToS3ForExecutor;
use App\Models\Ticketattachments;
use App\Models\TicketExecutorAttachment;
use App\Services\VirusScanner;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class AttachmentVirusScanTest extends TestCase
{
    private const TEMP_PATH = 'temp-attachments/budi/file.pdf';
    private const S3_PATH   = 'folder/file.pdf';

    protected function setUp(): void
    {
        parent::setUp();

        // Jangan pakai RefreshDatabase: config cache membuat phpunit.xml diabaikan, sehingga
        // migrate:fresh menghapus database MySQL sungguhan. Test ini hanya memakai SQLite memory.
        config([
            'database.connections.virus_scan_test' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
            'database.default' => 'virus_scan_test',
        ]);

        foreach (['ticket_attachment' => 'user_id', 'ticket_executor_attachments' => 'executor_id'] as $table => $owner) {
            Schema::create($table, function (Blueprint $table) use ($owner) {
                $table->uuid('id')->primary();
                $table->uuid('ticket_id');
                $table->uuid($owner)->nullable();
                $table->string('file_name');
                $table->string('file_path');
                $table->string('original_name');
                $table->string('mime_type');
                $table->unsignedBigInteger('size');
                $table->string('status');
                $table->timestamps();
            });
        }

        Storage::fake('local');
        Storage::fake('s3');
        Storage::disk('local')->put(self::TEMP_PATH, 'isi file');
    }

    public static function uploadJobs(): array
    {
        return [
            'user'     => [UploadAttachmentToS3::class, Ticketattachments::class],
            'executor' => [UploadAttachmentToS3ForExecutor::class, TicketExecutorAttachment::class],
        ];
    }

    #[DataProvider('uploadJobs')]
    public function test_clean_file_is_uploaded(string $job, string $model): void
    {
        $attachment = $this->createAttachment($model);

        $this->runJob($job, $attachment, $this->scannerReturning(null));

        $this->assertSame('uploaded', $attachment->fresh()->status);
        Storage::disk('s3')->assertExists(self::S3_PATH);
        Storage::disk('local')->assertMissing(self::TEMP_PATH);
    }

    #[DataProvider('uploadJobs')]
    public function test_infected_file_never_reaches_s3_and_is_removed(string $job, string $model): void
    {
        $attachment = $this->createAttachment($model);

        $this->runJob($job, $attachment, $this->scannerReturning('Eicar-Test-Signature'));

        $this->assertSame('infected', $attachment->fresh()->status);
        Storage::disk('s3')->assertMissing(self::S3_PATH);
        Storage::disk('local')->assertMissing(self::TEMP_PATH);
    }

    #[DataProvider('uploadJobs')]
    public function test_scan_failure_blocks_upload_and_keeps_file_for_retry(string $job, string $model): void
    {
        $attachment = $this->createAttachment($model);

        $scanner = new class extends VirusScanner {
            public function scan(string $path): ?string
            {
                throw new RuntimeException('clamd down');
            }
        };

        try {
            $this->runJob($job, $attachment, $scanner);
            $this->fail('Exception harus diteruskan supaya job di-retry.');
        } catch (RuntimeException $e) {
            $this->assertSame('clamd down', $e->getMessage());
        }

        $this->assertSame('failed', $attachment->fresh()->status);
        Storage::disk('s3')->assertMissing(self::S3_PATH);
        Storage::disk('local')->assertExists(self::TEMP_PATH);
    }

    private function createAttachment(string $model)
    {
        return $model::create([
            'id'            => (string) Str::uuid(),
            'ticket_id'     => (string) Str::uuid(),
            'file_name'     => 'file.pdf',
            'file_path'     => self::S3_PATH,
            'original_name' => 'file.pdf',
            'mime_type'     => 'application/pdf',
            'size'          => 8,
            'status'        => 'pending',
        ] + ($model === TicketExecutorAttachment::class ? ['executor_id' => (string) Str::uuid()] : []));
    }

    private function runJob(string $job, $attachment, VirusScanner $scanner): void
    {
        (new $job($attachment->id, self::TEMP_PATH, 'folder', 'file.pdf'))->handle($scanner);
    }

    private function scannerReturning(?string $signature): VirusScanner
    {
        return new class($signature) extends VirusScanner {
            public function __construct(private ?string $signature) {}

            public function scan(string $path): ?string
            {
                return $this->signature;
            }
        };
    }
}
