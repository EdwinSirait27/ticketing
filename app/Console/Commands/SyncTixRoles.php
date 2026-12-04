<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Menyamakan active_role_tix (sumber kebenaran akses) dengan role Spatie.
 *
 *   --backfill : user yang active_role_tix-nya kosong tapi punya role Spatie diisi dari role Spatie itu
 *                (all_roles_tix ikut dilengkapi), sehingga tetap bisa masuk.
 *   tanpa itu  : role Spatie yang tidak sesuai active_role_tix dicabut.
 *
 * Tanpa --force hanya simulasi.
 */
class SyncTixRoles extends Command
{
    protected $signature = 'tix:sync-roles
        {--backfill : Isi active_role_tix & all_roles_tix dari role Spatie yang ada}
        {--force : Benar-benar simpan perubahan (tanpa ini hanya simulasi)}';

    protected $description = 'Samakan active_role_tix dengan role Spatie';

    // Bila user punya lebih dari satu role Spatie, role ini yang dijadikan aktif lebih dulu
    private const PRIORITY = ['admin', 'executor', 'human'];

    public function handle(): int
    {
        $force    = (bool) $this->option('force');
        $backfill = (bool) $this->option('backfill');
        $changed  = 0;

        User::with('roles')->chunk(200, function ($users) use ($force, $backfill, &$changed) {
            foreach ($users as $user) {
                $spatie = $user->roles->pluck('name')->intersect(User::ACCESS_ROLES)->values()->all();
                $active = in_array($user->active_role_tix, User::ACCESS_ROLES, true) ? $user->active_role_tix : null;

                if ($backfill) {
                    if ($active || !$spatie) {
                        continue;
                    }

                    $newActive = collect(self::PRIORITY)->first(fn ($role) => in_array($role, $spatie, true));
                    $allRoles  = collect($user->all_roles_tix ?? [])->merge($spatie)->unique()->values()->all();

                    $changed++;
                    $this->line(sprintf('%s  %s  active: NULL -> %s, all_roles: %s',
                        $user->id, $user->username, $newActive, implode(',', $allRoles)));

                    if ($force) {
                        $user->update(['active_role_tix' => $newActive, 'all_roles_tix' => $allRoles]);
                        // Spatie hanya mencerminkan role aktif
                        foreach (array_diff($spatie, [$newActive]) as $role) {
                            $user->removeRole($role);
                        }
                        Log::info('TIX_ROLE_BACKFILLED', ['user_id' => $user->id, 'active' => $newActive, 'all_roles' => $allRoles]);
                    }
                    continue;
                }

                $target = $active ? [$active] : [];
                if ($spatie === $target) {
                    continue;
                }

                $changed++;
                $this->line(sprintf('%s  %s  spatie: [%s] -> [%s]',
                    $user->id, $user->username, implode(',', $spatie), implode(',', $target)));

                if ($force) {
                    // Hanya role akses aplikasi ini yang disentuh
                    foreach (array_diff($spatie, $target) as $role) {
                        $user->removeRole($role);
                    }
                    foreach (array_diff($target, $spatie) as $role) {
                        $user->assignRole($role);
                    }
                    Log::info('TIX_ROLE_SYNCED', ['user_id' => $user->id, 'from' => $spatie, 'to' => $target]);
                }
            }
        });

        $this->info($force
            ? "{$changed} user diperbarui."
            : "{$changed} user akan diperbarui. Jalankan dengan --force untuk menyimpan.");

        return self::SUCCESS;
    }
}
