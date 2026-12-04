@extends('layouts.app')

@section('title', 'Users Management')
@section('header', 'Users')
@section('subtitle', 'Manage system users and permissions')

@section('content')

    <div class="px-4 space-y-6 pb-8">
        {{-- Quick Info Banner --}}
        <div class=" bg-blue-500/10 border border-blue-500/30 rounded-2xl p-4">
            <div class="flex items-start space-x-3">
                <div class="w-6 h-10 flex items-center justify-center text-slate-400 flex-shrink-0">
                    <svg aria-hidden="true" class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-semibold text-blue-400 mb-1">Edit Roles Users</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">for administrators only.</p>
                </div>
            </div>
        </div>
       
        <form action="{{ route('updateusers', request()->route('hash')) }}" method="POST">
            @csrf
            <div>
                <label for="title" class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                    <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                    </svg>
                    <span>Edit for Users {{ $user->employee->employee_name }}</span>
                    <span class="text-red-400">*</span>
                </label>

            </div>
            <div>
                <label for="roles" class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                    <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>Roles</span>
                    <span class="text-red-400">*</span>
                </label>
                <p class="text-xs text-slate-500 mb-3">
                    Centang semua role yang boleh dipakai user, lalu pilih satu sebagai role aktif.
                    User tanpa role tidak bisa login.
                </p>
                <div class="space-y-2">
                    @foreach ($roles as $role)
                        <div class="flex items-center justify-between gap-3 px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl">
                            <label class="flex items-center gap-3 text-sm text-white cursor-pointer">
                                <input type="checkbox" name="roles[]" value="{{ $role }}" class="role-check rounded"
                                    @checked(in_array($role, old('roles', $userRoles), true))>
                                {{ ucfirst($role) }}
                            </label>
                            <label class="flex items-center gap-2 text-xs text-slate-400 cursor-pointer">
                                <input type="radio" name="active_role" value="{{ $role }}" class="role-active"
                                    @checked(old('active_role', $activeRole) === $role)>
                                Aktif
                            </label>
                        </div>
                    @endforeach
                </div>
                @if ($errors->has('roles') || $errors->has('roles.*') || $errors->has('active_role'))
                    <p class="mt-2 text-sm text-red-400 flex items-center space-x-1">
                        <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ $errors->first('roles') ?: $errors->first('roles.*') ?: $errors->first('active_role') }}</span>
                    </p>
                @endif
            </div>

            <div class="flex space-x-3 pt-4">
                <a href="{{ route('users') }}"
                    class="flex-1 py-3.5 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 font-semibold rounded-xl transition-colors duration-200 flex items-center justify-center space-x-2">
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Abort</span>
                </a>
                <button type="submit"
                    class="flex-1 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg transition-colors duration-300 transform flex items-center justify-center space-x-2">
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Update</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        // Role aktif hanya bisa dipilih dari role yang dicentang
        (function() {
            const checks = document.querySelectorAll('.role-check');
            const radios = document.querySelectorAll('.role-active');

            function sync() {
                checks.forEach((check, i) => {
                    radios[i].disabled = !check.checked;
                    if (!check.checked) radios[i].checked = false;
                });
                const enabled = [...radios].filter(r => !r.disabled);
                if (enabled.length && !enabled.some(r => r.checked)) enabled[0].checked = true;
            }

            checks.forEach(c => c.addEventListener('change', sync));
            sync();
        })();
    </script>

@endsection
