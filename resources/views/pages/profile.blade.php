@extends('layouts.app')
@section('company', 'IT Departments')
@section('header', 'Profile')
@section('subtitle', 'your account information')
@section('content')
    @php
        $employee = $user->employee;
        $tones = [
            'blue'   => 'text-blue-400 bg-blue-500/10 border-blue-500/30',
            'slate'  => 'text-slate-300 bg-slate-700/30 border-slate-600',
            'yellow' => 'text-yellow-400 bg-yellow-500/10 border-yellow-500/30',
            'red'    => 'text-red-400 bg-red-500/10 border-red-500/30',
            'green'  => 'text-green-400 bg-green-500/10 border-green-500/30',
        ];
        $accountRows = [
            ['label' => 'NIP',          'value' => $employee?->employee_pengenal],
            ['label' => 'Company',      'value' => $employee?->company?->name],
            ['label' => 'Department',   'value' => $employee?->department?->first()?->department_name],
            ['label' => 'Location',     'value' => $employee?->store?->pluck('name')->join(', ')],
            ['label' => 'Email',        'value' => $employee?->email],
            ['label' => 'Phone Number', 'value' => $employee?->telp_number],
        ];
    @endphp



    <div class="px-4 space-y-6">
        {{-- Header --}}
        <div class="bg-slate-900 rounded-2xl p-5 border border-slate-800">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 flex-shrink-0 rounded-2xl bg-slate-800 flex items-center justify-center font-display text-xl font-bold text-blue-400">
                    {{ strtoupper(substr($employee->employee_name ?? $user->username ?? 'U', 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <h2 class="font-display text-xl font-bold text-white truncate">{{ $employee->employee_name ?? $user->username ?? '-' }}</h2>
                    <p class="text-sm text-slate-400 truncate">{{ $employee?->position?->first()?->name ?? '-' }}</p>
                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        @foreach ($roles as $role)
                            <span class="px-2.5 py-0.5 bg-blue-500/20 text-blue-400 text-xs font-semibold rounded-lg">{{ ucfirst($role) }}</span>
                        @endforeach
                        <span class="px-2.5 py-0.5 bg-green-500/20 text-green-400 text-xs font-semibold rounded-lg">Active</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistik tiket sesuai role aktif --}}
        @foreach (array_filter([$stats, $stats['second'] ?? null]) as $section)
            <div class="bg-slate-900 rounded-2xl border border-slate-800 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-white">{{ $section['title'] }}</h3>
                        @isset($section['note'])
                            <p class="text-xs text-slate-500 mt-0.5">{{ $section['note'] }}</p>
                        @endisset
                    </div>
                    @isset($section['link'])
                        <a href="{{ $section['link'] }}" class="text-xs text-blue-400 hover:underline whitespace-nowrap">Lihat tiket →</a>
                    @endisset
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-4">
                    @foreach ($section['cards'] as $card)
                        <div class="rounded-xl border p-3 {{ $tones[$card['tone']] }}">
                            <div class="font-display text-2xl font-bold">{{ $card['value'] }}</div>
                            <div class="text-sm font-medium text-white mt-1">{{ $card['label'] }}</div>
                            <div class="text-xs text-slate-400 mt-0.5 leading-snug">{{ $card['hint'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        {{-- Informasi akun --}}
        <div class="bg-slate-900 rounded-2xl border border-slate-800 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-800">
                <h3 class="font-semibold text-white">Account Information</h3>
            </div>
            <dl class="divide-y divide-slate-800">
                @foreach ($accountRows as $row)
                    <div class="flex items-start justify-between gap-4 px-5 py-3">
                        <dt class="text-sm text-slate-500 flex-shrink-0">{{ $row['label'] }}</dt>
                        <dd class="text-sm text-white font-medium text-right break-words min-w-0">{{ filled($row['value']) ? $row['value'] : '-' }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- Ganti role aktif --}}
        @if ($switchableRoles->count() > 1)
            <form method="POST" action="{{ route('profile.update-active-role') }}"
                class="bg-slate-900 rounded-2xl border border-slate-800 p-5 space-y-3">
                @csrf
                <div>
                    <label for="active_role_tix" class="font-semibold text-white">Active Role</label>
                    <p class="text-xs text-slate-500 mt-0.5">Menu dan statistik di atas mengikuti role yang aktif.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <select name="role" id="active_role_tix"
                        class="flex-1 rounded-xl bg-slate-800 text-white px-4 py-2.5 border border-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach ($switchableRoles as $role)
                            <option value="{{ $role }}" @selected($user->active_role_tix == $role)>{{ ucfirst($role) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition">
                        Update Role
                    </button>
                </div>
            </form>
        @endif

        <form method="POST" action="{{ route('logout.post') }}">
            @csrf
            <button type="submit"
                class="w-full bg-red-500/10 hover:bg-red-500/20 border border-red-500/30 text-red-400 font-semibold py-4 rounded-2xl transition-colors duration-300 flex items-center justify-center space-x-2 group">
                <svg aria-hidden="true" class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
 <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: "3000"
        };
        @if (session('success'))
            toastr.success(@json(session('success')));
        @endif

        @if (session('error'))
            toastr.error(@json(session('error')));
        @endif
    </script>
@endsection
