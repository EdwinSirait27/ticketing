<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// TicketController@store mengandalkan index ini untuk mencegah nomor antrean ganda.
return new class extends Migration
{
    public function up(): void
    {
        $this->renumberDuplicates();

        Schema::table('ticket_tables', function (Blueprint $table) {
            $table->unique(['queue_date', 'queue_number'], 'ticket_queue_date_number_unique');
        });
    }

    public function down(): void
    {
        // Nomor yang sudah diganti tidak dikembalikan
        Schema::table('ticket_tables', function (Blueprint $table) {
            $table->dropUnique('ticket_queue_date_number_unique');
        });
    }

    // Tiket tertua mempertahankan nomornya, yang lebih baru mendapat nomor berikutnya di hari itu.
    private function renumberDuplicates(): void
    {
        $groups = DB::table('ticket_tables')
            ->select('queue_date', 'queue_number')
            ->whereNotNull('queue_date')
            ->whereNotNull('queue_number')
            ->groupBy('queue_date', 'queue_number')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($groups as $group) {
            $ids = DB::table('ticket_tables')
                ->where('queue_date', $group->queue_date)
                ->where('queue_number', $group->queue_number)
                ->orderBy('created_at')
                ->orderBy('id')
                ->pluck('id')
                ->skip(1);

            foreach ($ids as $id) {
                $next = DB::table('ticket_tables')->where('queue_date', $group->queue_date)->max('queue_number') + 1;

                DB::table('ticket_tables')->where('id', $id)->update(['queue_number' => $next]);

                logger()->info('QUEUE_NUMBER_RENUMBERED', [
                    'ticket_id' => $id,
                    'date'      => $group->queue_date,
                    'from'      => $group->queue_number,
                    'to'        => $next,
                ]);
            }
        }
    }
};
