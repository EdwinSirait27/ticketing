@extends('layouts.layout-theme-toggle')
@section('company', 'IT Departments')
@section('header', 'About Us')
@section('subtitle', 'Our Team')
@section('content')
    <div class="px-4 space-y-6 pb-8">
        <div
            class="relative bg-slate-900 rounded-2xl p-6 md:p-8 border border-slate-800 overflow-hidden">
            {{-- Background Decoration --}}

            <div class="relative space-y-3">
                <h2 class="font-display text-3xl font-bold text-white">{{ __('auth.itheader') }}</h2>
                <p class="text-slate-400 text-base leading-relaxed max-w-xl">
                    {{ __('auth.itheader2') }}
                </p>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-px bg-slate-800 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="bg-slate-950 p-4 md:p-5">
                <div class="font-display text-3xl font-bold text-white">{{ $members->count() }}</div>
                <div class="text-xs text-slate-400 mt-1">Member</div>
            </div>
            <div class="bg-slate-950 p-4 md:p-5">
                <div class="font-display text-3xl font-bold text-white">24/7</div>
                <div class="text-xs text-slate-400 mt-1">Support</div>
            </div>
            <div class="bg-slate-950 p-4 md:p-5">
                <div class="font-display text-3xl font-bold text-white">∞</div>
                <div class="text-xs text-slate-400 mt-1">Tickets</div>
            </div>
        </div>
        <div class="flex items-center space-x-2 pt-2">
            <h3 class="font-display text-xl font-bold text-white">Meet Our Team</h3>
        </div>
        <div class="space-y-4">
            @forelse ($members as $member)
                @php
                    $positions = $member->position;
                    $mainPosition = $positions->first(fn ($p) => (bool) $p->pivot->is_primary) ?? $positions->first();
                    $otherPositions = $positions->reject(fn ($p) => $mainPosition && $p->id === $mainPosition->id);
                    $mainDepartment = $member->department->first(fn ($d) => (bool) $d->pivot->is_primary) ?? $member->department->first();
                    $initials = collect(preg_split('/\s+/', trim($member->employee_name)))->filter()->take(2)
                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                    $mail = $member->company_email ?: $member->email;
                    $phone = preg_replace('/[^0-9+]/', '', (string) $member->telp_number);
                    $since = $member->join_date ? \Carbon\Carbon::parse($member->join_date)->translatedFormat('F Y') : null;
                @endphp
                <div
                    class="bg-slate-900 rounded-2xl border border-slate-800 overflow-hidden hover:border-slate-700 transition-colors duration-200 group">
                    <div class="p-5">
                        <div class="flex items-center gap-4">
                            <div class="relative flex-shrink-0">
                                <div class="relative w-20 h-20 rounded-2xl bg-slate-800 overflow-hidden">
                                    <div class="w-full h-full flex items-center justify-center font-display text-2xl font-bold text-blue-400">
                                        {{ $initials ?: 'IT' }}
                                    </div>
                                    @if ($member->photos)
                                        <img src="{{ Storage::disk('s3')->url($member->photos) }}"
                                            alt="{{ $member->employee_name }}" loading="lazy"
                                            class="absolute inset-0 w-full h-full object-cover"
                                            onerror="this.remove()">
                                    @endif
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-lg font-bold text-white">{{ $member->employee_name }}</h4>
                                <p class="text-sm text-blue-400 font-medium">{{ $mainPosition->name ?? ($mainDepartment->department_name ?? 'Information Technology') }}</p>
                                <div class="flex flex-wrap items-center gap-2 mt-2">
                                    @foreach ($otherPositions as $position)
                                        <span class="px-2.5 py-1 bg-blue-500/20 text-blue-400 text-xs font-semibold rounded-lg">
                                            {{ $position->name }}
                                        </span>
                                    @endforeach
                                    <span class="px-2.5 py-1 bg-green-500/20 text-green-400 text-xs font-semibold rounded-lg">
                                        {{ $member->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-800 flex flex-wrap gap-x-6 gap-y-1 text-sm text-slate-400">
                            <span>{{ $mainDepartment->department_name ?? 'Information Technology' }}</span>
                            @if ($since)
                                <span>Since {{ $since }}</span>
                            @endif
                        </div>
                        @if ($mail || ($phone && auth()->check()))
                            <div class="mt-4 flex items-center gap-3">
                                @if ($mail)
                                    <a href="mailto:{{ $mail }}"
                                        class="flex-1 py-2 bg-slate-700/50 hover:bg-slate-700 text-slate-300 text-xs font-medium rounded-lg transition-colors flex items-center justify-center gap-2">
                                        <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <span>Email</span>
                                    </a>
                                @endif
                                @auth
                                    @if ($phone)
                                        <a href="tel:{{ $phone }}"
                                            class="flex-1 py-2 bg-slate-700/50 hover:bg-slate-700 text-slate-300 text-xs font-medium rounded-lg transition-colors flex items-center justify-center gap-2">
                                            <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            <span>Call</span>
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-700 p-6 text-sm text-slate-400">
                    No active Information Technology employees found.
                </div>
            @endforelse
        </div>
        <div
            class=" bg-blue-500/10 border border-blue-500/30 rounded-2xl p-5 text-center">
            <h3 class="text-lg font-bold text-white mb-2">{{ __('auth.help') }}</h3>
            <p class="text-sm text-slate-400 mb-4">{{ __('auth.help2') }}</p>
            <a href="{{ route('openticket') }}"
                class="inline-flex items-center space-x-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg transition-colors duration-300">
                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Make new ticket</span>
            </a>
        </div>
    </div>
    <footer class="bg-dark dark:bg-slate-900  mt-auto">
        <div class="px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                {{-- Company Info --}}
                <div class="space-y-3">
                    <div class="flex items-center space-x-2">
                            <img src="{{ asset('img/AsianBay.png') }}"
                                    class="w-8 h-8 select-none pointer-events-none" draggable="false" alt="icon">
                        <h3 class="text-sm font-bold text-slate-900 text-white">{{ __('auth.departemen') }}
                        </h3>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-400">
                        {{ __('auth.departemennote') }}
                    </p>
                </div>
            </div>
            {{-- Bottom Bar --}}
            <div class="mt-6 pt-6 border-t border-slate-200 dark:border-slate-800">
                <div class="flex flex-col sm:flex-row justify-between items-center space-y-2 sm:space-y-0">
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        © {{ date('Y') }} SerTix. Developed by Edwin Sirait
                    </p>
                </div>
            </div>
        </div>
    </footer>
@endsection
