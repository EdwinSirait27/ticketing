@extends('layouts.app')
@section('title', 'Master Category')
@section('header', 'Master Category')
@section('subtitle', 'Kelola kategori, sub kategori, dan keterangan tiket')
@section('content')
    @php
        $input = 'w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded-lg text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500';
        $btnPrimary = 'px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition';
        $btnGhost = 'px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-700 text-slate-300 hover:bg-slate-800 transition';
        $btnDanger = 'px-3 py-1.5 text-xs font-medium rounded-lg border border-red-500/40 text-red-400 hover:bg-red-500/10 transition';
    @endphp

    <div class="px-4 space-y-6">
        <div class="bg-slate-900 rounded-2xl border border-slate-800 p-5">
            <p class="text-sm text-slate-400">
                Kategori dan sub kategori <span class="text-white font-medium">aktif</span> tampil di form pembuatan tiket,
                lengkap dengan keterangannya sebagai panduan untuk user. Kategori yang sudah dipakai tiket tidak bisa dihapus,
                tetapi bisa <span class="text-white font-medium">dinonaktifkan</span>. Mengganti nama juga ikut memperbarui tiket yang memakainya.
            </p>

            @if ($errors->any())
                <ul class="mt-4 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-sm text-red-400 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Tambah kategori --}}
        <form method="POST" action="{{ route('ticketcategories.store') }}"
            class="bg-slate-900 rounded-2xl border border-slate-800 p-5 space-y-3">
            @csrf
            <h3 class="font-semibold text-white">Tambah Kategori</h3>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <input name="name" required maxlength="100" placeholder="Nama kategori" class="{{ $input }} md:col-span-4">
                <input name="description" maxlength="255" placeholder="Keterangan kategori (opsional)" class="{{ $input }} md:col-span-6">
                <input name="sort_order" type="number" min="0" placeholder="Urutan" class="{{ $input }} md:col-span-1">
                <button type="submit" class="{{ $btnPrimary }} md:col-span-1">Tambah</button>
            </div>
        </form>

        @forelse ($categories as $category)
            <div class="bg-slate-900 rounded-2xl border border-slate-800 overflow-hidden {{ $category->is_active ? '' : 'opacity-70' }}">
                {{-- Header kategori --}}
                <div class="px-5 py-4 border-b border-slate-800 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs text-slate-500">#{{ $category->sort_order }}</span>
                            <h3 class="font-semibold text-white">{{ $category->name }}</h3>
                            <span class="px-2 py-0.5 text-xs rounded-md {{ $category->is_active ? 'bg-green-500/15 text-green-400' : 'bg-slate-700 text-slate-400' }}">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <span class="px-2 py-0.5 text-xs rounded-md bg-blue-500/15 text-blue-400">
                                {{ $categoryCounts[$category->name] ?? 0 }} tiket
                            </span>
                        </div>
                        @if ($category->description)
                            <p class="text-sm text-slate-400 mt-1">{{ $category->description }}</p>
                        @endif
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <button type="button" class="{{ $btnGhost }}" data-toggle="edit-category-{{ $category->id }}">Edit</button>
                        <form method="POST" action="{{ route('ticketcategories.destroy', $category) }}"
                            onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }} beserta sub kategorinya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="{{ $btnDanger }}">Hapus</button>
                        </form>
                    </div>
                </div>

                {{-- Form edit kategori --}}
                <form id="edit-category-{{ $category->id }}" method="POST" action="{{ route('ticketcategories.update', $category) }}"
                    class="hidden px-5 py-4 border-b border-slate-800 bg-slate-800/30">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                        <input name="name" required maxlength="100" value="{{ $category->name }}" class="{{ $input }} md:col-span-4">
                        <input name="description" maxlength="255" value="{{ $category->description }}" placeholder="Keterangan kategori" class="{{ $input }} md:col-span-5">
                        <input name="sort_order" type="number" min="0" value="{{ $category->sort_order }}" class="{{ $input }} md:col-span-1">
                        <label class="flex items-center gap-2 text-sm text-slate-300 md:col-span-1">
                            <input type="checkbox" name="is_active" value="1" @checked($category->is_active) class="rounded"> Aktif
                        </label>
                        <button type="submit" class="{{ $btnPrimary }} md:col-span-1">Simpan</button>
                    </div>
                </form>

                {{-- Sub kategori --}}
                <ul class="divide-y divide-slate-800">
                    @forelse ($category->subCategories as $sub)
                        <li class="px-5 py-3 {{ $sub->is_active ? '' : 'opacity-60' }}">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs text-slate-500">#{{ $sub->sort_order }}</span>
                                        <span class="text-sm font-medium text-slate-200">{{ $sub->name }}</span>
                                        @unless ($sub->is_active)
                                            <span class="px-2 py-0.5 text-xs rounded-md bg-slate-700 text-slate-400">Nonaktif</span>
                                        @endunless
                                        <span class="text-xs text-slate-500">· {{ $subCounts[$category->name . '||' . $sub->name] ?? 0 }} tiket</span>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $sub->description ?: 'Belum ada keterangan' }}</p>
                                </div>
                                <div class="flex gap-2 flex-shrink-0">
                                    <button type="button" class="{{ $btnGhost }}" data-toggle="edit-sub-{{ $sub->id }}">Edit</button>
                                    <form method="POST" action="{{ route('ticketcategories.sub.destroy', $sub) }}"
                                        onsubmit="return confirm('Hapus sub kategori {{ addslashes($sub->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="{{ $btnDanger }}">Hapus</button>
                                    </form>
                                </div>
                            </div>

                            <form id="edit-sub-{{ $sub->id }}" method="POST" action="{{ route('ticketcategories.sub.update', $sub) }}"
                                class="hidden mt-3">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                                    <input name="name" required maxlength="100" value="{{ $sub->name }}" class="{{ $input }} md:col-span-4">
                                    <input name="description" maxlength="255" value="{{ $sub->description }}" placeholder="Keterangan / contoh kasus" class="{{ $input }} md:col-span-5">
                                    <input name="sort_order" type="number" min="0" value="{{ $sub->sort_order }}" class="{{ $input }} md:col-span-1">
                                    <label class="flex items-center gap-2 text-sm text-slate-300 md:col-span-1">
                                        <input type="checkbox" name="is_active" value="1" @checked($sub->is_active) class="rounded"> Aktif
                                    </label>
                                    <button type="submit" class="{{ $btnPrimary }} md:col-span-1">Simpan</button>
                                </div>
                            </form>
                        </li>
                    @empty
                        <li class="px-5 py-3 text-sm text-slate-500">Belum ada sub kategori. Kategori tanpa sub kategori aktif tidak bisa dipilih di form tiket.</li>
                    @endforelse
                </ul>

                {{-- Tambah sub kategori --}}
                <form method="POST" action="{{ route('ticketcategories.sub.store', $category) }}"
                    class="px-5 py-4 border-t border-slate-800 bg-slate-800/20">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                        <input name="name" required maxlength="100" placeholder="Sub kategori baru" class="{{ $input }} md:col-span-4">
                        <input name="description" maxlength="255" placeholder="Keterangan / contoh kasus" class="{{ $input }} md:col-span-6">
                        <input name="sort_order" type="number" min="0" placeholder="Urutan" class="{{ $input }} md:col-span-1">
                        <button type="submit" class="{{ $btnPrimary }} md:col-span-1">Tambah</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-slate-900 rounded-2xl border border-slate-800 p-8 text-center text-slate-500">
                Belum ada kategori.
            </div>
        @endforelse
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        document.querySelectorAll('[data-toggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById(btn.dataset.toggle)?.classList.toggle('hidden');
            });
        });

        toastr.options = { closeButton: true, progressBar: true, positionClass: 'toast-top-right', timeOut: 3000 };
        @if (session('success'))
            toastr.success(@json(session('success')));
        @endif
        @if (session('error'))
            toastr.error(@json(session('error')));
        @endif
    </script>
@endsection
