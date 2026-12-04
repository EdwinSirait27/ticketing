<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Kategori baru (lihat Tickets::CATEGORIES) tidak muat di ENUM lama.
// Kolom diubah ke VARCHAR; nilai tiket lama tetap dipertahankan apa adanya.
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE ticket_tables MODIFY category VARCHAR(100) NULL');
        DB::statement('ALTER TABLE ticket_tables MODIFY sub_category VARCHAR(100) NULL');
    }

    // Hanya bisa dikembalikan bila belum ada tiket dengan kategori baru (MySQL akan menolak).
    public function down(): void
    {
        DB::statement(
            "ALTER TABLE ticket_tables MODIFY category
             ENUM('Hardware & Software','Network','Account & Access','Others') NULL"
        );
        DB::statement(
            "ALTER TABLE ticket_tables MODIFY sub_category
             ENUM('Hardware','Software','Connectivity','Infrastructure','Account','Access','General','Others') NULL"
        );
    }
};
