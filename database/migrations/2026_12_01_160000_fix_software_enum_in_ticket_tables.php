<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Enum sub_category salah eja ('Sofware'), sehingga nilai 'Software' dari form ditolak MySQL.
return new class extends Migration
{
    public function up(): void
    {
        $this->rename('Sofware', 'Software');
    }

    public function down(): void
    {
        $this->rename('Software', 'Sofware');
    }

    // Kedua ejaan diizinkan sementara agar data lama tidak terpotong saat enum diganti.
    private function rename(string $from, string $to): void
    {
        $this->setEnum("'{$from}','{$to}'");
        DB::table('ticket_tables')->where('sub_category', $from)->update(['sub_category' => $to]);
        $this->setEnum("'{$to}'");
    }

    private function setEnum(string $software): void
    {
        DB::statement(
            "ALTER TABLE ticket_tables MODIFY sub_category
             ENUM('Hardware',{$software},'Connectivity','Infrastructure','Account','Access','General','Others') NULL"
        );
    }
};
