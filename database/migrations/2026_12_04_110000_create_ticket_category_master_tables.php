<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Master kategori & sub kategori tiket (dikelola admin lewat menu Master Category).
// Data awal diambil dari "category dan sub_category IT ticketing.xlsx".
return new class extends Migration
{
    private const INITIAL = [
        'Hardware & Infrastructure' => [
            'PC, Laptop & Periferal'                      => 'Kerusakan unit PC/laptop, monitor, keyboard, mouse, charger',
            'POS (Point of Sale), PDT & Barcode Scanner'  => 'Mesin kasir hang, scanner tidak terbaca, kendala perangkat handheld PDT',
            'Server, Network, VPN & Wi-Fi'                => 'Koneksi internet putus, akses VPN gagal, jaringan LAN/Wi-Fi bermasalah',
            'Printer, Timbangan Digital & CCTV'           => 'Printer thermal/kantor macet, timbangan tidak sinkron, rekaman CCTV',
            'Pengadaan & Pergantian Aset Hardware'        => 'Permintaan unit perangkat baru atau peremajaan perangkat lama',
            'Other - Hardware & Infrastructure'           => 'Kendala perangkat keras/jaringan lainnya di luar daftar di atas',
        ],
        'Software & Application' => [
            'ERP & POS System'                            => 'Error pada aplikasi kasir, modul back-office, atau sistem ERP utama',
            'HRIS, Absensi & Productivity Tools'          => 'Kendala aplikasi absensi, pengajuan cuti/PO di HRIS, Microsoft Office',
            'Email, Akun & Hak Akses (Role/RLS)'          => 'Reset password, pembuatan akun baru, pengaturan hak akses pengguna',
            'Master Data & Transaction Correction'        => 'Salah input harga/promo, revisi data master barang, koreksi transaksi',
            'Bug, Error & System Crash'                   => 'Aplikasi tiba-tiba tertutup (force close), error sistem, gagal simpan',
            'Other - Software & Application'              => 'Kendala perangkat lunak/aplikasi lainnya di luar daftar di atas',
        ],
        'Data & Business Intelligence (BI)' => [
            'Dashboard & Reporting (Metabase / Superset)'          => 'Visualisasi lambat, filter error, atau kendala akses pada dashboard BI',
            'Data Discrepancy & Quality Issue'                     => 'Angka laporan tidak sinkron dengan sistem operasional / validasi data',
            'Data Warehouse, ETL & Database (ClickHouse / MySQL)'  => 'Pipeline data gagal jalan, query timeout, pemeliharaan database',
            'New Report / Dashboard Request'                       => 'Permintaan pembuatan laporan analitik atau dashboard baru',
            'Ad-hoc Data Request & Export'                         => 'Permintaan penarikan data mentah (CSV/Excel) untuk analisis khusus',
            'Other - Data & BI'                                    => 'Kebutuhan atau kendala terkait data dan BI lainnya',
        ],
        'Retail Operations & Supply Chain Tech' => [
            'Stock Opname & Inventory Discrepancy'                            => 'Selisih stok sistem vs fisik, kendala teknis saat jadwal stock opname',
            'Supply Chain, Distribution Center & Central Kitchen System'      => 'Sistem penerimaan barang (receiving), transfer gudang, atau produksi',
            'Store Opening / Relocation Tech Setup'                           => 'Persiapan infrastruktur IT dan sistem untuk pembukaan/renovasi cabang',
            'Integration & API Sync (Vendor / Marketplace / Payment Gateway)' => 'Gagal sinkronisasi transaksi QRIS/EDC, integrasi vendor/marketplace',
            'Other - Retail & Supply Chain'                                   => 'Kendala teknis operasional toko dan rantai pasok lainnya',
        ],
        'Automation, AI & Internal Tools' => [
            'Internal Chatbot & WhatsApp Automation'       => 'Kendala bot WhatsApp internal, respons otomatisasi tidak sesuai',
            'Workflow & Scheduled Job Automation'          => 'Otomatisasi pengiriman laporan terjadwal atau notifikasi sistem gagal',
            'Feature Enhancement & New System Development' => 'Usulan pengembangan fitur baru atau pembuatan aplikasi internal',
            'Other - Automation & AI'                      => 'Kendala atau permintaan terkait otomasi dan AI lainnya',
        ],
        'General IT / Admin Support' => [
            'IT Helpdesk & Level 1 Inquiry' => 'Pertanyaan umum seputar IT dan bantuan teknis ringan',
            'SOP, Panduan & User Training'  => 'Permintaan dokumen panduan penggunaan sistem atau jadwal training',
            'Other / Uncategorized'         => 'Digunakan jika pelapor bingung menentukan kategori utama tiket',
        ],
    ];

    public function up(): void
    {
        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ticket_sub_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_category_id')->constrained('ticket_categories')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('description', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['ticket_category_id', 'name']);
        });

        $now      = now();
        $catOrder = 0;

        foreach (self::INITIAL as $category => $subs) {
            $categoryId = DB::table('ticket_categories')->insertGetId([
                'name'       => $category,
                'sort_order' => ++$catOrder,
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $subOrder = 0;
            foreach ($subs as $name => $description) {
                DB::table('ticket_sub_categories')->insert([
                    'ticket_category_id' => $categoryId,
                    'name'               => $name,
                    'description'        => $description,
                    'sort_order'         => ++$subOrder,
                    'is_active'          => true,
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_sub_categories');
        Schema::dropIfExists('ticket_categories');
    }
};
