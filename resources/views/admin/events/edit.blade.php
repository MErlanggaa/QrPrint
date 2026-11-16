@extends('layouts.admin')

@section('title', 'Edit Kegiatan: ' . $event->title)
@section('page_title', 'Edit Kegiatan')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-xs">
            <i class="fa-solid fa-arrow-left mr-2 text-slate-400"></i> Kembali ke Daftar Kegiatan
        </a>
        <div class="flex items-center space-x-2">
            <a href="{{ route('public.register', $event->slug) }}" target="_blank" class="inline-flex items-center text-xs font-semibold text-blue-600 hover:text-blue-800 transition bg-blue-50 px-3 py-1.5 rounded-xl border border-blue-200">
                <i class="fa-solid fa-arrow-up-right-from-square mr-1.5"></i> Buka Halaman Registrasi
            </a>
        </div>
    </div>

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-900 rounded-3xl p-6 sm:p-8 text-white shadow-md relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-white/15 text-blue-200 border border-white/20 mb-3">
                <i class="fa-solid fa-pen-to-square mr-1.5 text-amber-300"></i> Edit Informasi Kegiatan
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $event->title }}</h2>
            <p class="text-xs sm:text-sm text-blue-200 mt-2">
                Ubah judul, tautan pendaftaran, jadwal, lokasi, atau status buka/tutup pendaftaran kegiatan ini.
            </p>
        </div>
        <div class="absolute -right-8 -bottom-8 w-64 h-64 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>
    </div>

    <form action="{{ route('admin.events.update', $event) }}" method="POST" id="eventEditForm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left / Main Form Column (2 Cols) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Card 1: Informasi Kegiatan -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-5">
                    <div class="flex items-center space-x-2.5 pb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">Informasi Dasar Acara</h3>
                            <p class="text-[11px] text-slate-400">Judul, tanggal pelaksanaan, dan lokasi kegiatan.</p>
                        </div>
                    </div>

                    <!-- Nama Kegiatan -->
                    <div>
                        <label for="titleInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Kegiatan <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="titleInput" name="title" value="{{ old('title', $event->title) }}" required
                            placeholder="Contoh: Seminar Nasional AI & Data Science 2026"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-400 font-medium @error('title') border-rose-400 bg-rose-50/50 @enderror">
                        @error('title')
                            <p class="text-xs text-rose-500 mt-1.5 flex items-center"><i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal & Lokasi Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                <i class="fa-regular fa-calendar mr-1 text-slate-400"></i> Tanggal Pelaksanaan
                            </label>
                            <input type="date" name="event_date" value="{{ old('event_date', $event->event_date ? $event->event_date->format('Y-m-d') : '') }}"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('event_date') border-rose-400 @enderror">
                            @error('event_date')
                                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                <i class="fa-solid fa-location-dot mr-1 text-slate-400"></i> Lokasi / Ruangan
                            </label>
                            <input type="text" name="location" value="{{ old('location', $event->location) }}"
                                placeholder="Contoh: Gedung Rektorat Lt. 3"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-400 @error('location') border-rose-400 @enderror">
                            @error('location')
                                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Deskripsi Singkat -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Deskripsi / Catatan Kegiatan <span class="text-[11px] font-normal text-slate-400">(opsional)</span>
                        </label>
                        <textarea name="description" rows="3"
                            placeholder="Tuliskan petunjuk atau detail kegiatan yang ingin ditampilkan di halaman pendaftaran..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-400 @error('description') border-rose-400 @enderror">{{ old('description', $event->description) }}</textarea>
                        @error('description')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Card 2: Link Pendaftaran Unik (Slug) -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="flex items-center space-x-2.5 pb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">
                            <i class="fa-solid fa-link"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">Tautan Pendaftaran Unik (URL Slug)</h3>
                            <p class="text-[11px] text-slate-400">Pastikan slug unik agar link pendaftaran tidak tabrakan dengan event lain.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Kustom Slug URL <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex items-center">
                            <span class="px-3.5 py-3 bg-slate-100 border border-r-0 border-slate-300 rounded-l-xl text-xs text-slate-600 font-mono select-none">
                                {{ url('/daftar/') }}/
                            </span>
                            <input type="text" id="slugInput" name="slug" value="{{ old('slug', $event->slug) }}" required
                                placeholder="seminar-ai-2026"
                                class="w-full px-4 py-3 rounded-r-xl border border-slate-300 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 placeholder-slate-400 @error('slug') border-rose-400 @enderror">
                        </div>
                        @error('slug')
                            <p class="text-xs text-rose-500 mt-1.5 flex items-center"><i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Live URL Preview -->
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between text-xs">
                        <div class="truncate">
                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider mb-0.5">Tampilan Tautan Peserta:</span>
                            <span id="previewUrl" class="font-mono text-indigo-700 font-semibold truncate">{{ url('/daftar/' . $event->slug) }}</span>
                        </div>
                        <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('previewUrl').textContent); alert('Link disalin ke clipboard!');" class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-[11px] font-bold shrink-0 ml-2 border border-indigo-200">
                            <i class="fa-solid fa-copy mr-1"></i> Salin
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Column: Settings & Shortcuts (1 Col) -->
            <div class="space-y-6">
                <!-- Status Pendaftaran Card -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <h3 class="font-bold text-slate-900 text-sm pb-3 border-b border-slate-100 flex items-center">
                        <i class="fa-solid fa-toggle-on text-emerald-500 mr-2"></i> Status Pendaftaran
                    </h3>

                    <label class="flex items-start cursor-pointer select-none p-3 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-400 transition">
                        <input type="checkbox" name="is_active" value="1" {{ $event->is_active ? 'checked' : '' }} class="w-5 h-5 mt-0.5 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                        <div class="ml-3">
                            <span class="text-xs font-bold text-slate-800 block">Buka Pendaftaran</span>
                            <span class="text-[11px] text-slate-500 leading-snug block mt-0.5">Jika dinonaktifkan, formulir pendaftaran akan ditutup untuk publik.</span>
                        </div>
                    </label>
                </div>

                <!-- Pintasan Fitur Kegiatan -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-3">
                    <h3 class="font-bold text-slate-900 text-sm pb-3 border-b border-slate-100 flex items-center">
                        <i class="fa-solid fa-gear text-slate-400 mr-2"></i> Pengaturan Terkait
                    </h3>

                    <div class="space-y-2 text-xs">
                        <a href="{{ route('admin.events.fields.index', $event) }}" class="p-3 rounded-2xl bg-slate-50 hover:bg-slate-100 border border-slate-200 flex items-center justify-between text-slate-700 font-semibold transition">
                            <span class="flex items-center">
                                <i class="fa-solid fa-sliders text-indigo-500 w-5"></i> Form Builder Peserta
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>

                        <a href="{{ route('admin.events.badge.designer', $event) }}" class="p-3 rounded-2xl bg-slate-50 hover:bg-slate-100 border border-slate-200 flex items-center justify-between text-slate-700 font-semibold transition">
                            <span class="flex items-center">
                                <i class="fa-solid fa-paint-brush text-blue-500 w-5"></i> Desain Badge Blueprint
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>

                        <a href="{{ route('admin.events.participants.index', $event) }}" class="p-3 rounded-2xl bg-slate-50 hover:bg-slate-100 border border-slate-200 flex items-center justify-between text-slate-700 font-semibold transition">
                            <span class="flex items-center">
                                <i class="fa-solid fa-users text-emerald-500 w-5"></i> Daftar Peserta ({{ $event->participants()->count() }})
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>

                        <a href="{{ route('admin.events.export-excel', $event) }}" class="p-3 rounded-2xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 flex items-center justify-between text-emerald-800 font-bold transition">
                            <span class="flex items-center">
                                <i class="fa-solid fa-file-excel text-emerald-600 w-5"></i> Unduh Excel 2-Sheet
                            </span>
                            <i class="fa-solid fa-download text-[10px] text-emerald-600"></i>
                        </a>
                    </div>
                </div>

                <!-- Action Buttons Card -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-3">
                    <button type="submit" class="w-full py-3.5 px-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition flex items-center justify-center shadow-md shadow-blue-500/20">
                        <i class="fa-solid fa-check mr-2"></i> Perbarui Kegiatan
                    </button>
                    <a href="{{ route('admin.events.index') }}" class="w-full py-3 px-4 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition flex items-center justify-center text-center">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slugInput = document.getElementById('slugInput');
        const previewUrl = document.getElementById('previewUrl');
        const baseUrl = "{{ url('/daftar/') }}/";

        slugInput.addEventListener('input', function() {
            const clean = this.value.toString().toLowerCase()
                .trim()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-');
            previewUrl.textContent = baseUrl + (clean ? clean : 'link-kegiatan');
        });
    });
</script>
@endpush
