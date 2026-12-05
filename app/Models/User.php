<?php

// namespace App\Models;
// // use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Foundation\Auth\User as Authenticatable;
// use Illuminate\Notifications\Notifiable;
// use Spatie\Permission\Traits\HasRoles;
// use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Support\Facades\DB;

// class User extends Authenticatable
// {
//     /** @use HasFactory<\Database\Factories\UserFactory> */
//     use HasFactory, Notifiable, HasRoles;
//     protected $connection = 'hrx';
//     protected $table = 'users';
//     protected $guard_name = 'web';
//     public $incrementing = false;
//     protected $keyType = 'string';
//     protected $fillable = [
//         'username',
//         'password',
//     ];
//     protected $hidden = [
//         'password',
//         'remember_token',
//     ];
//     public function Employee()
//     {
//         return $this->belongsTo(Employee::class, 'employee_id');
//     }
//     public function findForAuth($username)
//     {
//         return $this->where('username', $username)->first();
//     }
// }

namespace App\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;
    protected $connection = 'hrx';
    protected $table = 'users';
    protected $guard_name = 'web';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'username',
        'password',
        'active_role_tix',
        'all_roles_tix',
    ];
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];
    protected $casts = [
    'all_roles_tix' => 'array',
    'two_factor_confirmed_at' => 'datetime',
    'two_factor_required'     => 'boolean',
];

    // 2FA dikelola di HRX (setup, QR, recovery code); Tix hanya memverifikasi saat login
    public function hasTwoFactorEnabled(): bool
    {
        return !is_null($this->two_factor_confirmed_at) && !is_null($this->two_factor_secret);
    }

    public function requiresTwoFactor(): bool
    {
        return (bool) $this->two_factor_required;
    }
    public function employee()
    {
         return $this->belongsTo(Employee::class, 'employee_id');
    }
    public const ACTIVE_STATUSES = ['Active', 'Pending', 'Mutation'];
    public const ACCESS_ROLES    = ['human', 'admin', 'executor'];

    // Alasan akun tidak boleh masuk, atau null bila boleh. Dipakai saat login dan di setiap request.
    public function accessDeniedReason(): ?string
    {
        $employee = $this->employee;

        if ($this->deleted_at || ! $employee || $employee->deleted_at
            || ! in_array($employee->status, self::ACTIVE_STATUSES, true)) {
            return 'Account is inactive';
        }

        // Sumber kebenaran akses adalah active_role_tix; role Spatie hanya cerminannya.
        // Role Spatie sisa (mis. active_role_tix sudah dikosongkan) tidak boleh memberi akses.
        if (! in_array($this->active_role_tix, self::ACCESS_ROLES, true)
            || ! $this->hasRole($this->active_role_tix)) {
            return 'Account has no access role. Please contact Edwin Sirait.';
        }

        return null;
    }

    // Store yang boleh dipilih saat membuat tiket: human dari company pusat boleh semua store,
    // selain itu hanya store tempat karyawan terdaftar
    public function selectableStores(): \Illuminate\Support\Collection
    {
        $companyId = config('services.hrx.all_stores_company_id');

        if ($this->active_role_tix === 'human' && $companyId && $this->employee?->company_id === $companyId) {
            return Store::orderBy('name')->get(['id', 'name']);
        }

        return $this->employee?->store ?? collect();
    }

    public function findForAuth($username)
    {
        return $this->where('username', $username)->first();
    }
}
