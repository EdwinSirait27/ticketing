@extends('layouts.app')
@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('subtitle', 'Manage Dashboard Ticketing System')
@section('content')
    <style>
        /* Base DataTables Styling */
        .dataTables_wrapper {
            font-family: inherit;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: var(--color-ink);
            font-size: 0.875rem;
        }

        .dark .dataTables_wrapper .dataTables_length,
        .dark .dataTables_wrapper .dataTables_filter,
        .dark .dataTables_wrapper .dataTables_info,
        .dark .dataTables_wrapper .dataTables_paginate {
            color: var(--color-ink);
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--color-ink-2);
            border-radius: 0.5rem;
            padding: 0.5rem;
            font-size: 0.875rem;
            margin: 0 0.5rem;
        }

        .dark .dataTables_wrapper .dataTables_length select,
        .dark .dataTables_wrapper .dataTables_filter input {
            border-color: var(--color-rule-2);
            background-color: var(--color-rule);
            color: var(--color-ink);
        }

        /* Table Styling - Desktop Only */
        #users-table {
            width: 100% !important;
        }

        #users-table thead {
            background: var(--color-paper);
            color: var(--color-ink);
        }

        #users-table thead th {
            padding: 1rem;
            font-weight: 600;
            /* text-transform: uppercase; */
            font-size: 0.75rem;
            letter-spacing: 0;
            border: none;
            white-space: nowrap;
        }

        .dark #users-table thead {
            background: var(--color-paper-2);
        }

        #users-table tbody tr {
            border-bottom: 1px solid var(--color-ink);
            transition: background-color 0.2s;
        }

        .dark #users-table tbody tr {
            border-bottom-color: var(--color-ink);
        }

        #users-table tbody tr:hover {
            background-color: var(--color-paper);
        }

        .dark #users-table tbody tr:hover {
            background-color: var(--color-paper-3);
        }

        #users-table tbody td {
            padding: 1rem;
            color: var(--color-ink);
            font-size: 0.875rem;
            vertical-align: middle;
        }

        .dark #users-table tbody td {
            color: var(--color-ink-2);
        }

        /* Pagination Styling */
        .dataTables_wrapper .dataTables_paginate {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-top: 1rem;
            gap: 0.5rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            display: inline-block;
            padding: 0.5rem 0.75rem;
            margin: 0 0.125rem;
            border: 1px solid var(--color-ink-2);
            border-radius: 0.5rem;
            background-color: white;
            color: var(--color-rule-2);
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s, border-color 0.2s;
            min-width: 2rem;
            text-align: center;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: var(--color-ink);
            border-color: var(--color-ink-2);
            color: var(--color-paper-3);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--color-accent-fill);
            border-color: transparent;
            color: white;
            box-shadow: none;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
        .dataTables_wrapper .dataTables_paginate .paginate_button.next {
            font-weight: 600;
        }

        /* Dark mode pagination */
        .dark .dataTables_wrapper .dataTables_paginate .paginate_button {
            background-color: var(--color-paper-3);
            border-color: var(--color-rule);
            color: var(--color-ink-2);
        }

        .dark .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: var(--color-rule);
            border-color: var(--color-rule-2);
            color: var(--color-ink);
        }

        .dark .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--color-accent-fill);
            color: white;
        }

        /* Action Buttons */
        .btn-action {
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            transition: background-color 0.2s, color 0.2s, border-color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        .btn-action svg {
            width: 1rem;
            height: 1rem;
        }

        .btn-edit {
            background: var(--color-accent-fill);
            color: white;
            border: none;
        }

        .btn-edit:hover {
            box-shadow: none;
        }

        .btn-delete {
            background: var(--color-error-fill);
            color: white;
            border: none;
        }

        .btn-delete:hover {
            box-shadow: none;
        }

        .text-center {
            text-align: center;
        }

        /* ========== MOBILE CARD VIEW STYLES ========== */
        @media (max-width: 767px) {

            /* Hide desktop table view */
            #users-table-wrapper {
                display: none !important;
            }

            /* Show mobile card view */
            #mobile-cards-view {
                display: block !important;
            }

            /* Hide DataTables controls on mobile */
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_info {
                display: none !important;
            }

            /* Adjust pagination for mobile */
            .dataTables_wrapper .dataTables_paginate {
                justify-content: center;
                flex-wrap: wrap;
                gap: 0.25rem;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 0.4rem 0.6rem;
                font-size: 0.813rem;
            }
        }

        /* Desktop - Hide mobile cards */
        @media (min-width: 768px) {
            #mobile-cards-view {
                display: none !important;
            }

            #users-table-wrapper {
                display: block !important;
            }
        }

        /* Mobile Card Styles */
        .user-card {
            background: var(--color-paper-2);
            border: 1px solid var(--color-rule);
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 6px -1px color-mix(in oklab, var(--color-black) 30%, transparent);
            transition: background-color 0.3s, color 0.3s, border-color 0.3s;
        }

        .user-card:active {
            transform: scale(0.98);
        }

        .user-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--color-rule);
        }

        .user-card-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--color-accent-fill);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .user-card-title {
            flex: 1;
            margin-left: 0.75rem;
        }

        .user-card-name {
            color: var(--color-ink);
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 0.125rem;
        }

        .user-card-username {
            color: var(--color-muted);
            font-size: 0.813rem;
        }

        .user-card-body {
            display: grid;
            gap: 0.75rem;
        }

        .user-card-field {
            display: flex;
            align-items: flex-start;
        }

        .user-card-label {
            color: var(--color-muted);
            font-size: 0.75rem;
            font-weight: 600;
            /* text-transform: uppercase; */
            letter-spacing: 0;
            min-width: 90px;
            flex-shrink: 0;
        }

        .user-card-value {
            color: var(--color-ink-2);
            font-size: 0.875rem;
            flex: 1;
        }

        .user-card-badge {
            display: inline-block;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            background: var(--color-accent-fill);
            color: white;
        }

        .user-card-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            padding-top: 0.75rem;
            border-top: 1px solid var(--color-rule);
        }

        .user-card-actions .btn-action {
            flex: 1;
            justify-content: center;
            padding: 0.625rem;
            font-size: 0.875rem;
        }

        /* Mobile pagination */
        #mobile-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 1.5rem;
            gap: 0.5rem;
        }

        .mobile-page-btn {
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--color-rule);
            border-radius: 0.5rem;
            background-color: var(--color-paper-3);
            color: var(--color-ink-2);
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s, border-color 0.2s;
        }

        .mobile-page-btn:active {
            transform: scale(0.95);
        }

        .mobile-page-btn.active {
            background: var(--color-accent-fill);
            color: white;
            border-color: transparent;
        }

        .mobile-page-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .mobile-info-text {
            color: var(--color-muted);
            font-size: 0.813rem;
            text-align: center;
            margin-top: 0.75rem;
        }

        /* untuk select 2 */
        /* ===== Select2 Container ===== */
        .select2-container .select2-selection--single {
            background-color: var(--color-faint);
            /* dark-800 */
            border: 1px solid color-mix(in oklab, var(--color-ink) 10%, transparent);
            border-radius: 0.5rem;
            height: 40px;
            display: flex;
            align-items: center;
        }

        /* warna placeholder */
        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: var(--color-ink);
            /* slate-400 */
        }

        /* kalau mau beda saat focus */
        .select2-container--open .select2-selection__placeholder {
            color: var(--color-faint);
            /* slate-300 */
        }


        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: var(--color-ink);
            padding-left: 0.75rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100%;
            right: 8px;
        }

        /* ===== Dropdown ===== */
        .select2-dropdown {
            background-color: var(--color-paper-3);
            /* dark */
            border: 1px solid color-mix(in oklab, var(--color-ink) 10%, transparent);
        }

        /* option normal */
        .select2-results__option {
            color: var(--color-ink);
            /* text-slate-200 */
        }

        /* hover */
        .select2-results__option--highlighted {
            background-color: var(--color-rule) !important;
            /* dark-600 */
            color: var(--color-ink) !important;
        }

        /* selected */
        .select2-results__option--selected {
            background-color: var(--color-accent-fill) !important;
            /* blue-600 */
            color: var(--color-ink) !important;
        }

        /* search box */
        .select2-search__field {
            background-color: var(--color-paper-2);
            color: var(--color-ink);
            border: 1px solid color-mix(in oklab, var(--color-ink) 10%, transparent);
        }
    </style>
    @role('admin|executor')
        <div class="space-y-4 md:space-y-6">
            {{-- Statistics Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-slate-800 border border-slate-800 rounded-2xl overflow-hidden">
                {{-- <a href="{{ route('dashboard.filtertoday', ['filter' => 'Open']) }}" class="block"> --}}
                <a href="{{ route('dashboard.filteropen', ['filteropen' => 'Open']) }}" class="block">

                    <div
                        class="h-full bg-slate-950 p-4 md:p-5 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm text-slate-400">All Open Tickets</h3>
                        </div>
                        <p class="font-display text-3xl md:text-4xl font-bold mb-1">{{ $opentickets ?? 0 }}</p>
                        <p class="text-slate-400 text-xs">Open Tickets</p>
                        @if ($responseoverdue > 0)
                            <p class="mt-1 text-xs text-red-400">{{ $responseoverdue }} Response Overdue</p>
                        @endif
                    </div>
                </a>


                <a href="{{ route('dashboard.filterprogress', ['filterprogress' => 'Progress']) }}" class="block">

                    <div
                        class="h-full bg-slate-950 p-4 md:p-5 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm text-slate-400">In Progress</h3>
                        </div>
                        <p class="font-display text-3xl md:text-4xl font-bold mb-1">{{ $onprogressticket ?? 0 }}</p>
                        <p class="text-slate-400 text-xs">On Progress Tickets</p>
                    </div>
                </a>
                <a href="{{ route('dashboard.filterclosed', ['filterclosed' => 'Closed']) }}" class="block">

                    <div
                        class="h-full bg-slate-950 p-4 md:p-5 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm text-slate-400">Closed</h3>
                        </div>
                        <p class="font-display text-3xl md:text-4xl font-bold mb-1">{{ $closedtickets ?? 0 }}</p>
                        <p class="text-slate-400 text-xs">Closed Tickets</p>
                    </div>
                </a>
                <a href="{{ route('dashboard.filteroverdue', ['filteroverdue' => 'Overdue']) }}" class="block">

                    <div
                        class="h-full bg-slate-950 p-4 md:p-5 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm text-slate-400">Overdue</h3>
                        </div>
                        <p class="font-display text-3xl md:text-4xl font-bold mb-1">{{ $overdueticket ?? 0 }}</p>
                        <p class="text-slate-400 text-xs">Overdue's Ticket</p>
                    </div>
                </a>

            </div>
            <div class="space-y-4">
                <div class="bg-white/3 p-4 rounded-lg shadow-sm">
                    <h4 class="font-semibold text-white">SLA Compliance</h4>
                    <div class="mt-3">
                        <div class="w-full bg-white/5 rounded-full h-3 overflow-hidden">
                            <div class="h-3 rounded-full"
                                style="width: {{ $slaCompliance ?? 0 }}%; background: var(--color-accent-fill);">
                            </div>
                        </div>
                        <div class="mt-2 text-sm text-slate-300">
                            @if (is_null($slaCompliance))
                                N/A — no ticket has reached its SLA yet
                            @else
                                {{ $slaCompliance }}% Ticket passes SLA ({{ $slaCompliant }} / {{ $slaTotal }})
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="p-3 rounded-lg bg-blue-500/10">
                        <div class="text-xs text-slate-300">Assigned to Me</div>
                        <div class="text-xl font-bold text-blue-400">{{ $assignedtoyou ?? 0 }}</div>
                    </div>

                    <div class="p-3 rounded-lg bg-indigo-500/10">
                        <div class="text-xs text-slate-300">New Today</div>
                        <div class="text-xl font-bold text-indigo-400">{{ $todaysticket ?? 0 }}</div>
                    </div>

                    <div class="p-3 rounded-lg bg-red-500/10">
                        <div class="text-xs text-slate-300">High Priority</div>
                        <div class="text-xl font-bold text-red-400">{{ $highprior ?? 0 }}</div>
                    </div>

                    <div class="p-3 rounded-lg bg-green-500/10">
                        <div class="text-xs text-slate-300">Finished</div>
                        <div class="text-xl font-bold text-green-400">{{ $finishedtickettoyou ?? 0 }}</div>
                    </div>
                </div>
                <form method="GET" class="hidden md:block mb-6">

                    <div class="flex flex-wrap items-end gap-4">


                        <div>
                            <label for="month" class="text-white block mb-1">Month</label>

                            <input type="text" name="month" id="month" value="{{ request('month') }}"
                                placeholder="YYYY-MM"
                                class="px-3 py-2 rounded w-40
               bg-slate-900 text-white
               placeholder-slate-500
               border border-slate-700
               focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>



                        <!-- Quarter -->
                        <div>
                            <label class="text-white block mb-1">Quarter</label>
                            <select class="select2"name="quarter" id="quarter"
                                class="px-3 py-2 rounded bg-gray-800 text-white w-28">
                                <option value="">—</option>
                                <option value="Q1" {{ request('quarter') == 'Q1' ? 'selected' : '' }}>Q1</option>
                                <option value="Q2" {{ request('quarter') == 'Q2' ? 'selected' : '' }}>Q2</option>
                                <option value="Q3" {{ request('quarter') == 'Q3' ? 'selected' : '' }}>Q3</option>
                                <option value="Q4" {{ request('quarter') == 'Q4' ? 'selected' : '' }}>Q4</option>
                            </select>
                        </div>


                        <div>
                            <label class="text-white block mb-1">Year</label>

                            <input type="number" min="2025" name="year" id="year"
                                value="{{ request('year') }}" placeholder="example 2025"
                                class="px-3 py-2 rounded w-40
               bg-slate-900 text-white
               placeholder-slate-500
               border border-slate-700
               focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>



                        <div>
                            <label for="from" class="text-white block mb-1">From</label>

                            <input type="text" name="from" id="from" value="{{ request('from') }}"
                                placeholder="YYYY-MM-DD"
                                class="px-3 py-2 rounded w-40
               bg-slate-900 text-white
               placeholder-slate-500
               border border-slate-700
               focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>



                        <div>
                            <label for="to" class="text-white block mb-1">To</label>

                            <input type="text" name="to" id="to" value="{{ request('to') }}"
                                placeholder="YYYY-MM-DD"
                                class="px-3 py-2 rounded w-40
               bg-slate-900 text-white
               placeholder-slate-500
               border border-slate-700
               focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="text-white block mb-1">Category</label>
                            <select class="select2"id="category" name="category"
                                class="px-3 py-2 rounded bg-gray-800 text-white w-48">
                                <option value="">— All —</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Button -->
                        <div class="flex gap-2">
                            <button class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">
                                Apply
                            </button>
                            <a href="{{ url()->current() }}" class="text-red-400 py-2">Reset</a>
                        </div>
                    </div>
                </form>
                <div class="hidden md:block space-y-8">
                    <div>
                        <h3 class="text-white mb-2">Response Time (Open → Progress)</h3>
                        <canvas id="responseChart" height="100" role="img" aria-label="Response time chart, open to progress"></canvas>
                    </div>
                    <div>
                        <h3 class="text-white mb-2">Resolution Time (Progress → Closed)</h3>
                        <canvas id="resolutionChart" height="100" role="img" aria-label="Resolution time chart, progress to closed"></canvas>
                    </div>
                </div>
                {{-- Main Content Card --}}
                <div class="bg-slate-800 rounded-xl md:rounded-2xl shadow-lg border border-slate-700 overflow-hidden">
                    {{-- Card Header --}}
                    <div class="px-4 py-4 md:px-6 md:py-5 border-b border-slate-700">
                        <div class="flex flex-col gap-3 md:gap-4">
                            <div>
                                <h2 class="text-lg md:text-xl font-bold text-white">All Tickets</h2>
                                <p class="text-xs md:text-sm text-slate-400 mt-1">Manage and view all tickets users</p>
                            </div>

                            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2 md:gap-3">
                                {{-- Search Input --}}
                                <div class="flex flex-col gap-1">
                                    <label for="filterStatus" class="text-xs text-slate-300">Status</label>
                                    <select id="filterStatus" class="select2">

                                        <option value="">All Status</option>
                                        <option value="Open">Open</option>
                                        <option value="Progress">Progress</option>
                                        <option value="Closed">Closed</option>
                                        <option value="Overdue">Overdue</option>
                                    </select>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="filterCategory" class="text-xs text-slate-300">Category</label>

                                    <select id="filterCategory" class="select2">
                                        <option value="">All Category</option>

                                        <option value="Hardware & Software">Hardware & Software</option>
                                        <option value="Network">Network</option>
                                        <option value="Account & Access">Account & Access</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="filterSubCategory" class="text-xs text-slate-300">Sub Category</label>

                                    <select id="filterSubCategory" class="select2">
                                        <option value="">All Sub Categories</option>

                                        <option value="Hardware">Hardware</option>
                                        <option value="Software">Software</option>
                                        <option value="Connectivity">Connectivity</option>
                                        <option value="Infrastructure">Infrastructure</option>
                                        <option value="Account">Account</option>
                                        <option value="Access">Access</option>
                                        <option value="General">General</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="filterPriority" class="text-xs text-slate-300">Priority</label>

                                    <select id="filterPriority" class="select2">
                                        <option value="">All Priorities</option>
                                        <option value="Low">Low</option>
                                        <option value="Medium">Medium</option>
                                        <option value="High">High</option>
                                    </select>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="filterStore" class="text-xs text-slate-300">Locations</label>

                                    <select id="filterStore" class="select2">
                                        <option value="">All Locations</option>
                                        @foreach ($stores as $store)
                                            <option value="{{ $store->id }}">{{ $store->name }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="flex flex-col gap-1">
                                    <label for="dateFrom" class="text-xs text-slate-300">Date From</label>

                                    <input type="date" id="dateFrom" placeholder="YYYY-MM-DD"
                                        class="px-3 py-2 rounded w-40
               bg-slate-900 text-white
               placeholder-slate-500
               border border-slate-700
               focus:outline-none focus:ring-2 focus:ring-blue-400">
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="dateTo" class="text-xs text-slate-300">To</label>
                                    <input placeholder="YYYY-MM-DD" type="date" id="dateTo"
                                        class="px-3 py-2 rounded w-40
               bg-slate-900 text-white
               placeholder-slate-500
               border border-slate-700
               focus:outline-none focus:ring-2 focus:ring-blue-400">
                                </div>

                                <div class="flex flex-col gap-1">
                                    <label for="filterStatus" class="text-xs text-slate-300">Filter</label>

                                    <button id="btnFilter"
                                        class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg transition">
                                        Filter
                                    </button>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="filterStatus" class="text-xs text-slate-300">Reset Filter</label>

                                    <button id="btnReset"
                                        class="px-4 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 rounded-lg transition">
                                        Reset
                                    </button>
                                </div>
                                <div class="relative flex-1">
                                    <input type="text" id="table-search" placeholder="Search ticket no. or title"
                                        class="w-full pl-10 pr-4 py-2 border border-slate-600 rounded-lg bg-slate-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-slate-400">
                                    <svg aria-hidden="true" class="absolute left-3 top-2.5 w-5 h-5 text-slate-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Card Body --}}
                    <div class="p-4 md:p-6">
                        {{-- Loading State --}}
                        <div id="loading-state" class="flex items-center justify-center py-12">
                            <div class="text-center">
                                <svg aria-hidden="true" class="animate-spin h-10 w-10 text-blue-400 mx-auto mb-4" fill="none"
                                    viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <p class="text-slate-400 text-sm">Loading tickets...</p>
                            </div>
                        </div>

                        <div id="users-table-wrapper" class="overflow-x-auto -mx-4 md:mx-0" style="display: none;">
                            <div class="inline-block min-w-full align-middle">
                                <div class="overflow-hidden">
                                    <table class="min-w-full divide-y divide-slate-700" id="users-table">
                                        <thead class="bg-slate-900">
                                            <tr>
                                                <th class="text-center">No.</th>
                                                <th class="text-center">Users</th>
                                                <th class="text-center">Location</th>
                                                <th class="text-center">Executor</th>
                                                <th class="text-center">Title</th>
                                                <th class="text-center">Category</th>
                                                <th class="text-center">SCat</th>
                                                <th class="text-center">Priority</th>
                                                <th class="text-center">Created</th>
                                                <th class="text-center">Ticket No.</th>
                                                <th class="text-center">Queue</th>
                                                <th class="text-center">Finished</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Action</th>

                                            </tr>
                                        </thead>
                                        <tbody class="bg-slate-800 divide-y divide-slate-700">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div id="mobile-cards-view" style="display: none;">
                            <div id="mobile-cards-container">
                            </div>
                            <div id="mobile-pagination"></div>
                            <div id="mobile-info" class="mobile-info-text"></div>
                        </div>
                    </div>
                </div>
            </div>

            @push('scripts')
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


                <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
                <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        flatpickr("#month", {
                            dateFormat: "Y-m",
                            // monthSelect needs flatpickr's own calendar; the native mobile picker has none and crashes the plugin
                            disableMobile: true,
                            plugins: [
                                new monthSelectPlugin({
                                    shorthand: true,
                                    dateFormat: "Y-m",
                                    altFormat: "F Y"
                                })
                            ]
                        });
                    });
                    document.addEventListener('DOMContentLoaded', function() {
                        flatpickr("#from", {
                            dateFormat: "Y-m-d",
                            defaultDate: "{{ request('from') }}",
                            allowInput: true
                        });
                    });
                    document.addEventListener('DOMContentLoaded', function() {
                        flatpickr("#to", {
                            dateFormat: "Y-m-d",
                            defaultDate: "{{ request('to') }}",
                            allowInput: true
                        });
                    });
                    document.addEventListener('DOMContentLoaded', function() {
                        flatpickr("#dateFrom", {
                            dateFormat: "Y-m-d",
                            defaultDate: "{{ request('dateFrom') }}",
                            allowInput: true
                        });
                    });
                    document.addEventListener('DOMContentLoaded', function() {
                        flatpickr("#dateTo", {
                            dateFormat: "Y-m-d",
                            defaultDate: "{{ request('dateTo') }}",
                            allowInput: true
                        });
                    });
                </script>
                <script>
                    const priorities = @json($priorities);
                    const chartLabels = @json($executorStats->pluck('name'));

                    const responseData = @json(
                        $executorStats->map(function ($ex) use ($priorities) {
                            return $priorities->map(fn($p) => $ex['response_by_priority'][$p]['avg'])->all();
                        }));

                    const resolutionData = @json(
                        $executorStats->map(function ($ex) use ($priorities) {
                            return $priorities->map(fn($p) => $ex['resolution_by_priority'][$p]['avg'])->all();
                        }));


                    const colors = [
                        'rgba(100, 200, 151, 0.8)', // Low  → Hijau
                        'rgba(232, 189, 109, 0.8)', // Medium → Kuning
                        'rgba(239, 127, 116, 0.8)', // High → Merah
                    ];
                </script>
                <script>
                    const ctxResponse = document.getElementById('responseChart').getContext('2d');

                    const responseDatasets = priorities.map((priority, i) => ({
                        label: `Priority ${priority}`,



                        data: responseData.map(r => r[i]),
                        backgroundColor: colors[i],
                    }));

                    new Chart(ctxResponse, {
                        type: 'bar',
                        data: {
                            labels: chartLabels,
                            datasets: responseDatasets
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'Average Response Time per Executor (minutes)'
                                },
                                tooltip: {
                                    mode: 'index',
                                    intersect: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                </script>

                <script>
                    const ctxResolution = document.getElementById('resolutionChart').getContext('2d');

                    const resolutionDatasets = priorities.map((priority, i) => ({
                        label: `Priority ${priority}`,
                        data: resolutionData.map(r => r[i]),
                        backgroundColor: colors[i],
                    }));

                    new Chart(ctxResolution, {
                        type: 'bar',
                        data: {
                            labels: chartLabels,
                            datasets: resolutionDatasets
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'Average Resolution Time per Executor (minutes)'
                                },
                                tooltip: {
                                    mode: 'index',
                                    intersect: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                </script>

                <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

                <script>
                    $(document).ready(function() {
                        $('#filterCategory').select2({
                            placeholder: 'Choose Category...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#filterCategory').parent()
                        });
                        $('#filterSubCategory').select2({
                            placeholder: 'Choose Sub Category...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#filterSubCategory').parent()
                        });

                        $('#filterStatus').select2({
                            placeholder: 'Choose Status...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#filterStatus').parent()
                        });

                        $('#filterPriority').select2({
                            placeholder: 'Choose Priority...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#filterPriority').parent()
                        });
                        $('#quarter').select2({
                            placeholder: 'Choose Quarter...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#quarter').parent()
                        });
                        $('#category').select2({
                            placeholder: 'Choose Category...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#category').parent()
                        });
                        $('#filterStore').select2({
                            placeholder: 'Choose Location...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#filterStore').parent()
                        });

                    });
                </script>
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
                <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
                <script>
                    const urlParams = new URLSearchParams(window.location.search);
                    let filterOpen = urlParams.get('filteropen');
                    let filterProgress = urlParams.get('filterprogress');
                    let filterOverdue = urlParams.get('filteroverdue');
                    let filterClosed = urlParams.get('filterclosed');
                </script>


                <script>
                    $(function() {
                        var table = $('#users-table').DataTable({
                            processing: true,
                            serverSide: true,
                            responsive: true,
                            lengthMenu: [
                                [10, 25, 50, 100, -1],
                                [10, 25, 50, 100, "All"]
                            ],
                            ajax: {
                                url: "{{ route('allticketforadmins.allticketforadmins') }}",
                                data: function(d) {
                                    d.status = $('#filterStatus').val();
                                    d.category = $('#filterCategory').val();
                                    d.sub_category = $('#filterSubCategory').val();
                                    d.priority = $('#filterPriority').val();
                                    // d.store = $('#filterStore').val();
                                    d.store_id = $('#filterStore').val(); // <- tambahan

                                    d.date_from = $('#dateFrom').val();
                                    d.date_to = $('#dateTo').val();
                                    d.filteropen = d.status ? null : filterOpen;
                                    d.filterprogress = d.status ? null : filterProgress;
                                    d.filteroverdue = d.status ? null : filterOverdue;
                                    d.filterclosed = d.status ? null : filterClosed;
                                }
                            },
                            columnDefs: [{
                                targets: '_all',
                                className: 'dt-center'
                            }],
                            columns: [{
                                    data: 'DT_RowIndex',
                                    name: 'DT_RowIndex',
                                    width: '5%',
                                    orderable: false,
                                    searchable: false
                                },


                                // {
                                //     data: 'employee_name',
                                //     name: 'employees_tables.employee_name',
                                //     width: '15%',
                                //     className: 'text-center',
                                //     orderable: true,
                                //     searchable: true
                                // },
                                {
                                    data: 'employee_name',
                                    name: 'employee_name', // hilangkan reference ke tabel lain
                                    width: '15%',
                                    className: 'text-center',
                                    orderable: true,
                                    searchable: false // <- ini kuncinya
                                },
                                {
                                    data: 'store_name',
                                    name: 'store_name',
                                    width: '10%',
                                    className: 'text-center',
                                    orderable: true,
                                    searchable: false
                                },

                                {
                                    data: 'executor_employee_name',
                                    name: 'executor_employee_name',
                                    width: '15%',
                                    orderable: true,
                                    searchable: false
                                },
                                {
                                    data: 'title',
                                    name: 'title',
                                    width: '15%',
                                    className: 'text-center'
                                },
                                {
                                    data: 'category',
                                    name: 'category',
                                    width: '10%',
                                    className: 'text-center'
                                },
                                {
                                    data: 'sub_category',
                                    name: 'sub_category',
                                    width: '10%',
                                    className: 'text-center',
                                    render: function(data, type, row) {
                                        return data ? data : '-';
                                    }
                                },
                                {
                                    data: 'priority',
                                    name: 'priority',
                                    width: '5%',
                                    className: 'text-center',
                                    render: function(data) {
                                        return data ? data : 'empty';
                                    }
                                },


                                {
                                    data: 'created_at',
                                    name: 'created_at',
                                    width: '20%',
                                    className: 'text-center'
                                },
                                {
                                data: 'ticket_number',
                                name: 'ticket_number',
                                width: '10%',
                                className: 'text-center',
                                render: function(data) {
                                    return data ? `<span style="white-space:nowrap">${data}</span>` : '-';
                                }
                            },
                            {
                                    data: 'queue_number',
                                    name: 'queue_number',
                                    width: '5%',
                                    className: 'text-center'
                                },
                                {
                                    data: 'finished',
                                    name: 'finished',
                                    width: '20%',
                                    className: 'text-center'
                                },
                                {
                                    data: 'status',
                                    name: 'status',
                                    width: '10%',
                                    className: 'text-center',
                                    render: function(data, type, row) {
                                        if (!data) return '-';

                                        let status = data.toLowerCase();
                                        let badgeClass = 'bg-slate-500 text-white';

                                        if (status === 'closed') {
                                            badgeClass = 'bg-green-600 text-white'; // SUCCESS
                                        } else if (status === 'open') {
                                            badgeClass = 'bg-blue-600 text-white';
                                        } else if (status === 'progress') {
                                            badgeClass = 'bg-yellow-500 text-black';
                                        } else if (status === 'overdue') {
                                            badgeClass = 'bg-red-500 text-black';
                                        }
                                        return `
            <span class="px-3 py-1 rounded-full text-xs font-semibold ${badgeClass}">
                ${data}
            </span> ${row.response_overdue ? '<span class="inline-flex mt-1 px-3 py-1 rounded-full text-xs font-semibold bg-red-500 text-black">Response Overdue</span>' : ''}
        `;
                                    }
                                },


                                {
                                    data: 'action',
                                    name: 'action',
                                    width: '30%',
                                    className: 'text-center',
                                    orderable: false,
                                    searchable: false
                                },

                            ],
                            language: {
                                lengthMenu: "_MENU_",
                                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                                infoEmpty: "Showing 0 to 0 of 0 entries",
                                infoFiltered: "(filtered from _MAX_ total entries)",
                                paginate: {
                                    first: "First",
                                    last: "Last",
                                    next: "Next",
                                    previous: "Prev"
                                }
                            },
                            pageLength: 10,

                            dom: '<"flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4"' +
                                '<"length-wrapper flex items-center gap-2"lB>' +
                                '<"info-wrapper"i>' +
                                '>' +
                                'rtip',
                            buttons: [{
                                extend: 'excelHtml5',
                                text: 'Export Excel',
                                filename: function() {
                                    let d = new Date();
                                    let yyyy = d.getFullYear();
                                    let mm = String(d.getMonth() + 1).padStart(2, '0');
                                    let dd = String(d.getDate()).padStart(2, '0');
                                    return `IT Ticket Export_${yyyy}-${mm}-${dd}`;
                                },
                                title: 'Ticket Export',
                                className: 'px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm',
                                exportOptions: {
                                    columns: ':not(:last-child)'
                                }
                            }],



                            initComplete: function() {
                                $('#loading-state').hide();
                                $('#users-table-wrapper').fadeIn();

                                var info = this.api().page.info();
                                $('#total-users').text(info.recordsTotal);

                                // Initialize mobile view
                                renderMobileCards();
                            },
                            drawCallback: function() {
                                var info = this.api().page.info();
                                $('#total-users').text(info.recordsTotal);

                                // Update mobile view
                                if ($(window).width() < 768) {
                                    renderMobileCards();
                                }
                            }
                        });
                        $('#btnFilter').on('click', function() {
                            table.ajax.reload();
                        });

                        $('#btnReset').on('click', function() {
                            // $('#filterStatus').val('');
                            $('#filterStatus').val('').trigger('change');

                            $('#filterCategory').val('').trigger('change');
                            $('#filterSubCategory').val('').trigger('change');
                            $('#filterPriority').val('').trigger('change');
                            $('#dateFrom').val('').trigger('change');
                            $('#dateTo').val('').trigger('change');
                            $('#filterStore').val('').trigger('change');
                            filterOpen = filterProgress = filterOverdue = filterClosed = null;
                            table.ajax.reload();
                        });


                        // Custom search functionality
                        $('#table-search').on('keyup', function() {
                            table.search(this.value).draw();
                        });



                        // Function to render mobile cards
                        function renderMobileCards() {
                            if ($(window).width() >= 768) return;

                            var data = table.rows({
                                page: 'current'
                            }).data();
                            var container = $('#mobile-cards-container');
                            container.empty();

                            if (data.length === 0) {
                                container.html('<div class="text-center py-8 text-slate-400">No tickets found</div>');
                                return;
                            }

                            data.each(function(ticket) {
                                var initials = ticket.user?.employee?.employee_name ? ticket.user?.employee?.employee_name
                                    .substring(0, 2).toUpperCase() : 'U';

                                var card = `
                            <div class="user-card">
                                <div class="user-card-header">
                                    <div class="user-card-avatar">${initials}</div>
                                    <div class="user-card-title">
                                        <div class="user-card-name">${ticket.user?.employee?.employee_name || 'N/A'}</div>
                                        <div class="user-card-username">Ticket No : ${ticket.ticket_number || '-'}</div>
                                        <div class="user-card-username">Queue Number : ${ticket.queue_number}</div>
                                    </div>
                                </div>
                                <div class="user-card-body">
                                    <div class="user-card-field">
                                        <div class="user-card-label">Title</div>
                                        <div class="user-card-value">${ticket.title || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Location</div>
    <div class="user-card-value">${ticket.store?.name || 'empty'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Categories</div>
                                        <div class="user-card-value">${ticket.category || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Sub Categories</div>
                                        <div class="user-card-value">${ticket.sub_category || 'N/A'}</div>
                                    </div>
                                  
                                    <div class="user-card-field">
                                        <div class="user-card-label">Priotity</div>
                                        <div class="user-card-value">${ticket.priority || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Created</div>
                                        <div class="user-card-value">${ticket.created_at || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Executor</div>
                                        <div class="user-card-value">${ticket.executor_employee_name || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Progress At</div>
                                        <div class="user-card-value">${ticket.progressed_at || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Estimation</div>
                                        <div class="user-card-value">${ticket.estimation || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Estimation To</div>
                                        <div class="user-card-value">${ticket.estimation_to || 'N/A'}</div>
                                    </div>
                                        <div class="user-card-field">
                                            <div class="user-card-label">Finished</div>
                                            <div class="user-card-value">${ticket.finished || 'N/A'}</div>
                                        </div>
                                    <div class="user-card-field">
                                    <div class="user-card-label">Status</div>
                                    <div class="user-card-value">
                                    ${(() => {
                                        const status = ticket.status || 'N/A';
                                    
                                        let cls = 'bg-slate-500';
                                        if (status === 'Open') cls = 'bg-blue-500';
                                        else if (status === 'Progress') cls = 'bg-yellow-500';
                                        else if (status === 'Overdue') cls = 'bg-red-500';
                                        else if (status === 'Closed') cls = 'bg-green-600';
                                    
                                        return `
                                                                                                                                                                                                                                            <span class="inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold text-white rounded-full ${cls}">
${status}</span> ${ticket.response_overdue ? '<span class="inline-flex mt-1 px-3 py-1 rounded-full text-xs font-semibold bg-red-500 text-black">Response Overdue</span>' : ''}`;
                                    })()}
                                </div>
                            </div>
                                <div class="user-card-actions">
                                Action${ticket.action}
                                </div>
                            </div>
                        `;
                                container.append(card);
                            });

                            // Update mobile pagination
                            renderMobilePagination();
                        }

                        // Function to render mobile pagination
                        function renderMobilePagination() {
                            var info = table.page.info();
                            var pagination = $('#mobile-pagination');
                            pagination.empty();

                            // Previous button
                            var prevBtn = $('<button class="mobile-page-btn">Prev</button>');
                            if (info.page === 0) prevBtn.prop('disabled', true);
                            prevBtn.on('click', function() {
                                table.page('previous').draw('page');
                            });
                            pagination.append(prevBtn);

                            // Page info
                            var pageInfo = $(`<span class="mobile-page-btn active">${info.page + 1} / ${info.pages}</span>`);
                            pagination.append(pageInfo);

                            // Next button
                            var nextBtn = $('<button class="mobile-page-btn">Next</button>');
                            if (info.page >= info.pages - 1) nextBtn.prop('disabled', true);
                            nextBtn.on('click', function() {
                                table.page('next').draw('page');
                            });
                            pagination.append(nextBtn);

                            // Info text
                            $('#mobile-info').text(`Showing ${info.start + 1} to ${info.end} of ${info.recordsTotal} entries`);
                        }

                        // Handle window resize
                        $(window).on('resize', function() {
                            if ($(window).width() < 768) {
                                renderMobileCards();
                            }
                        });
                    });
                </script>
            @endpush
    @endrole
    @role('human')
        <div class="space-y-4 md:space-y-6">
            {{-- Statistics Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-slate-800 border border-slate-800 rounded-2xl overflow-hidden">
                <div
                    class="h-full bg-slate-950 p-4 md:p-5 text-white">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm text-slate-400">My Ticket</h3>
                    </div>
                    <p class="font-display text-3xl md:text-4xl font-bold mb-1" id="total-users"></p>
                    {{-- <p class="font-display text-3xl md:text-4xl font-bold mb-1" id="total-users"></p> --}}
                    <p class="text-slate-400 text-xs">All My Tickets</p>
                </div>
                <div
                    class="h-full bg-slate-950 p-4 md:p-5 text-white">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm text-slate-400">In Progress</h3>
                    </div>
                    <p class="font-display text-3xl md:text-4xl font-bold mb-1">{{ $onprogresstickethuman ?? 0 }}</p>
                    <p class="text-slate-400 text-xs">My On Progress Tickets</p>
                </div>
                <div
                    class="h-full bg-slate-950 p-4 md:p-5 text-white">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm text-slate-400">Closed</h3>
                    </div>
                    <p class="font-display text-3xl md:text-4xl font-bold mb-1">{{ $closedtickethuman ?? 0 }}</p>
                    <p class="text-slate-400 text-xs">My Closed Tickets</p>
                </div>
                <div
                    class="h-full bg-slate-950 p-4 md:p-5 text-white">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm text-slate-400">Overdue</h3>
                    </div>
                    <p class="font-display text-3xl md:text-4xl font-bold mb-1">{{ $overduetickethuman ?? 0 }}</p>
                    <p class="text-slate-400 text-xs">My Overdue's Ticket</p>
                </div>
            </div>
            {{-- Main Content Card --}}
            <div class="bg-slate-800 rounded-xl md:rounded-2xl shadow-lg border border-slate-700 overflow-hidden">
                {{-- Card Header --}}
                <div class="px-4 py-4 md:px-6 md:py-5 border-b border-slate-700">
                    <div class="flex flex-col gap-3 md:gap-4">
                        <div>
                            <h2 class="text-lg md:text-xl font-bold text-white">All My Tickets</h2>
                            <p class="text-xs md:text-sm text-slate-400 mt-1">Manage and view all my tickets users</p>
                        </div>

                        <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2 md:gap-3">
                            {{-- Search Input --}}
                            <div class="flex flex-col gap-1">
                                <label for="filterStatus" class="text-xs text-slate-300">Status</label>
                                <select id="filterStatus" class="select2">

                                    <option value="">All Status</option>
                                    <option value="Open">Open</option>
                                    <option value="Progress">Progress</option>
                                    <option value="Closed">Closed</option>
                                    <option value="Overdue">Overdue</option>
                                </select>
                            </div>
                            <div class="flex flex-col gap-1">
                                <label for="filterCategory" class="text-xs text-slate-300">Category</label>

                                <select id="filterCategory" class="select2">
                                      <option value="">All Category</option>

                                        <option value="Hardware & Software">Hardware & Software</option>
                                        <option value="Network">Network</option>
                                        <option value="Account & Access">Account & Access</option>
                                        <option value="Others">Others</option>
                                </select>
                            </div>
                            <div class="flex flex-col gap-1">
                                <label for="filterPriority" class="text-xs text-slate-300">Priority</label>

                                <select id="filterPriority" class="select2">
                                    <option value="">All Priorities</option>
                                    <option value="Low">Low</option>
                                    <option value="Medium">Medium</option>
                                    <option value="High">High</option>
                                </select>
                            </div>
                            <div class="flex flex-col gap-1">
                                <label for="dateFrom" class="text-xs text-slate-300">Date From</label>

                                <input type="date" id="dateFrom" placeholder="YYYY-MM-DD"
                                    class="px-3 py-2 rounded w-40
               bg-slate-900 text-white
               placeholder-slate-500
               border border-slate-700
               focus:outline-none focus:ring-2 focus:ring-blue-400">
                            </div>
                            <div class="flex flex-col gap-1">
                                <label for="dateTo" class="text-xs text-slate-300">To</label>
                                <input placeholder="YYYY-MM-DD" type="date" id="dateTo"
                                    class="px-3 py-2 rounded w-40
               bg-slate-900 text-white
               placeholder-slate-500
               border border-slate-700
               focus:outline-none focus:ring-2 focus:ring-blue-400">
                            </div>

                            <div class="flex flex-col gap-1">
                                <label for="filterStatus" class="text-xs text-slate-300">Filter</label>

                                <button id="btnFilter"
                                    class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg transition">
                                    Filter
                                </button>
                            </div>
                            <div class="flex flex-col gap-1">
                                <label for="filterStatus" class="text-xs text-slate-300">Reset Filter</label>

                                <button id="btnReset"
                                    class="px-4 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 rounded-lg transition">
                                    Reset
                                </button>
                            </div>
                            <div class="relative flex-1">
                                <input type="text" id="table-search" placeholder="Search ticket no. or title"
                                    class="w-full pl-10 pr-4 py-2 border border-slate-600 rounded-lg bg-slate-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-slate-400">
                                <svg aria-hidden="true" class="absolute left-3 top-2.5 w-5 h-5 text-slate-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Body --}}
                <div class="p-4 md:p-6">
                    {{-- Loading State --}}
                    <div id="loading-state" class="flex items-center justify-center py-12">
                        <div class="text-center">
                            <svg aria-hidden="true" class="animate-spin h-10 w-10 text-blue-400 mx-auto mb-4" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            <p class="text-slate-400 text-sm">Loading tickets...</p>
                        </div>
                    </div>

                    <div id="users-table-wrapper" class="overflow-x-auto -mx-4 md:mx-0" style="display: none;">
                        <div class="inline-block min-w-full align-middle">
                            <div class="overflow-hidden">
                                <table class="min-w-full divide-y divide-slate-700" id="users-table">
                                    <thead class="bg-slate-900">
                                        <tr>
                                            <th class="text-center">No.</th>
                                            <th class="text-center">Location</th>
                                            <th class="text-center">Title</th>
                                            <th class="text-center">Categories</th>
                                            <th class="text-center">SCat</th>
                                            <th class="text-center">Executor</th>
                                            <th class="text-center">Priority</th>
                                            <th class="text-center">Created</th>
                                            <th class="text-center">Ticket No.</th>
                                            <th class="text-center">Queue</th>

                                            <th class="text-center">Estimation</th>
                                            <th class="text-center">Finished</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action</th>


                                        </tr>
                                    </thead>
                                    <tbody class="bg-slate-800 divide-y divide-slate-700">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div id="mobile-cards-view" style="display: none;">
                        <div id="mobile-cards-container">
                        </div>
                        <div id="mobile-pagination"></div>
                        <div id="mobile-info" class="mobile-info-text"></div>
                    </div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
            <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    flatpickr("#month", {
                        dateFormat: "Y-m",
                        disableMobile: true,
                        plugins: [
                            new monthSelectPlugin({
                                shorthand: true,
                                dateFormat: "Y-m",
                                altFormat: "F Y"
                            })
                        ]
                    });
                });
                document.addEventListener('DOMContentLoaded', function() {
                    flatpickr("#from", {
                        dateFormat: "Y-m-d",
                        defaultDate: "{{ request('from') }}",
                        allowInput: true
                    });
                });
                document.addEventListener('DOMContentLoaded', function() {
                    flatpickr("#to", {
                        dateFormat: "Y-m-d",
                        defaultDate: "{{ request('to') }}",
                        allowInput: true
                    });
                });
                document.addEventListener('DOMContentLoaded', function() {
                    flatpickr("#dateFrom", {
                        dateFormat: "Y-m-d",
                        defaultDate: "{{ request('dateFrom') }}",
                        allowInput: true
                    });
                });
                document.addEventListener('DOMContentLoaded', function() {
                    flatpickr("#dateTo", {
                        dateFormat: "Y-m-d",
                        defaultDate: "{{ request('dateTo') }}",
                        allowInput: true
                    });
                });
            </script>






            <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

            <script>
                $(document).ready(function() {
                    $('#filterCategory').select2({
                        placeholder: 'Choose Category...',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#filterCategory').parent()
                    });
                    $('#filterSubCategory').select2({
                        placeholder: 'Choose Sub Category...',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#filterSubCategory').parent()
                    });
                    $('#filterStatus').select2({
                        placeholder: 'Choose Status...',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#filterStatus').parent()
                    });
                    $('#filterPriority').select2({
                        placeholder: 'Choose Priority...',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#filterPriority').parent()
                    });
                    $('#quarter').select2({
                        placeholder: 'Choose Quarter...',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#quarter').parent()
                    });
                    $('#category').select2({
                        placeholder: 'Choose Category...',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#category').parent()
                    });
                });
            </script>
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
            <script>
                $(function() {
                    var table = $('#users-table').DataTable({
                        processing: true,
                        serverSide: true,
                        responsive: true,
                        lengthMenu: [
                            [10, 25, 50, 100, -1],
                            [10, 25, 50, 100, "All"]
                        ],
                        ajax: {
                            url: "{{ route('allmytickets.allmytickets') }}",
                            data: function(d) {
                                d.status = $('#filterStatus').val();
                                d.category = $('#filterCategory').val();
                                d.sub_category = $('#filterSubCategory').val();
                                d.priority = $('#filterPriority').val();
                                d.date_from = $('#dateFrom').val();
                                d.date_to = $('#dateTo').val();
                            }
                        },
                        columnDefs: [{
                            targets: '_all',
                            className: 'dt-center'
                        }],
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                width: '5%',
                                orderable: false,
                                searchable: false
                            },
                             {
                                    data: 'store_name',
                                    name: 'store_name',
                                    width: '10%',
                                    className: 'text-center',
                                    orderable: false,
                                    searchable: false
                                },



                            {
                                data: 'title',
                                name: 'title',
                                width: '15%'
                            },
                            {
                                data: 'category',
                                name: 'category',
                                width: '15%'
                            },
                            {
                                data: 'sub_category',
                                name: 'sub_category',
                                width: '10%',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return data ? data : 'empty';
                                }
                            },

                            {
                                data: 'executor_employee_name',
                                name: 'employees_tables.employee_name',
                                width: '15%',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'priority',
                                name: 'priority',
                                width: '5%',
                                render: function(data) {
                                    return data ? data : 'empty';
                                }
                            },

                            {
                                data: 'created_at',
                                name: 'created_at',
                                width: '15%',
                                render: function(data) {
                                    return data ? data : 'empty';
                                }
                            },
                            {
                                data: 'ticket_number',
                                name: 'ticket_number',
                                width: '10%',
                                className: 'text-center',
                                render: function(data) {
                                    return data ? `<span style="white-space:nowrap">${data}</span>` : '-';
                                }
                            },
                            {
                                data: 'queue_number',
                                name: 'queue_number',
                                width: '5%'
                            },
                            {
                                data: 'estimation',
                                name: 'estimation',
                                width: '15%',
                                render: function(data) {
                                    return data ? data : 'empty';
                                }
                            },

                            {
                                data: 'finished',
                                name: 'finished',
                                width: '15%',
                                render: function(data) {
                                    return data ? data : 'empty';
                                }
                            },
                            {
                                data: 'status',
                                name: 'status',
                                width: '15%',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    if (!data) return '-';

                                    let status = data.toLowerCase();
                                    let badgeClass = 'bg-slate-500 text-white';

                                    if (status === 'closed') {
                                        badgeClass = 'bg-green-600 text-white'; // SUCCESS
                                    } else if (status === 'open') {
                                        badgeClass = 'bg-blue-600 text-white';
                                    } else if (status === 'progress') {
                                        badgeClass = 'bg-yellow-500 text-black';
                                    } else if (status === 'overdue') {
                                        badgeClass = 'bg-red-500 text-black';
                                    }
                                    return `
                                       <span class="px-3 py-1 rounded-full text-xs font-semibold ${badgeClass}">
                                   ${data}
                                   </span> ${row.response_overdue ? '<span class="inline-flex mt-1 px-3 py-1 rounded-full text-xs font-semibold bg-red-500 text-black">Response Overdue</span>' : ''}
                                   `;
                                }
                            },

                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false,
                                width: '30%',
                                className: 'text-center'
                            },


                        ],
                        language: {
                            lengthMenu: "_MENU_",
                            info: "Showing _START_ to _END_ of _TOTAL_ entries",
                            infoEmpty: "Showing 0 to 0 of 0 entries",
                            infoFiltered: "(filtered from _MAX_ total entries)",
                            paginate: {
                                first: "First",
                                last: "Last",
                                next: "Next",
                                previous: "Prev"
                            }
                        },
                        pageLength: 10,
                        dom: '<"flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4"<"length-wrapper"l><"info-wrapper"i>>rtip',
                        initComplete: function() {
                            $('#loading-state').hide();
                            $('#users-table-wrapper').fadeIn();

                            var info = this.api().page.info();
                            $('#total-users').text(info.recordsTotal);

                            // Initialize mobile view
                            renderMobileCards();
                        },
                        drawCallback: function() {
                            var info = this.api().page.info();
                            $('#total-users').text(info.recordsTotal);

                            // Update mobile view
                            if ($(window).width() < 768) {
                                renderMobileCards();
                            }
                        }
                    });
                    $('#btnFilter').on('click', function() {
                        table.ajax.reload();
                    });
                    $('#btnReset').on('click', function() {
                         $('#filterStatus').val('').trigger('change');

                        $('#filterCategory').val('').trigger('change');
                        $('#filterSubCategory').val('').trigger('change');
                        $('#filterPriority').val('').trigger('change');
                        $('#dateFrom').val('').trigger('change');
                        $('#dateTo').val('').trigger('change');
                        table.ajax.reload();
                    });
                    // Custom search functionality
                    $('#table-search').on('keyup', function() {
                        table.search(this.value).draw();
                    });
                    // Function to render mobile cards
                    function renderMobileCards() {
                        if ($(window).width() >= 768) return;

                        var data = table.rows({
                            page: 'current'
                        }).data();
                        var container = $('#mobile-cards-container');
                        container.empty();

                        if (data.length === 0) {
                            container.html('<div class="text-center py-8 text-slate-400">No tickets found</div>');
                            return;
                        }

                        data.each(function(ticket) {
                            var initials = (ticket.title || 'U').substring(0, 2).toUpperCase();
                            var card = `
                            <div class="user-card">
                                <div class="user-card-header">
                                    <div class="user-card-avatar">${initials}</div>
                                    <div class="user-card-title">
                                        <div class="user-card-name">Title : ${ticket.title || 'N/A'}</div>
                                        <div class="user-card-username">Ticket No : ${ticket.ticket_number || '-'}</div>
                                        <div class="user-card-username">Queue Number : ${ticket.queue_number}</div>
                                        <div class="user-card-username">Date : ${ticket.created_at}</div>
                                    </div>
                                </div>
                                <div class="user-card-body">
                                    <div class="user-card-field">
                                        <div class="user-card-label">Categories</div>
                                        <div class="user-card-value">${ticket.category || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Sub Categories</div>
                                        <div class="user-card-value">${ticket.sub_category || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Description</div>
                                        <div class="user-card-value">${ticket.description || 'N/A'}</div>
                                    </div>
                                   <div class="user-card-field">
                                        <div class="user-card-label">Executor</div>
                                        <div class="user-card-value">${ticket.executor_employee_name || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Priority</div>
                                        <div class="user-card-value">${ticket.priority || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Progress At</div>
                                        <div class="user-card-value">${ticket.progressed_at || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Estimation</div>
                                        <div class="user-card-value">${ticket.estimation || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Estimation To</div>
                                        <div class="user-card-value">${ticket.estimation_to || 'N/A'}</div>
                                    </div>
                                     <div class="user-card-field">
                                        <div class="user-card-label">Notes IT</div>
                                        <div class="user-card-value">${ticket.notes_executor || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                        <div class="user-card-label">Finished</div>
                                        <div class="user-card-value">${ticket.finished || 'N/A'}</div>
                                    </div>
                                    <div class="user-card-field">
                                    <div class="user-card-label">Status</div>
                                    <div class="user-card-value">
                                    ${(() => {
                                        const status = ticket.status || 'N/A';
                                        let cls = 'bg-slate-500';
                                        if (status === 'Open') cls = 'bg-blue-500';
                                        else if (status === 'Progress') cls = 'bg-yellow-500';
                                        else if (status === 'Overdue') cls = 'bg-red-500';
                                        else if (status === 'Closed') cls = 'bg-green-600';
                                        return `
                                                                                                            <span class="inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold text-white rounded-full ${cls}">
${status}</span> ${ticket.response_overdue ? '<span class="inline-flex mt-1 px-3 py-1 rounded-full text-xs font-semibold bg-red-500 text-black">Response Overdue</span>' : ''}`;
                                    })()}
                                </div>
                            </div>
                                <div class="user-card-actions">
                                Action${ticket.action}
                                </div>
                            </div>
                        `;
                            container.append(card);
                        });
                        // Update mobile pagination
                        renderMobilePagination();
                    }
                    // Function to render mobile pagination
                    function renderMobilePagination() {
                        var info = table.page.info();
                        var pagination = $('#mobile-pagination');
                        pagination.empty();
                        // Previous button
                        var prevBtn = $('<button class="mobile-page-btn">Prev</button>');
                        if (info.page === 0) prevBtn.prop('disabled', true);
                        prevBtn.on('click', function() {
                            table.page('previous').draw('page');
                        });
                        pagination.append(prevBtn);
                        // Page info
                        var pageInfo = $(`<span class="mobile-page-btn active">${info.page + 1} / ${info.pages}</span>`);
                        pagination.append(pageInfo);
                        // Next button
                        var nextBtn = $('<button class="mobile-page-btn">Next</button>');
                        if (info.page >= info.pages - 1) nextBtn.prop('disabled', true);
                        nextBtn.on('click', function() {
                            table.page('next').draw('page');
                        });
                        pagination.append(nextBtn);
                        // Info text
                        $('#mobile-info').text(`Showing ${info.start + 1} to ${info.end} of ${info.recordsTotal} entries`);
                    }

                    // Handle window resize
                    $(window).on('resize', function() {
                        if ($(window).width() < 768) {
                            renderMobileCards();
                        }
                    });
                });
            </script>
        @endpush
@endrole
@endsection
