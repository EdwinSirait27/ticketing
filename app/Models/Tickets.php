<?php
// namespace App\Models;
// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Support\Str;
// class Tickets extends Model
// {
//     protected $table = 'ticket_tables';
//     public $incrementing = false;
//     protected $connection = 'mysql';
//     protected $keyType = 'string';
//     protected $fillable = [
//         'id',
//         'request_uuid',
//         'user_id',
//         'queue_number',
//         'title',
//         'category',
//         'description',
//         'status',
//         'attachment_folder',
//         'attachment_url',
//         'executor_id',
//         'last_overdue_reminder_at',
//         'estimation_to',
//         'priority',
//         'progressed_at',
//         'notes_executor',
//         'finished',
//         'estimation',
//     ];
//     protected $casts = [
//     'estimation' => 'datetime',
//     'estimation_to' => 'datetime',
//     'progressed_at' => 'datetime',
//     'finished'   => 'datetime',
//     'last_overdue_reminder_at'   => 'datetime',
//     'created_at'   => 'datetime',
// ];
//     protected static function booted()
//     {
//         static::creating(function ($model) {
//             $model->id ??= (string) Str::uuid();
//         });
//     }
//     public function executor()
//     {
//         return $this->belongsTo(User::class, 'executor_id', 'id');
//     }
//     public function attachments()
//     {
//         return $this->hasMany(Ticketattachments::class, 'ticket_id', 'id');
//     }
//     public function user()
//     {
//         return $this->belongsTo(User::class, 'user_id', 'id');
//     }
//     public function review()
// {
//     return $this->hasOne(TicketReview::class, 'ticket_id', 'id');
// }

// }
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class Tickets extends Model
{
    // Batas respons tiket Open (24/7), dihitung dari created_at
    public const RESPONSE_SLA_HOURS = 2;

    // Kategori => [Sub Kategori => Keterangan / contoh kasus]. Sumber: "category dan sub_category IT ticketing.xlsx".
    // Tiket lama boleh tetap menyimpan kategori lama; form & validasi hanya memakai daftar ini.
    public const CATEGORIES = [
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

    // Nilai lama yang masih tersimpan di tiket sebelum kategori diganti (hanya untuk filter/riwayat)
    public const LEGACY_CATEGORIES     = ['Hardware & Software', 'Network', 'Account & Access', 'Others'];
    public const LEGACY_SUB_CATEGORIES = ['Hardware', 'Software', 'Connectivity', 'Infrastructure', 'Account', 'Access', 'General', 'Others'];

    public static function categoryNames(): array
    {
        return array_keys(self::CATEGORIES);
    }

    public static function subCategoryNames(?string $category = null): array
    {
        if ($category !== null) {
            return array_keys(self::CATEGORIES[$category] ?? []);
        }

        return array_merge(...array_map('array_keys', array_values(self::CATEGORIES)));
    }

    public static function subCategoryDescription(?string $subCategory): ?string
    {
        foreach (self::CATEGORIES as $subs) {
            if (isset($subs[$subCategory])) {
                return $subs[$subCategory];
            }
        }

        return null;
    }

    // Aturan validasi: sub kategori wajib milik kategori yang dipilih
    public static function categoryRules(mixed $selectedCategory): array
    {
        $subCategories = is_string($selectedCategory) ? self::subCategoryNames($selectedCategory) : [];

        return [
            'category'     => ['required', 'string', \Illuminate\Validation\Rule::in(self::categoryNames())],
            'sub_category' => ['required', 'string', \Illuminate\Validation\Rule::in($subCategories)],
        ];
    }

    protected $table = 'ticket_tables';
    public $incrementing = false;
    protected $connection = 'mysql';
    protected $keyType = 'string';
    protected $fillable = [
        'id',
        'ticket_number',
        'request_uuid',
        'user_id',
        'queue_number',
        'queue_date',
        'title',
        'category',
        'remark',
        'sub_category',
        'description',
        'status',
        'store_id',
        'attachment_folder',
        'attachment_url',
        'executor_id',
        'last_overdue_reminder_at',
        'estimation_to',
        'sla_due_at',
        'response_overdue_at',
        'priority',
        'progressed_at',
        'notes_executor',
        'finished',
        'estimation',
        'duration_type',
        'duration_value',
    ];
    protected $casts = [
    'estimation' => 'datetime',
    'estimation_to' => 'datetime',
    'sla_due_at' => 'datetime',
    'response_overdue_at' => 'datetime',
    'progressed_at' => 'datetime',
    'finished'   => 'datetime',
    'last_overdue_reminder_at'   => 'datetime',
    'created_at'   => 'datetime',
    'queue_date'   => 'date',
];
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->id ??= (string) Str::uuid();
            $model->ticket_number ??= self::nextTicketNumber();
        });
    }

    // Nomor berikutnya bulan ini, contoh tix-2026-12-0001. Penambahannya atomik di MySQL,
    // dan ikut batal bila transaksi pembuatan tiket di-rollback.
    public static function nextTicketNumber(): string
    {
        $period     = now()->format('Y-m');
        $connection = DB::connection((new self)->getConnectionName());

        $connection->insert(
            'INSERT INTO ticket_sequences (period, last_number) VALUES (?, LAST_INSERT_ID(1))
             ON DUPLICATE KEY UPDATE last_number = LAST_INSERT_ID(last_number + 1)',
            [$period]
        );

        $number = $connection->selectOne('SELECT LAST_INSERT_ID() AS number', [], false)->number;

        return sprintf('tix-%s-%04d', $period, $number);
    }
    // Hash pendek yang dipakai di URL tiket
    public function scopeWhereHash($query, string $hash)
    {
        return $query->whereRaw(
            'SUBSTRING(SHA2(CONCAT(id, ?), 256), 1, 8) = ?',
            [config('app.key'), $hash]
        );
    }

    public function scopeResponseOverdue($query)
    {
        return $query->where('status', 'Open')
            ->where('created_at', '<=', now()->subHours(self::RESPONSE_SLA_HOURS));
    }

    public function getIsResponseOverdueAttribute(): bool
    {
        return $this->status === 'Open'
            && $this->created_at?->lte(now()->subHours(self::RESPONSE_SLA_HOURS));
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id', 'id');
    }
    public function attachments()
    {
        return $this->hasMany(Ticketattachments::class, 'ticket_id', 'id');
    }
    public function executorAttachments()
    {
        return $this->hasMany(TicketExecutorAttachment::class, 'ticket_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function review()
{
    return $this->hasOne(TicketReview::class, 'ticket_id', 'id');
}
    public function store()
{
    return $this->belongsTo(Store::class, 'store_id', 'id');
}

}
