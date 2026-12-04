@props(['ticket' => null])

{{-- Panduan sub kategori + keterangan. Taruh setelah field #category dan #sub_category. --}}
@php
    $isLegacy = $ticket && $ticket->category && !in_array($ticket->category, \App\Models\Tickets::categoryNames(), true);
@endphp

<div class="md:col-span-2">
    @if ($isLegacy)
        <p class="mb-2 text-xs text-amber-400">
            Kategori lama tiket ini: {{ $ticket->category }}{{ $ticket->sub_category ? ' / ' . $ticket->sub_category : '' }}.
            Silakan pilih kategori baru yang sesuai.
        </p>
    @endif

    <div id="category_guide" class="hidden border border-slate-700 rounded-xl bg-slate-800/40 p-3">
        <p id="category_guide_desc" class="hidden text-sm text-slate-300 mb-2"></p>
        <p class="text-xs font-semibold text-slate-400 mb-2">
            Pilih sub kategori yang paling sesuai (klik untuk memilih):
        </p>
        <ul id="category_guide_list" class="space-y-1"></ul>
    </div>
</div>

@once
    <script>
        window.addEventListener('load', function() {
            const CATEGORIES = @json(\App\Models\Tickets::categoryTree());
            const cat = document.getElementById('category');
            const sub = document.getElementById('sub_category');
            const guide = document.getElementById('category_guide');
            const list = document.getElementById('category_guide_list');
            const catDesc = document.getElementById('category_guide_desc');
            if (!cat || !sub || !guide || !list) return;

            const $ = window.jQuery;
            const isSelect2 = (el) => $ && $(el).hasClass('select2-hidden-accessible');

            function renderGuide() {
                const subs = (CATEGORIES[cat.value] || {}).subs || {};
                const description = (CATEGORIES[cat.value] || {}).description || '';
                catDesc.textContent = description;
                catDesc.classList.toggle('hidden', !description);
                list.innerHTML = '';

                Object.entries(subs).forEach(([name, desc]) => {
                    const active = sub.value === name;
                    const li = document.createElement('li');
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'w-full text-left px-3 py-2 rounded-lg transition ' +
                        (active ? 'bg-blue-600/20 border border-blue-500' : 'border border-transparent hover:bg-slate-700/50');

                    const title = document.createElement('p');
                    title.className = 'text-sm font-medium ' + (active ? 'text-blue-300' : 'text-slate-200');
                    title.textContent = name;

                    const note = document.createElement('p');
                    note.className = 'text-xs text-slate-400';
                    note.textContent = desc || '';

                    btn.append(title, note);
                    btn.addEventListener('click', () => selectSub(name));
                    li.appendChild(btn);
                    list.appendChild(li);
                });

                guide.classList.toggle('hidden', !Object.keys(subs).length);
            }

            function selectSub(name) {
                if ($) {
                    $(sub).val(name).trigger('change');
                } else {
                    sub.value = name;
                    sub.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }

            // Isi ulang opsi sub kategori sesuai kategori yang dipilih
            function rebuildSubOptions() {
                const current = sub.value;
                const subs = (CATEGORIES[cat.value] || {}).subs || {};

                sub.innerHTML = '';
                sub.add(new Option(cat.value ? 'Choose Sub Categories...' : 'Choose Categories first...', ''));
                Object.entries(subs).forEach(([name, desc]) => {
                    const option = new Option(name, name, false, name === current);
                    option.title = desc || '';
                    sub.add(option);
                });

                if (isSelect2(sub)) $(sub).trigger('change.select2');
                renderGuide();
            }

            if ($) {
                $(cat).on('change', rebuildSubOptions);
                $(sub).on('change', renderGuide);
            } else {
                cat.addEventListener('change', rebuildSubOptions);
                sub.addEventListener('change', renderGuide);
            }

            renderGuide();
        });
    </script>
@endonce
