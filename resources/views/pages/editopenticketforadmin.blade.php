@extends('layouts.app')
@section('company', 'IT Departments')
@section('header', 'Edit Ticket')
@section('subtitle', 'Answer problem or request from users')
@section('content')
    <style>
        .select2-container--default .select2-selection--single {
            background-color: var(--color-paper-3);
            border: 1px solid var(--color-rule);
            border-radius: 0.75rem;
            height: 52px;
            display: flex;
            align-items: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: var(--color-ink-2);
            padding-left: 1rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100%;
            right: 0.75rem;
        }

        .select2-dropdown {
            background-color: var(--color-paper-3);
            border: 1px solid var(--color-rule);
        }

        .select2-results__option {
            background-color: var(--color-paper-3) !important;
            color: var(--color-ink-2) !important;
        }

        .select2-results__option--highlighted {
            background-color: var(--color-accent-fill) !important;
            color: var(--color-ink) !important;
        }

        .select2-results__option[aria-selected="true"] {
            background-color: var(--color-rule) !important;
            color: var(--color-ink-2) !important;
        }

        .select2-results__option[aria-selected="true"]:hover {
            background-color: var(--color-accent-fill) !important;
            color: var(--color-ink) !important;
        }

        #executorSourceModal,
        #previewModalForExecutor {
            z-index: 9999;
        }
        #previewModal {
            z-index: 9999;
        }

        /* Flatpickr dark theme override */
        .flatpickr-calendar {
            background: var(--color-paper-3) !important;
            border: 1px solid var(--color-rule) !important;
            border-radius: 0.75rem !important;
            box-shadow: 0 10px 40px color-mix(in oklab, var(--color-black) 40%, transparent) !important;
            z-index: 99999 !important;
        }

        .flatpickr-time input,
        .flatpickr-time .flatpickr-time-separator,
        .flatpickr-time .flatpickr-am-pm {
            color: var(--color-ink-2) !important;
            background: var(--color-paper-3) !important;
        }

        .flatpickr-time input:hover,
        .flatpickr-time input:focus {
            background: var(--color-rule) !important;
        }

        .numInputWrapper:hover {
            background: var(--color-rule) !important;
        }

        .flatpickr-input {
            background-color: var(--color-paper-3) !important;
            border: 1px solid var(--color-rule) !important;
            border-radius: 0.75rem !important;
            color: var(--color-ink-2) !important;
            padding: 0.75rem 1rem !important;
            width: 100% !important;
            font-size: 0.875rem !important;
            cursor: pointer !important;
        }

        .flatpickr-input:focus {
            outline: none !important;
            border-color: var(--color-accent-fill) !important;
            box-shadow: 0 0 0 2px color-mix(in oklab, var(--color-accent) 30%, transparent) !important;
        }
    </style>

    <div class="px-4 space-y-6 pb-8">
        <div class=" bg-blue-500/10 border border-blue-500/30 rounded-2xl p-4">
            <div class="flex items-start space-x-3">
                <div class="w-6 h-10 flex items-center justify-center text-slate-400 flex-shrink-0">
                    <svg aria-hidden="true" class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-semibold text-blue-400 mb-1">Tickets from
                        {{ optional($ticket->user->employee)->employee_name }}</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Date : {{ $createdat }}</p>
                    <p class="text-xs text-slate-400 leading-relaxed">Ticket No : {{ $ticket->ticket_number ?? '-' }}</p>
                    <p class="text-xs text-slate-400 leading-relaxed">Queue Number : {{ optional($ticket)->queue_number }}
                    </p>
                    <x-response-overdue-badge :ticket="$ticket" />
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('updateopenticketforadmin', request()->route('hash')) }}" class="space-y-6"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="updated_at" value="{{ $ticket->updated_at->toISOString() }}">

            @if ($errors->has('conflict'))
                <div class="mb-4 p-4 rounded bg-yellow-50 text-yellow-800 border border-yellow-300">
                    <strong>Caution!</strong><br>
                    {{ $errors->first('conflict') }}
                </div>
            @endif

            <div>
                <label for="store_id" class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                    <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                    </svg>
                    <span>Location</span>
                    <span class="text-red-400">*</span>
                </label>

                <input type="text" id="store_id" name="store_id" required
                    placeholder="Example: Laptop cannot connect to WiFi"
                    class="w-full px-4 py-3.5 bg-slate-800 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200"
                    value="{{ old('store_id', $ticket->store?->name ?? 'Empty') }}" disabled>
            </div>
            <div>
                <label for="title" class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                    <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                    </svg>
                    <span>Ticket Title</span>
                    <span class="text-red-400">*</span>
                </label>
                <input type="text" id="title" name="title" required
                    placeholder="Example: Laptop cannot connect to WiFi"
                    class="w-full px-4 py-3.5 bg-slate-800 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200"
                    value="{{ old('title', $ticket->title) }}" disabled>
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                    <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>Categories</span>
                    <span class="text-red-400">*</span>
                </label>
                <div class="relative">
                    <select id="category" name="category" required
                        class="select2 w-full bg-slate-800 border border-slate-700 rounded-xl text-white">
                        <option value="">Choose Categories...</option>
                        @foreach (\App\Models\Tickets::categoryNames() as $categoryName)
                            <option value="{{ $categoryName }}" @selected(old('category', $ticket->category) === $categoryName)>{{ $categoryName }}</option>
                        @endforeach
                    </select>
                </div>
                @error('category')
                    <p class="mt-2 text-sm text-red-400 flex items-center space-x-1">
                        <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>
            <div>
                <label for="sub_category"
                    class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                    <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>Sub Categories</span>
                    <span class="text-red-400">*</span>
                </label>
                <div class="relative">
                    <select id="sub_category" name="sub_category" required
                        class="select2 w-full bg-slate-800 border border-slate-700 rounded-xl text-white">
                        <option value="">{{ old('category', $ticket->category) ? 'Choose Sub Categories...' : 'Choose Categories first...' }}</option>
                        @foreach (\App\Models\Tickets::CATEGORIES[old('category', $ticket->category)] ?? [] as $subName => $subDescription)
                            <option value="{{ $subName }}" title="{{ $subDescription }}" @selected(old('sub_category', $ticket->sub_category) === $subName)>{{ $subName }}</option>
                        @endforeach
                    </select>
                </div>
                @error('sub_category')
                    <p class="mt-2 text-sm text-red-400 flex items-center space-x-1">
                        <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>
            <x-ticket-category-guide :ticket="$ticket" />


            <div>
                <label for="description"
                    class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                    <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                    <span>Problem Description</span>
                    <span class="text-red-400">*</span>
                </label>
                <textarea id="description" name="description" rows="5" disabled
                    placeholder="Describe your problem in detail..."
                    class="w-full px-4 py-3.5 bg-slate-800 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 resize-none">{{ old('description', $ticket->description) }}</textarea>
                <div class="flex items-center justify-between mt-2">
                    <p class="text-xs text-slate-500">minimum 5 character</p>
                    <p class="text-xs text-slate-500"><span id="descCharCount">0</span> / 500</p>
                </div>
            </div>

            <div class="-mt-4">
                <label for="notes_executor"
                    class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                    <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                    <span>Notes Executor</span>
                    <span class="text-red-400">*</span>
                </label>
                <textarea id="notes_executor" name="notes_executor" rows="5" required
                    placeholder="Describe user's problem in detail..."
                    class="w-full px-4 py-3.5 bg-slate-800 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 resize-none">{{ old('notes_executor', $ticket->notes_executor) }}</textarea>
                <div class="flex items-center justify-between mt-2">
                    <p class="text-xs text-slate-500">minimum 5 character</p>
                    <p class="text-xs text-slate-500"><span id="notesCharCount">0</span> / 500</p>
                </div>
                @error('notes_executor')
                    <p class="mt-2 text-sm text-red-400 flex items-center space-x-1">
                        <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            @if ($ticket->status !== 'Open')
                <div class="mt-4">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6">

                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                                <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Estimation</span>
                                <span class="text-red-400">*</span>
                            </label>
                            <input type="text" readonly
                                value="{{ $ticket->estimation ? $ticket->estimation->timezone('Asia/Makassar')->format('Y-m-d H:i') : '-' }}"
                                class="w-full px-4 py-3.5 bg-slate-800 border border-slate-700 rounded-xl text-white cursor-not-allowed opacity-70 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                                <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Estimation To</span>
                                <span class="text-red-400">*</span>
                                @if ($ticket->estimation_to && now()->gt($ticket->estimation_to))
                                    <span class="text-xs text-red-400 font-normal">(Overdue)</span>
                                @endif
                            </label>
                            <input type="text" readonly
                                value="{{ $ticket->estimation_to ? $ticket->estimation_to->timezone('Asia/Makassar')->format('Y-m-d H:i') : '-' }}"
                                class="w-full px-4 py-3.5 bg-slate-800 border border-slate-700 rounded-xl cursor-not-allowed opacity-70 focus:outline-none
                                    {{ $ticket->estimation_to && now()->gt($ticket->estimation_to) ? 'text-red-400' : 'text-white' }}">
                            @if ($ticket->sla_due_at && $ticket->estimation_to?->ne($ticket->sla_due_at))
                                <p class="mt-2 text-xs text-slate-500">
                                    Extended. Original SLA deadline:
                                    {{ $ticket->sla_due_at->timezone('Asia/Makassar')->format('Y-m-d H:i') }}
                                </p>
                            @endif
                        </div>

                    </div>
                </div>
            @endif

            @if ($ticket->status === 'Overdue')
                <div>
                    <label for="statusSelect"
                        class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                        <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Status</span>
                        <span class="text-red-400">*</span>
                    </label>
                    <select id="statusSelect" name="status"
                        class="select2-status w-full bg-slate-800 border border-slate-700 rounded-xl text-white">
                        <option value="" disabled @selected(!old('status'))>Overdue — Choose action...</option>
                        <option value="Progress" @selected(old('status') === 'Progress')>Back to Progress</option>
                        <option value="Closed" @selected(old('status') === 'Closed')>Close this Ticket</option>
                    </select>
                    @error('status')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            @elseif (in_array($ticket->status, ['Progress']))
                <input type="hidden" name="status" id="ticketStatusInput" value="Closed">
            @endif

            @if (in_array($ticket->status, ['Open', 'Overdue']))
                <div class="mt-4" id="duration_block">
                    <label for="duration_type"
                        class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                        <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $ticket->status === 'Overdue' ? 'New Duration' : 'Duration' }}</span>
                        <span class="text-red-400">*</span>
                    </label>


                    <div class="space-y-3">
                        <div>
                            <select id="duration_type" name="duration_type"
                                class="select2-duration w-full bg-slate-800 border border-slate-700 rounded-xl text-white"
                                required>
                                <option value="">Choose Type</option>
                                <option value="hour" {{ old('duration_type') == 'hour' ? 'selected' : '' }}>Hour
                                </option>
                                <option value="day" {{ old('duration_type') == 'day' ? 'selected' : '' }}>Day</option>
                                <option value="week" {{ old('duration_type') == 'week' ? 'selected' : '' }}>Week
                                </option>
                            </select>
                            @error('duration_type')
                                <p class="mt-2 text-sm text-red-400 flex items-center space-x-1">
                                    <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <div>
                            <select id="duration_value_select" required>
                                <option value="">Choose duration...</option>
                            </select>
                            <p id="duration-deadline" class="mt-2 text-xs text-slate-500"></p>

                            <input type="hidden" id="duration_value" name="duration_value"
                                value="{{ old('duration_value') }}">

                            @error('duration_value')
                                <p class="mt-2 text-sm text-red-400 flex items-center space-x-1">
                                    <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>
                    </div>

                </div>
            @endif

            <div class="mt-4">
                <label class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                    <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                    </svg>
                    <span>User Attachments</span>
                </label>
                <div class="border border-slate-700 rounded-xl p-4 bg-slate-800/40 min-h-[80px]">
                   
                    @if ($ticket->attachments->count())
                        <div class="border border-slate-700 rounded-xl p-4 bg-slate-800/40 mb-3"
                            id="existing-attachments">
                            <ul class="space-y-2" id="attachment-list">
                                @foreach ($ticket->attachments as $file)
                                    <li class="flex items-center justify-between gap-2"
                                        id="attachment-item-{{ $file->id }}">
                                        <div class="flex items-center gap-2 flex-1 min-w-0">
                                            <svg aria-hidden="true" class="w-4 h-4 text-slate-400 flex-shrink-0" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M8 2a4 4 0 00-4 4v8a6 6 0 0012 0V6a2 2 0 10-4 0v7a1 1 0 102 0V6a4 4 0 00-8 0v8a4 4 0 008 0V6" />
                                            </svg>
                                            @if ($file->status === 'uploaded')
                                                <button type="button" onclick="openSignedUrl('{{ $file->id }}')"
                                                    class="text-sm text-blue-400 hover:underline text-left truncate">
                                                    {{-- {{ $file->original_name ?? $file->file_name }} --}}
                                                    {{ $file->file_name }}

                                                </button>
                                            @else
                                                <span class="text-sm text-slate-400 truncate">
                                                    {{-- {{ $file->original_name ?? $file->file_name }} --}}
                                                    {{ $file->file_name }}

                                                    <x-attachment-status :status="$file->status" />
                                                </span>
                                            @endif
                                        </div>

                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div id="existing-attachments" class="hidden"></div>
                    @endif
                </div>
            </div>

            @if ($ticket->status !== 'Open')
                <div class="mt-4">
                    <label class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                        <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                        </svg>
                        <span>Executor Attachments</span>
                    </label>

                  
                    @if ($ticket->executorAttachments->count())
                        <div class="border border-slate-700 rounded-xl p-4 bg-slate-800/40 mb-3"
                            id="existing-attachments-for-executor">
                            <ul class="space-y-2" id="executor-attachment-list">
                                @foreach ($ticket->executorAttachments as $file)
                                    <li class="flex items-center justify-between gap-2"
                                        id="attachment-item-{{ $file->id }}">
                                        <div class="flex items-center gap-2 flex-1 min-w-0">
                                            <svg aria-hidden="true" class="w-4 h-4 text-slate-400 flex-shrink-0" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M8 2a4 4 0 00-4 4v8a6 6 0 0012 0V6a2 2 0 10-4 0v7a1 1 0 102 0V6a4 4 0 00-8 0v8a4 4 0 008 0V6" />
                                            </svg>
                                            @if ($file->status === 'uploaded')
                                                <button type="button"
                                                    onclick="openSignedUrlForExecutor('{{ $file->id }}')"
                                                    class="text-sm text-blue-400 hover:underline text-left truncate">
                                                    {{-- {{ $file->original_name ?? $file->file_name }} --}}
                                                    {{ $file->file_name }}

                                                </button>
                                            @else
                                                <span class="text-sm text-slate-400 truncate">
                                                    {{-- {{ $file->original_name ?? $file->file_name }} --}}
                                                    {{ $file->file_name }}

                                                    <x-attachment-status :status="$file->status" />
                                                </span>
                                            @endif
                                        </div>
                                        {{-- Tombol delete --}}
                                        <button type="button"
                                            onclick="deleteAttachmentForExecutor('{{ $file->id }}')"
                                            class="flex-shrink-0 p-1.5 text-slate-500 hover:text-red-400 hover:bg-red-400/10 rounded-lg transition"
                                            title="Delete attachment">
                                            <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div id="existing-attachments-for-executor" class="hidden"></div>
                    @endif

                    @if (in_array($ticket->status, ['Progress', 'Overdue']))
                        <div id="admin-executor-attachment-container">
                            <p id="admin-executor-empty-text" class="text-sm text-slate-500">No files selected</p>
                        </div>
                        <div class="mt-3 flex flex-col sm:flex-row gap-3">
                            <button type="button" id="admin-executor-add-btn"
                                class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                                + Add Attachment
                            </button>
                            <button type="button" id="admin-executor-erase-btn"
                                class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                                - Erase Attachment
                            </button>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Max 10 files, 5MB each.</p>
                    @endif
                </div>
            @endif

            @if ($ticket->status === 'Open')
                <div class="mt-4">
                    <label class="block text-sm font-semibold text-slate-300 mb-2 flex items-center space-x-2">
                        <svg aria-hidden="true" class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                        </svg>
                        <span>Executor Attachments</span>
                        <span class="text-xs font-normal text-slate-500">(optional)</span>
                    </label>

                    {{-- Input yang benar-benar dikirim; isinya diatur JS (file gambar sudah dikompres) --}}
                    <input type="file" name="executor_files[]" id="take-files-input" multiple class="hidden">
                    <input type="file" id="take-files-picker" multiple
                        accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.xls,.xlsx,.zip,.txt" class="hidden">
                    <input type="file" id="take-files-camera" accept="image/*" capture="environment" class="hidden">

                    <div class="border border-slate-700 rounded-xl p-4 bg-slate-800/40">
                        <p id="take-files-empty" class="text-sm text-slate-500">No files selected</p>
                        <ul id="take-files-list" class="space-y-2"></ul>
                    </div>
                    <div class="mt-3 flex flex-col sm:flex-row gap-3">
                        <button type="button" id="take-files-camera-btn"
                            class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                            Open Camera
                        </button>
                        <button type="button" id="take-files-picker-btn"
                            class="px-4 py-2.5 bg-slate-700 hover:bg-slate-600 text-white rounded-lg transition">
                            + Choose Files
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Max {{ \App\Services\ExecutorAttachmentService::MAX_FILES }} files, 5MB each. Images are compressed automatically.</p>
                    @error('executor_files')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                    @foreach ($errors->get('executor_files.*') as $messages)
                        <p class="mt-2 text-sm text-red-400">{{ $messages[0] }}</p>
                    @endforeach
                </div>
            @endif

            <div class="flex space-x-3 pt-4">
                <a href="{{ route('dashboard') }}"
                    class="flex-1 py-3.5 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 font-semibold rounded-xl transition-colors duration-200 flex items-center justify-center space-x-2">
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Back to Dashboard</span>
                </a>

                @if ($ticket->status === 'Open')
                    <input type="hidden" name="status" value="Progress">
                    <button type="submit" name="action" value="take"
                        class="flex-1 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg transition-colors duration-300 transform flex items-center justify-center space-x-2">
                        <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Take this Ticket</span>
                    </button>
                @endif

                @if (in_array($ticket->status, ['Progress', 'Overdue']))
                    <button type="button" id="btn-close-ticket"
                        class="flex-1 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg transition-colors duration-300 transform flex items-center justify-center space-x-2">
                        <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span
                            id="btn-close-label">{{ $ticket->status === 'Overdue' ? 'Choose Status First...' : 'Close this Ticket' }}</span>
                    </button>
                @endif
            </div>
        </form>

        <form id="admin-executor-attachments-form" action="{{ route('executor.attachments.store', $ticket->id) }}"
            method="POST" enctype="multipart/form-data" class="hidden">
            @csrf
        </form>
    </div>

    <div id="executorSourceModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center"
        style="z-index:9999;">
        <div class="bg-slate-900 rounded-xl p-6 w-80 text-center border border-slate-800 shadow-2xl">
            <h3 class="text-lg font-semibold mb-4 text-white">Pilih Sumber</h3>
            <button type="button" id="executorOpenCamera"
                class="w-full mb-3 px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white transition">Open
                Camera</button>
            <button type="button" id="executorOpenFiles"
                class="w-full mb-3 px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white transition">Upload
                Files</button>
            <button type="button" id="executorCloseSource"
                class="w-full px-4 py-2 text-slate-400 hover:text-white transition">Abort</button>
        </div>
    </div>

    <div id="previewModalForExecutor" class="fixed inset-0 bg-black/80 hidden items-center justify-center p-4"
        style="z-index:9999;">
        <div class="bg-slate-900 rounded-2xl w-full max-w-3xl border border-slate-700 flex flex-col shadow-2xl"
            style="max-height:90vh;">
            <div class="flex items-center justify-between p-4 border-b border-slate-700 flex-shrink-0">
                <h3 id="previewModalForExecutorTitle" class="text-sm font-semibold text-slate-200 truncate pr-4"></h3>
                <button type="button" onclick="closePreviewModalForExecutor()"
                    class="text-slate-400 hover:text-white flex-shrink-0 transition">
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="flex-1 overflow-hidden">
                <iframe id="previewModalForExecutorIframe" src="" class="w-full" style="height:75vh;" frameborder="0"
                    allowfullscreen></iframe>
            </div>
        </div>
    </div>
    <div id="previewModal" class="fixed inset-0 bg-black/80 hidden items-center justify-center p-4"
        style="z-index:9999;">
        <div class="bg-slate-900 rounded-2xl w-full max-w-3xl border border-slate-700 flex flex-col shadow-2xl"
            style="max-height:90vh;">
            <div class="flex items-center justify-between p-4 border-b border-slate-700 flex-shrink-0">
                <h3 id="previewModalTitle" class="text-sm font-semibold text-slate-200 truncate pr-4"></h3>
                <button type="button" onclick="closePreviewModal()"
                    class="text-slate-400 hover:text-white flex-shrink-0 transition">
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="flex-1 overflow-hidden">
                <iframe id="previewModalIframe" src="" class="w-full" style="height:75vh;" frameborder="0"
                    allowfullscreen></iframe>
            </div>
        </div>
    </div>

    @push('scripts')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            $(document).ready(function() {
                $('#category').select2({
                    placeholder: 'Choose Category...',
                    width: '100%',
                    dropdownParent: $('#category').parent()
                });
                $('#sub_category').select2({
                    placeholder: 'Choose Sub Category...',
                    width: '100%',
                    dropdownParent: $('#sub_category').parent()
                });

                @if (in_array($ticket->status, ['Open', 'Overdue']))
                    $('#duration_type').select2({
                        placeholder: 'Choose Type...',
                        width: '100%',
                        dropdownParent: $('#duration_type').parent(),
                        minimumResultsForSearch: Infinity
                    });
                @endif

                @if ($ticket->status === 'Overdue')
                    $('#statusSelect').select2({
                        placeholder: 'Overdue — Choose action...',
                        width: '100%',
                        dropdownParent: $('#statusSelect').parent(),
                        minimumResultsForSearch: Infinity
                    });
                @endif
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const desc = document.getElementById('description');
                const descCount = document.getElementById('descCharCount');
                if (desc && descCount) {
                    descCount.textContent = desc.value.length;
                    desc.addEventListener('input', () => descCount.textContent = desc.value.length);
                }

                const notes = document.getElementById('notes_executor');
                const notesCount = document.getElementById('notesCharCount');
                if (notes && notesCount) {
                    notesCount.textContent = notes.value.length;
                    notes.addEventListener('input', () => notesCount.textContent = notes.value.length);
                }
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

        @if (in_array($ticket->status, ['Open', 'Overdue']))
            <script>
                $(function() {
                    const $type = $('#duration_type');
                    const $select = $('#duration_value_select');
                    const $value = $('#duration_value');
                    const deadlineText = document.getElementById('duration-deadline');

                    const ranges = {
                        hour: { min: 1, max: 24, label: 'Hour', hours: 1 },
                        day: { min: 2, max: 6, label: 'Day', hours: 24 },
                        week: { min: 1, max: 4, label: 'Week', hours: 168 },
                    };

                    function syncValue() {
                        $value.val($select.val() || '');
                        const range = ranges[$type.val()];
                        const amount = parseInt($value.val(), 10);
                        deadlineText.textContent = range && amount
                            ? 'Est. deadline: ' + new Date(Date.now() + amount * range.hours * 3600000)
                                .toLocaleString('en-GB', {
                                    timeZone: 'Asia/Makassar',
                                    dateStyle: 'medium',
                                    timeStyle: 'short'
                                })
                            : '';
                    }

                    function buildOptions(selected) {
                        $select.empty().append(new Option('Choose duration...', ''));
                        const range = ranges[$type.val()];
                        for (let i = range?.min; i <= range?.max; i++) {
                            $select.append(new Option(`${i} ${range.label}`, i, false, String(i) === selected));
                        }
                        $select.trigger('change');
                    }

                    $select.select2({
                        placeholder: 'Choose duration...',
                        width: '100%',
                        dropdownParent: $select.parent(),
                        minimumResultsForSearch: Infinity
                    }).on('change', syncValue);

                    $type.on('change', () => buildOptions(''));
                    buildOptions(String(@json(old('duration_value')) ?? ''));
                });
            </script>
        @endif

        <script src="{{ asset('js/image-compressor.js') }}"></script>

        @if ($ticket->status === 'Open')
            <script>
                (function() {
                    const MAX_FILES = {{ \App\Services\ExecutorAttachmentService::MAX_FILES }};
                    const MAX_BYTES = 5048 * 1024;
                    const input = document.getElementById('take-files-input');
                    const picker = document.getElementById('take-files-picker');
                    const camera = document.getElementById('take-files-camera');
                    const list = document.getElementById('take-files-list');
                    const empty = document.getElementById('take-files-empty');
                    const form = input.closest('form');
                    const submitBtn = form.querySelector('button[type="submit"][value="take"]');

                    let files = [];
                    let pending = 0;

                    const escapeHtml = (str) => str.replace(/[&<>"']/g, c => ({
                        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                    })[c]);

                    function sync() {
                        const dt = new DataTransfer();
                        files.forEach(f => dt.items.add(f.file));
                        input.files = dt.files;

                        empty.classList.toggle('hidden', files.length > 0 || pending > 0);
                        list.innerHTML = files.map((f, i) => `
                            <li class="flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-sm text-slate-300 truncate">${escapeHtml(f.file.name)}</p>
                                    <p class="text-xs text-slate-500">${f.note}</p>
                                </div>
                                <button type="button" data-remove="${i}" title="Remove"
                                    class="flex-shrink-0 p-1.5 text-slate-500 hover:text-red-400 hover:bg-red-400/10 rounded-lg transition">
                                    <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </li>`).join('') + (pending ? `<li class="text-xs text-slate-400">Compressing ${pending} file(s)...</li>` : '');

                        if (submitBtn) submitBtn.disabled = pending > 0;
                    }

                    async function addFiles(fileList) {
                        const incoming = Array.from(fileList || []);
                        const room = MAX_FILES - files.length - pending;
                        if (incoming.length > room) {
                            toastr.warning(`Maximum ${MAX_FILES} files allowed.`);
                        }
                        const accepted = incoming.slice(0, Math.max(0, room));
                        pending += accepted.length;
                        sync();

                        await Promise.all(accepted.map(async (original) => {
                            const fmt = ImageCompressor.formatBytes;
                            try {
                                const file = await ImageCompressor.compress(original);
                                if (file.size > MAX_BYTES) {
                                    toastr.error(`${original.name} is larger than 5MB.`);
                                    return;
                                }
                                files.push({
                                    file,
                                    note: file === original ? fmt(file.size) : `${fmt(original.size)} → ${fmt(file.size)}`,
                                });
                            } catch (e) {
                                toastr.error(`Failed to process ${original.name}.`);
                            } finally {
                                pending--;
                                sync();
                            }
                        }));
                    }

                    list.addEventListener('click', (e) => {
                        const btn = e.target.closest('[data-remove]');
                        if (!btn) return;
                        files.splice(Number(btn.dataset.remove), 1);
                        sync();
                    });

                    picker.addEventListener('change', () => { addFiles(picker.files); picker.value = ''; });
                    camera.addEventListener('change', () => { addFiles(camera.files); camera.value = ''; });
                    document.getElementById('take-files-picker-btn').addEventListener('click', () => picker.click());
                    document.getElementById('take-files-camera-btn').addEventListener('click', () => camera.click());

                    form.addEventListener('submit', (e) => {
                        if (pending > 0) {
                            e.preventDefault();
                            toastr.warning('Please wait, images are still being compressed.');
                        }
                    });
                })();
            </script>
        @endif

        @if (in_array($ticket->status, ['Progress', 'Overdue']))
            <script>
                (function() {
                    const MAX_FILES = 10;
                    const addBtn = document.getElementById('admin-executor-add-btn');
                    const eraseBtn = document.getElementById('admin-executor-erase-btn');
                    const container = document.getElementById('admin-executor-attachment-container');
                    const sourceModal = document.getElementById('executorSourceModal');
                    const openCameraBtn = document.getElementById('executorOpenCamera');
                    const openFilesBtn = document.getElementById('executorOpenFiles');
                    const closeSourceBtn = document.getElementById('executorCloseSource');
                    const btnClose = document.getElementById('btn-close-ticket');
                    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? document.querySelector(
                        'input[name="_token"]')?.value;
                    const UPLOAD_URL = "{{ route('attachmentsforexecutor.store', $ticket->id) }}";
                    const existingCount = {{ $ticket->executorAttachments->count() }};

                    let attachmentCount = 0;
                    let uploadedCount = 0;
                    let activeInputId = null;
                    let isUploading = false;

                    const openModal = () => {
                        sourceModal.classList.remove('hidden');
                        sourceModal.classList.add('flex');
                    };
                    const closeModal = () => {
                        sourceModal.classList.add('hidden');
                        sourceModal.classList.remove('flex');
                    };

                    function addAttachment() {
                        if (attachmentCount >= MAX_FILES) {
                            toastr.warning('Maximum 10 files allowed.');
                            return;
                        }
                        attachmentCount++;
                        const id = `exec_att_${attachmentCount}`;
                        document.getElementById('admin-executor-empty-text')?.remove();
                        container?.insertAdjacentHTML('beforeend', `
                        <div class="relative mb-3" id="wrap_${id}">
                            <input type="file" id="${id}" accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.xls,.xlsx,.zip,.txt" class="hidden">
                            <label class="flex items-center justify-center w-full px-4 py-8 bg-slate-800 border-2 border-dashed border-slate-700 rounded-xl cursor-pointer hover:border-blue-500 hover:bg-slate-800/50 transition-colors duration-200 group"
                                onclick="window.showExecutorSourceModal('${id}'); return false;">
                                <div class="text-center pointer-events-none">
                                    <svg aria-hidden="true" class="w-12 h-12 mx-auto mb-3 text-slate-600 group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <p id="fileName_${id}" class="text-sm font-medium text-slate-400 group-hover:text-blue-400">Click to upload file</p>
                                    <p class="text-xs text-slate-600 mt-1">JPG, PNG, GIF, PDF, DOC, XLS, ZIP, TXT (Max. 5MB)</p>
                                    <div id="prev_${id}" class="mt-2 text-xs text-slate-400"></div>
                                </div>
                            </label>
                        </div>`);
                        document.getElementById(id)?.addEventListener('change', () => handleChange(id));
                    }

                    function eraseAttachment() {
                        if (attachmentCount <= 0) return;
                        document.getElementById(`wrap_exec_att_${attachmentCount}`)?.remove();
                        attachmentCount--;
                        if (attachmentCount === 0 && container && !document.getElementById('admin-executor-empty-text'))
                            container.insertAdjacentHTML('beforeend',
                                '<p id="admin-executor-empty-text" class="text-sm text-slate-500">No files selected</p>');
                    }

                    window.showExecutorSourceModal = (id) => {
                        activeInputId = id;
                        openModal();
                    };

                    async function handleChange(id) {
                        const input = document.getElementById(id);
                        const label = document.getElementById(`fileName_${id}`);
                        const prev = document.getElementById(`prev_${id}`);
                        if (!input?.files?.length) return;
                        const original = input.files[0];
                        if (label) label.textContent = original.name;
                        if (prev) prev.textContent = 'Compressing...';
                        const file = await ImageCompressor.compress(original).catch(() => original);
                        if (prev) prev.textContent = 'Uploading...';
                        await upload(file, prev);
                    }

                    async function upload(file, prevEl) {
                        if (isUploading) {
                            toastr.warning('Please wait, upload in progress.');
                            return;
                        }
                        isUploading = true;
                        const fd = new FormData();
                        fd.append('files[]', file);
                        try {
                            const res = await fetch(UPLOAD_URL, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': CSRF,
                                    'Accept': 'application/json'
                                },
                                body: fd,
                                credentials: 'same-origin'
                            });
                            const data = await res.json();
                            if (!res.ok) throw new Error(data?.message || 'Upload failed.');
                            if (prevEl) prevEl.textContent = 'Uploaded';
                            uploadedCount++;
                            toastr.success(data?.message || 'Upload successful!');
                        } catch (err) {
                            if (prevEl) prevEl.textContent = 'Upload failed';
                            toastr.error(err.message || 'Upload failed.');
                        } finally {
                            isUploading = false;
                        }
                    }

                    function submitWithAttachmentCheck() {
                        // reportValidity agar field wajib tetap dicek sebelum submit via JS
                        const form = btnClose.closest('form');
                        if (form.reportValidity()) {
                            btnClose.disabled = true;
                            form.submit();
                        }
                    }

                    @if ($ticket->status === 'Overdue')
                        const statusSelect = document.getElementById('statusSelect');
                        const btnLabel = document.getElementById('btn-close-label');

                        // Durasi baru hanya diperlukan saat tiket dikembalikan ke Progress
                        function syncStatus() {
                            const extending = statusSelect.value === 'Progress';
                            const block = document.getElementById('duration_block');
                            block.style.display = extending ? '' : 'none';
                            block.querySelectorAll('select, input').forEach(el => el.disabled = !extending);

                            if (extending) {
                                btnLabel.textContent = 'Back to Progress';
                            } else if (statusSelect.value === 'Closed') {
                                btnLabel.textContent = 'Close this Ticket';
                            }
                        }
                        $('#statusSelect').on('change', syncStatus);
                        syncStatus();

                        btnClose?.addEventListener('click', function() {
                            if (!statusSelect?.value) {
                                toastr.error('Please choose a status first.');
                                statusSelect?.scrollIntoView({
                                    behavior: 'smooth'
                                });
                                return;
                            }
                            submitWithAttachmentCheck();
                        });
                    @else
                        btnClose?.addEventListener('click', submitWithAttachmentCheck);
                    @endif

                    addBtn?.addEventListener('click', addAttachment);
                    eraseBtn?.addEventListener('click', eraseAttachment);
                    openCameraBtn?.addEventListener('click', () => {
                        const i = document.getElementById(activeInputId);
                        i?.setAttribute('capture', 'environment');
                        i?.click();
                        closeModal();
                    });
                    openFilesBtn?.addEventListener('click', () => {
                        const i = document.getElementById(activeInputId);
                        i?.removeAttribute('capture');
                        i?.click();
                        closeModal();
                    });
                    closeSourceBtn?.addEventListener('click', closeModal);
                    sourceModal?.addEventListener('click', (e) => {
                        if (e.target === sourceModal) closeModal();
                    });
                })();
            </script>
        @endif

        <script>
            function openPreviewModal(url, name) {
                document.getElementById('previewModalTitle').textContent = name;
                document.getElementById('previewModalIframe').src = url;
                const m = document.getElementById('previewModal');
                m.classList.remove('hidden');
                m.classList.add('flex');
            }

            function closePreviewModal() {
                const m = document.getElementById('previewModal');
                m.classList.add('hidden');
                m.classList.remove('flex');
                document.getElementById('previewModalIframe').src = '';
            }
            document.getElementById('previewModal')?.addEventListener('click', function(e) {
                if (e.target === this) closePreviewModal();
            });
        </script>

        {{-- // via s3 --}}
        <script>
            // Signed URL preview
            async function openSignedUrl(attachmentId) {
                try {
                    const res = await fetch(`/attachments/${attachmentId}/signed-url`, {
                        headers: {
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin',
                    });
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Failed to get URL');
                    window.open(data.url, '_blank');
                } catch (e) {
                    toastr.error(e.message || 'Failed to open file.');
                }
            }
        </script>




<script>
    function openSignedUrlForExecutor(fileId) {
        const url = `/attachmentsforexecutor/${fileId}/signed-url-for-executor`;
        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            if (!data.url) throw new Error('No URL returned');
            document.getElementById('previewModalForExecutorTitle').textContent = data.file_name ?? 'Preview';
            document.getElementById('previewModalForExecutorIframe').src = data.url;
            const modal = document.getElementById('previewModalForExecutor');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        })
        .catch(err => toastr.error(err.message || 'Failed to open preview.'));
    }

    function closePreviewModalForExecutor() {
        const modal = document.getElementById('previewModalForExecutor');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.getElementById('previewModalForExecutorIframe').src = '';
    }

  
    function deleteAttachmentForExecutor(fileId) {
    Swal.fire({
        title: 'Delete Attachment?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: 'var(--color-error-fill)',
        cancelButtonColor: 'var(--color-rule-2)',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (!result.isConfirmed) return;

        const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
        fetch(`/attachmentsforexecutor/${fileId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success) throw new Error(data.message || 'Delete failed.');
            document.getElementById(`attachment-item-${fileId}`)?.remove();
            toastr.success(data.message || 'Attachment deleted.');

            const list = document.getElementById('executor-attachment-list');
            if (list && list.children.length === 0) {
                document.getElementById('existing-attachments-for-executor')?.classList.add('hidden');
            }
        })
        .catch(err => toastr.error(err.message || 'Delete failed.'));
    });
}

    document.getElementById('previewModalForExecutor')?.addEventListener('click', function(e) {
        if (e.target === this) closePreviewModalForExecutor();
    });
</script>
    @endpush



@endsection
