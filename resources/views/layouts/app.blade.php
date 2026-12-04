<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>@yield('title', 'IT Departments Ticketing')</title>
    <link rel="icon" type="image/png" href="{{ Storage::disk('s3')->url('logos/asianbay_logomark.ico') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <script>
        (function() {
            document.documentElement.classList.add('dark');
            document.documentElement.style.colorScheme = 'dark';
            try { if (localStorage.getItem('tix-theme') === 'light') { document.documentElement.setAttribute('data-theme', 'light'); document.documentElement.style.colorScheme = 'light'; } } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@600;700&family=Instrument+Sans:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <meta name="theme-color" content="#121916">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        html,
        body {
            background-color: var(--color-paper-2) !important;
            color: var(--color-ink) !important;
        }
    </style>
</head>

<body class="bg-slate-950 text-slate-100 antialiased">
    <aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
        <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-slate-900 border-r border-slate-800 px-5 pb-4">
            <div class="flex h-20 shrink-0 items-center border-b border-slate-800">
                <img src="{{ Storage::disk('s3')->url('logos/asianbay.png') }}"
                    class="h-10 w-10 select-none pointer-events-none" draggable="false" alt="icon">
                <div class="ml-3">
                    <h2 class="font-display text-base font-bold text-white">IT Departments</h2>
                    <p class="text-xs text-slate-400">Ticketing System</p>
                </div>
            </div>
            <nav class="flex flex-1 flex-col">
                <ul role="list" class="flex flex-1 flex-col gap-y-7">
                    <li>
                        <ul role="list" class="-mx-2 space-y-1">
                            <li>
                                <a href="{{ route('dashboard') }}"
                                    class="group flex items-center gap-x-3 rounded-lg px-3 py-2 text-sm leading-6 font-medium transition-colors
                                   {{ request()->routeIs('dashboard')
                                       ? 'bg-slate-800 text-white shadow-[inset_3px_0_0_var(--color-accent)]'
                                       : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                                    <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    Dashboard
                                </a>
                            </li>
                            @role('admin|executor')
                                <li>
                                    <a href="{{ route('resolvetickets') }}"
                                        class="group flex items-center gap-x-3 rounded-lg px-3 py-2 text-sm leading-6 font-medium transition-colors
                                   {{ request()->routeIs('resolvetickets')
                                       ? 'bg-slate-800 text-white shadow-[inset_3px_0_0_var(--color-accent)]'
                                       : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                                        <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Resolved Tickets
                                    </a>
                                </li>
                            @endrole
                            @role('human')
                            @endrole
                            @role('admin')
                                <li>
                                    <a href="{{ route('users') }}"
                                        class="group flex items-center gap-x-3 rounded-lg px-3 py-2 text-sm leading-6 font-medium transition-colors
                                   {{ request()->routeIs('users')
                                       ? 'bg-slate-800 text-white shadow-[inset_3px_0_0_var(--color-accent)]'
                                       : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                                        <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                        Users
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('ticketcategories.index') }}"
                                        class="group flex items-center gap-x-3 rounded-lg px-3 py-2 text-sm leading-6 font-medium transition-colors
                                   {{ request()->routeIs('ticketcategories.*')
                                       ? 'bg-slate-800 text-white shadow-[inset_3px_0_0_var(--color-accent)]'
                                       : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                                        <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                        Master Category
                                    </a>
                                </li>
                            @endrole
                            @role('human')
                                <li>
                                    <a href="{{ route('openticket') }}"
                                        class="group flex items-center gap-x-3 rounded-lg px-3 py-2 text-sm leading-6 font-medium transition-colors
                                   {{ request()->routeIs('openticket')
                                       ? 'bg-slate-800 text-white shadow-[inset_3px_0_0_var(--color-accent)]'
                                       : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                                        <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                        Create Ticket
                                    </a>
                                </li>
                            @endrole

                        </ul>
                    </li>
                    <li>
                        <div class="px-1 text-xs leading-6 text-slate-500 mb-1">
                            Settings</div>
                        <ul role="list" class="-mx-2 space-y-1">
                            <li>
                                <a href="{{ route('profile') }}"
                                    class="group flex items-center gap-x-3 rounded-lg px-3 py-2 text-sm leading-6 font-medium transition-colors
                                   {{ request()->routeIs('profile')
                                       ? 'bg-slate-800 text-white shadow-[inset_3px_0_0_var(--color-accent)]'
                                       : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                                    <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                    Profile
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about') }}"
                                    class="group flex items-center gap-x-3 rounded-lg px-3 py-2 text-sm leading-6 font-medium text-slate-400 hover:bg-slate-800/60 hover:text-white transition-colors">
                                    <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                                    </svg>
                                    About
                                </a>
                            </li>
                        </ul>
                    </li>
                    @auth
                        <li class="mt-auto">
                            <div class="flex items-center justify-between px-3 py-2.5 border border-slate-800 rounded-lg">
                                <div class="flex items-center gap-x-3 min-w-0">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-white truncate">
                                            {{ Auth::user()->employee->employee_name ?? ' +62 812-3456-9999' }}
                                        </p>
                                        <p class="text-xs text-slate-400 truncate">
                                            {{ Auth::user()->employee->email ?? ' +62 812-3456-9999' }}</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endauth
                </ul>
            </nav>
        </div>
    </aside>
    <div class="lg:pl-72">
        <div
            class="max-w-md lg:max-w-none mx-auto min-h-screen flex flex-col bg-slate-950">

            <header
                class="sticky top-0 z-40 bg-slate-950 border-b border-slate-800">
                <div class="px-4 sm:px-6 lg:px-8 py-4 lg:py-5">
                    <div class="flex items-center justify-between mb-4 lg:hidden">
                        <div class="flex items-center space-x-3">
                            <img src="{{ Storage::disk('s3')->url('logos/asianbay.png') }}"
                                class="w-10 h-10 select-none pointer-events-none" draggable="false" alt="icon">
                            <div>
                                <h2 class="text-sm font-bold text-white">@yield('company', 'IT Departments')</h2>
                                <p class="text-xs text-slate-400 font-medium">Ticketing</p>
                            </div>
                        </div>
                        <button type="button" class="theme-switch lg:hidden" data-theme-switch aria-label="Switch to light mode" aria-pressed="false">
                                <svg aria-hidden="true" class="icon-moon w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z" /></svg>
                                <svg aria-hidden="true" class="icon-sun w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" /><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" /></svg>
                            </button>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3 lg:space-x-4">
                            <div>
                                <h1 class="font-display text-xl lg:text-2xl font-bold text-white">
                                    @yield('header', 'Dashboard')
                                </h1>
                                <p class="text-sm text-slate-400 mt-0.5">
                                    @yield('subtitle', 'Manage your support tickets')
                                </p>
                            </div>
                        </div>
                        <div class="hidden lg:flex items-center gap-3">
                            <button type="button" class="theme-switch" data-theme-switch aria-label="Switch to light mode" aria-pressed="false">
                                <svg aria-hidden="true" class="icon-moon w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z" /></svg>
                                <svg aria-hidden="true" class="icon-sun w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" /><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" /></svg>
                            </button>
                        @auth
                            <div class="hidden lg:flex items-center space-x-3">
                                <form action="{{ route('logout.post') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex items-center h-9 px-3.5 border border-slate-700 text-slate-300 rounded-lg font-medium hover:text-red-400 hover:border-red-800 transition-colors text-sm">
                                        <svg aria-hidden="true" class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5" />
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        @endauth
                        </div>
                    </div>
                </div>
            </header>
            <main class="flex-1 pb-28 lg:pb-8 pt-6 lg:pt-8 px-4 sm:px-6 lg:px-8">

                @yield('content')
            </main>
            <footer class="mt-auto mb-24 lg:mb-0 border-t border-slate-800">

                <div class="px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                        <div class="space-y-3">
                            <div class="flex items-center space-x-2">
                                <img src="{{ Storage::disk('s3')->url('logos/asianbay.png') }}"
                                    class="w-8 h-8 select-none pointer-events-none" draggable="false"
                                    alt="icon">
                                <h3 class="font-display text-sm font-bold text-white">{{ __('auth.departemen') }}
                                </h3>
                            </div>
                            <p class="text-xs text-slate-600 dark:text-slate-400">
                                {{ __('auth.departemennote') }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-6 pt-6 border-t border-slate-800">
                        <div class="flex flex-col sm:flex-row justify-between items-center space-y-2 sm:space-y-0">
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                © {{ date('Y') }} SerTix. Developed by Edwin Sirait
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
            <div class="lg:hidden">
                @include('components.bottom-navguest')
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <script>
        (function() {
            var root = document.documentElement;
            function sync() {
                var light = root.getAttribute('data-theme') === 'light';
                root.style.colorScheme = light ? 'light' : 'dark';
                document.querySelectorAll('[data-theme-switch]').forEach(function(b) {
                    var label = light ? 'Switch to dark mode' : 'Switch to light mode';
                    b.setAttribute('aria-pressed', light ? 'true' : 'false');
                    b.setAttribute('aria-label', label);
                    b.title = label;
                });
                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', light ? '#f6f4ee' : '#121916');
            }
            document.addEventListener('click', function(e) {
                var b = e.target.closest('[data-theme-switch]');
                if (!b) return;
                var light = root.getAttribute('data-theme') !== 'light';
                if (light) root.setAttribute('data-theme', 'light'); else root.removeAttribute('data-theme');
                try { localStorage.setItem('tix-theme', light ? 'light' : 'dark'); } catch (err) {}
                sync();
            });
            sync();
        })();
    </script>
    <x-session-guard />
    @stack('scripts')
</body>

</html>
