<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

// Beri role ke user lewat terminal, mis. untuk admin pertama: php artisan tix:grant-role 20260100448 admin
class GrantTixRole extends Command
{
    protected $signature = 'tix:grant-role {username} {role : human|executor|admin} {--inactive : Tambahkan role tanpa menjadikannya role aktif}';

    protected $description = 'Tambahkan role akses ke user dan (default) jadikan role aktif';

    public function handle(): int
    {
        $role = $this->argument('role');
        if (!in_array($role, User::ACCESS_ROLES, true)) {
            $this->error('Role harus salah satu dari: ' . implode(', ', User::ACCESS_ROLES));
            return self::FAILURE;
        }

        $user = User::where('username', $this->argument('username'))->first();
        if (!$user) {
            $this->error('User tidak ditemukan.');
            return self::FAILURE;
        }

        $allRoles = collect($user->all_roles_tix ?? [])->push($role)->unique()->values()->all();
        $active   = $this->option('inactive') && $user->active_role_tix ? $user->active_role_tix : $role;

        $user->syncRoles([$active]);
        $user->update(['all_roles_tix' => $allRoles, 'active_role_tix' => $active]);

        Log::info('TIX_ROLE_GRANTED_CLI', ['user_id' => $user->id, 'role' => $role, 'active' => $active]);
        $this->info("{$user->username}: roles [" . implode(', ', $allRoles) . "], aktif: {$active}");

        if ($reason = $user->fresh()->accessDeniedReason()) {
            $this->warn("Catatan: user masih tidak bisa login karena: {$reason}");
        }

        return self::SUCCESS;
    }
}
