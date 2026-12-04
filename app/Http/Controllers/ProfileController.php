<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use App\Models\Tickets;
use App\Models\User;
use Illuminate\Support\Collection;
use App\Helpers\StorageHelper;

class ProfileController extends Controller
{
    public function profile()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user()->load('employee.position', 'employee.store', 'employee.department', 'employee.company');

        $roles           = $user->getRoleNames();
        $switchableRoles = $this->switchableRoles($user);
        $stats           = $this->ticketStats($user);

        return view('pages.profile', compact('switchableRoles', 'roles', 'user', 'stats'));
    }

    /**
     * Ringkasan tiket sesuai role aktif:
     * - human    : tiket yang diajukan sendiri
     * - executor : tiket yang diambil (executor_id) sendiri
     * - admin    : seluruh tiket + tiket yang diambil sendiri
     */
    private function ticketStats(User $user): array
    {
        $countByStatus = fn ($query) => (clone $query)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Persentase tiket Closed yang selesai sebelum tenggat SLA awal
        $onTimeRate = function ($query) {
            $closed = (clone $query)->where('status', 'Closed')->whereNotNull('finished');
            $total  = (clone $closed)->count();
            if ($total === 0) {
                return null;
            }
            $onTime = (clone $closed)
                ->whereRaw('finished <= COALESCE(sla_due_at, estimation_to)')
                ->count();

            return (int) round($onTime / $total * 100);
        };

        if ($user->hasRole('human')) {
            $base   = Tickets::where('user_id', $user->id);
            $status = $countByStatus($base);

            return [
                'title' => 'Tiket yang Anda Ajukan',
                'note'  => 'Dihitung dari semua tiket yang Anda buat.',
                'link'  => route('mytickets'),
                'cards' => [
                    ['label' => 'Total Pengajuan', 'value' => $status->sum(), 'hint' => 'Semua tiket yang pernah Anda buat', 'tone' => 'blue'],
                    ['label' => 'Menunggu Diambil', 'value' => $status['Open'] ?? 0, 'hint' => 'Belum diambil oleh tim IT', 'tone' => 'slate'],
                    ['label' => 'Sedang Dikerjakan', 'value' => $status['Progress'] ?? 0, 'hint' => 'Sudah diambil, dalam pengerjaan', 'tone' => 'yellow'],
                    ['label' => 'Overdue', 'value' => $status['Overdue'] ?? 0, 'hint' => 'Melewati estimasi selesai', 'tone' => 'red'],
                    ['label' => 'Selesai', 'value' => $status['Closed'] ?? 0, 'hint' => 'Tiket yang sudah ditutup', 'tone' => 'green'],
                ],
            ];
        }

        $taken       = Tickets::where('executor_id', $user->id);
        $takenStatus = $countByStatus($taken);
        $rate        = $onTimeRate($taken);

        $takenCards = [
            ['label' => 'Total Diambil', 'value' => $takenStatus->sum(), 'hint' => 'Semua tiket yang Anda ambil', 'tone' => 'blue'],
            ['label' => 'Sedang Dikerjakan', 'value' => $takenStatus['Progress'] ?? 0, 'hint' => 'Masih dalam pengerjaan', 'tone' => 'yellow'],
            ['label' => 'Overdue', 'value' => $takenStatus['Overdue'] ?? 0, 'hint' => 'Melewati estimasi, segera tindak lanjuti', 'tone' => 'red'],
            ['label' => 'Selesai', 'value' => $takenStatus['Closed'] ?? 0, 'hint' => 'Tiket yang sudah Anda tutup', 'tone' => 'green'],
            ['label' => 'Tepat Waktu', 'value' => $rate === null ? '-' : "{$rate}%", 'hint' => 'Tiket selesai sebelum tenggat SLA', 'tone' => 'green'],
        ];

        if ($user->hasRole('admin')) {
            $all       = Tickets::query();
            $allStatus = $countByStatus($all);

            return [
                'title'  => 'Ringkasan Semua Tiket',
                'note'   => 'Dihitung dari seluruh tiket di sistem.',
                'link'   => route('dashboard'),
                'cards'  => [
                    ['label' => 'Total Tiket', 'value' => $allStatus->sum(), 'hint' => 'Seluruh tiket yang masuk', 'tone' => 'blue'],
                    ['label' => 'Belum Diambil', 'value' => $allStatus['Open'] ?? 0, 'hint' => 'Tiket Open menunggu executor', 'tone' => 'slate'],
                    ['label' => 'Belum Direspons', 'value' => Tickets::responseOverdue()->count(), 'hint' => 'Open lebih dari ' . Tickets::RESPONSE_SLA_HOURS . ' jam', 'tone' => 'red'],
                    ['label' => 'Sedang Dikerjakan', 'value' => $allStatus['Progress'] ?? 0, 'hint' => 'Dalam pengerjaan executor', 'tone' => 'yellow'],
                    ['label' => 'Overdue', 'value' => $allStatus['Overdue'] ?? 0, 'hint' => 'Melewati estimasi selesai', 'tone' => 'red'],
                    ['label' => 'Selesai', 'value' => $allStatus['Closed'] ?? 0, 'hint' => 'Tiket yang sudah ditutup', 'tone' => 'green'],
                ],
                'second' => [
                    'title' => 'Tiket yang Anda Ambil',
                    'cards' => $takenCards,
                ],
            ];
        }

        return [
            'title' => 'Tiket yang Anda Ambil',
            'note'  => 'Dihitung dari tiket dengan Anda sebagai executor.',
            'link'  => route('dashboard'),
            'cards' => $takenCards,
        ];
    }

   public function updateActiveRole(Request $request)
{
    $request->validate([
        'role' => 'required|string',
    ]);
         /** @var \App\Models\User $user */

            $user = Auth::user();
    if (! $this->switchableRoles($user)->contains($request->role)) {
        return redirect()->back()->with('error', 'Role is not available. Please contact the administrator.');
    }

    // Sync Spatie lebih dulu: bila gagal, active_role_tix tidak ikut berubah
    $user->syncRoles([$request->role]);
    $user->update(['active_role_tix' => $request->role]);

    return redirect()->back()->with('success', 'Active role updated successfully!');
}

    // Role milik user (all_roles_tix dari HRX) yang benar-benar ada di aplikasi ini
    private function switchableRoles(User $user): Collection
    {
        $available = Role::where('guard_name', 'web')
            ->whereIn('name', User::ACCESS_ROLES)
            ->pluck('name');

        return collect($user->all_roles_tix)->intersect($available)->unique()->values();
    }
}
