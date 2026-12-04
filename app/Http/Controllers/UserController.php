<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Helpers\StorageHelper;

class UserController extends Controller
{
    public function users()
    {
        return view('pages.users');
    }
    public function getUsers(Request $request)
    {
        $query = User::select([
            'users.id',
            'users.username',
            'users.employee_id',
            'users.active_role_tix',
            'users.all_roles_tix',
            'employees_tables.status',
            'employees_tables.employee_name',
            'company_tables.name as company_name',
            'departments_tables.department_name',
            'stores_tables.name as store_name',
            'position_tables.name as position_name',
        ])
            ->leftJoin('employees_tables', 'employees_tables.id', '=', 'users.employee_id')
            ->leftJoin('company_tables', 'company_tables.id', '=', 'employees_tables.company_id')
            ->leftJoin('departments_tables', 'departments_tables.id', '=', 'employees_tables.department_id')
            ->leftJoin('stores_tables', 'stores_tables.id', '=', 'employees_tables.store_id')
            ->leftJoin('position_tables', 'position_tables.id', '=', 'employees_tables.position_id')
            ->whereIn('employees_tables.status', ['Active', 'Pending', 'Mutation']);
        return DataTables::eloquent($query)
            ->addColumn('roles', function ($user) {
                // Semua role user; role aktif (yang menentukan akses) ditandai
                $roles = collect($user->all_roles_tix ?? [])->push($user->active_role_tix)->filter()->unique();
                if ($roles->isEmpty()) {
                    return '<span class="badge bg-secondary">No Role</span>';
                }

                return $roles->map(fn ($role) => $role === $user->active_role_tix
                    ? '<span class="badge bg-primary me-1">' . e($role) . ' (active)</span>'
                    : '<span class="badge bg-secondary me-1">' . e($role) . '</span>'
                )->implode('');
            })
            ->addColumn('action', function ($user) {
                $idHashed = substr(hash('sha256', $user->id . config('app.key')), 0, 8);

                return '
        <a href="' . route('editusers', $idHashed) . '"
           class="inline-flex items-center justify-center p-2 
                  text-slate-500 hover:text-indigo-600 
                  hover:bg-indigo-50 rounded-full transition"
           title="Edit Roles: ' . e($user->employee->employee_name) . '">

            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="w-5 h-5" 
                 fill="none" 
                 viewBox="0 0 24 24" 
                 stroke="currentColor" 
                 stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M16.862 3.487a2.1 2.1 0 013.001 2.949L7.125 19.174 
                         3 21l1.826-4.125L16.862 3.487z" />
            </svg>

        </a>
    ';
            })
           ->addColumn('checkbox', function ($user) {
    return '
        <input type="checkbox"
               class="user-checkbox"
               name="user_ids[]"
               value="' . e($user->id) . '">
    ';
})


            ->rawColumns(['roles', 'action', 'checkbox'])
            ->make(true);
    }
public function update(Request $request, $hash)
{
    $user = User::all()->first(function ($u) use ($hash) {
        return substr(hash('sha256', $u->id . config('app.key')), 0, 8) === $hash;
    });
    abort_if(!$user, 404);

    // Hanya role akses aplikasi ini yang boleh diberikan
    $assignable = $this->assignableRoles();

    $request->validate([
        'roles'       => ['nullable', 'array'],
        'roles.*'     => ['string', Rule::in($assignable)],
        'active_role' => ['nullable', 'string', Rule::in($assignable)],
    ]);

    $roles = array_values(array_unique($request->input('roles', [])));

    // Role aktif: pilihan admin bila termasuk role yang dicentang, lalu role aktif lama, lalu prioritas tertinggi
    $activeRole = collect([$request->input('active_role'), $user->active_role_tix])
        ->merge(self::ROLE_PRIORITY)
        ->first(fn ($role) => $role && in_array($role, $roles, true));

    // Admin tidak boleh mengunci dirinya sendiri
    if ($user->id === Auth::id() && $activeRole !== 'admin') {
        return back()->withInput()->withErrors(['active_role' => 'You cannot remove your own active admin role.']);
    }

    // Spatie disamakan lebih dulu: bila gagal, active_role_tix tidak berubah dan user tetap ditolak (aman)
    $user->syncRoles($activeRole ? [$activeRole] : []);
    $user->update([
        'all_roles_tix'   => $roles,
        'active_role_tix' => $activeRole,
    ]);

    Log::info('USER_ROLES_UPDATED', [
        'user_id'    => $user->id,
        'roles'      => $roles,
        'active'     => $activeRole,
        'updated_by' => Auth::id(),
    ]);

    return redirect()
        ->route('users')
        ->with('success', 'Role Updated Successfully');
}

public function bulkUpdateRole(Request $request)
{
    Log::info('Bulk update role started', [
        'user_ids' => $request->user_ids,
    ]);

    $request->validate([
        'user_ids'   => 'required|array',
        'user_ids.*' => 'uuid'
    ]);

    try {
        // Admin yang sedang login dilewati agar tidak mengunci dirinya sendiri
        $users = User::whereIn('id', $request->user_ids)->where('id', '!=', Auth::id())->get();

        Log::info('Users fetched for bulk role update', [
            'count' => $users->count(),
            'ids' => $users->pluck('id'),
        ]);

    $users->each(function ($user) {
        $user->update([
            'all_roles_tix'   => ['human'],
            'active_role_tix' => 'human',
        ]);

        $user->syncRoles(['human']);
         Log::info('Role updated', [
                'user_id' => $user->id,
                'new_roles' => $user->getRoleNames(),
            ]);
    });
            Log::info('Bulk update role finished successfully');

        return redirect()
            ->route('users')
            ->with('success', 'Role Updated Successfully');

    } catch (\Exception $e) {
        Log::error('Bulk update error', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'user_ids' => $request->user_ids,
        ]);

        return redirect()
            ->route('users')
            ->with('error', 'Role error update');
    }

  
}



    public function edit($hash)
    {
        $user = User::all()->first(function ($u) use ($hash) {
            return substr(hash('sha256', $u->id . config('app.key')), 0, 8) === $hash;
        });
        abort_if(!$user, 404);
        $roles = $this->assignableRoles();
        // all_roles_tix = semua role milik user; Spatie hanya berisi role aktif
        $userRoles = collect($user->all_roles_tix ?? [])->merge($user->getRoleNames())->unique()->values()->all();
        $activeRole = $user->active_role_tix;
        return view('pages.editusers', compact('user', 'roles', 'userRoles', 'activeRole'));
    }
  
  


    private const ROLE_PRIORITY = ['admin', 'executor', 'human'];

    // Role akses aplikasi yang memang ada di tabel roles
    private function assignableRoles(): array
    {
        return Role::where('guard_name', 'web')
            ->whereIn('name', User::ACCESS_ROLES)
            ->pluck('name')
            ->sortBy(fn ($name) => array_search($name, self::ROLE_PRIORITY, true))
            ->values()
            ->all();
    }
}
