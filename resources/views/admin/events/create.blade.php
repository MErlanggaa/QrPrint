@extends('layouts.admin')

@section('title', 'Buat Kegiatan Baru')
@section('page_title', 'Buat Kegiatan Baru')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-xs">
            <i class="fa-solid fa-arrow-left mr-2 text-slate-400"></i> Kembali ke Daftar Kegiatan
        </a>
        <span class="text-xs text-slate-400 font-medium">Langkah 1 dari 2: Buat Info Kegiatan</span>
    </div>

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-md relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-white/15 text-blue-100 border border-white/20 mb-3">
                <i class="fa-solid fa-calendar-plus mr-1.5 text-amber-300"></i> Event Baru
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Formulir Kegiatan & Tautan Pendaftaran</h2>
            <p class="text-xs sm:text-sm text-blue-100 mt-2 leading-relaxed">
                Setiap kegiatan memiliki URL pendaftaran unik, formulir pendaftaran dinamis, konfigurasi stiker badge thermal, dan rekap Excel 2 sheet tersendiri.
            </p>
        </div>
        <div class="absolute -right-8 -bottom-8 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute right-8 top-6 opacity-10 text-8xl hidden sm:block">
            <i class="fa-solid fa-calendar-check"></i>
        </div>
    </div>

    <form action="{{ route('admin.events.store') }}" method="POST" id="eventForm">
        @csrf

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
                            <p class="text-[11px] text-slate-400">Masukkan judul, tanggal pelaksanaan, dan lokasi kegiatan.</p>
                        </div>
                    </div>

                    <!-- Nama Kegiatan -->
                    <div>
                        <label for="titleInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Kegiatan <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="titleInput" name="title" value="{{ old('title') }}" required autofocus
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
                            <input type="date" name="event_date" value="{{ old('event_date') }}"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('event_date') border-rose-400 @enderror">
                            @error('event_date')
                                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                <i class="fa-solid fa-location-dot mr-1 text-slate-400"></i> Lokasi / Ruangan
                            </label>
                            <input type="text" name="location" value="{{ old('location') }}"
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
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-400 @error('description') border-rose-400 @enderror">{{ old('description') }}</textarea>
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
                            <p class="text-[11px] text-slate-400">Tautan ini yang akan disebarkan ke calon peserta agar tidak tabrakan dengan event lain.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Kustom Slug URL <span class="text-[11px] font-normal text-slate-400">(otomatis dibuat dari judul bila kosong)</span>
                        </label>
                        <div class="flex items-center">
                            <span class="px-3.5 py-3 bg-slate-100 border border-r-0 border-slate-300 rounded-l-xl text-xs text-slate-600 font-mono select-none">
                                {{ url('/daftar/') }}/
                            </span>
                            <input type="text" id="slugInput" name="slug" value="{{ old('slug') }}"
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
                            <span id="previewUrl" class="font-mono text-indigo-700 font-semibold truncate">{{ url('/daftar/link-kegiatan') }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md bg-indigo-100 text-indigo-700 text-[10px] font-bold shrink-0 ml-2">Unik per Event</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Settings & Highlights (1 Col) -->
            <div class="space-y-6">
                <!-- Status Pendaftaran Card -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <h3 class="font-bold text-slate-900 text-sm pb-3 border-b border-slate-100 flex items-center">
                        <i class="fa-solid fa-toggle-on text-emerald-500 mr-2"></i> Status Pendaftaran
                    </h3>

                    <label class="flex items-start cursor-pointer select-none p-3 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-400 transition">
                        <input type="checkbox" name="is_active" value="1" checked class="w-5 h-5 mt-0.5 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                        <div class="ml-3">
                            <span class="text-xs font-bold text-slate-800 block">Buka Pendaftaran</span>
                            <span class="text-[11px] text-slate-500 leading-snug block mt-0.5">Peserta dapat mengakses link dan mendaftar segera setelah disimpan.</span>
                        </div>
                    </label>
                </div>

                <!-- Otomatis Disiapkan Card -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <h3 class="font-bold text-slate-900 text-sm pb-3 border-b border-slate-100 flex items-center">
                        <i class="fa-solid fa-wand-magic-sparkles text-amber-500 mr-2"></i> Otomatis Disiapkan
                    </h3>

                    <ul class="space-y-3 text-xs text-slate-600">
                        <li class="flex items-start">
                            <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5 mr-2.5 shrink-0"></i>
                            <span><strong>Formulir Registrasi:</strong> Nama Lengkap, <strong>Email (Wajib & Unik)</strong>, Program Studi, Alamat, dan WhatsApp otomatis terbuat.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5 mr-2.5 shrink-0"></i>
                            <span><strong>Custom Form:</strong> Tambah/kurang pertanyaan pendaftaran di menu <em>Form Builder</em> kapan saja.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5 mr-2.5 shrink-0"></i>
                            <span><strong>Badge Blueprint:</strong> Template badge cetak thermal otomatis dibuat dengan barcode kotak (QR code).</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5 mr-2.5 shrink-0"></i>
                            <span><strong>Excel 2 Sheet:</strong> Format ekspor otomatis Sheet 1 (Semua Pendaftar) & Sheet 2 (Masuk Venue).</span>
                        </li>
                    </ul>
                </div>

                <!-- Action Buttons Card -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-3">
                    <button type="submit" class="w-full py-3.5 px-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition flex items-center justify-center shadow-md shadow-blue-500/20">
                        <i class="fa-solid fa-plus mr-2"></i> Simpan & Buat Kegiatan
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
        const titleInput = document.getElementById('titleInput');
        const slugInput = document.getElementById('slugInput');
        const previewUrl = document.getElementById('previewUrl');
        const baseUrl = "{{ url('/daftar/') }}/";

        let userTouchedSlug = slugInput.value.trim().length > 0;

        slugInput.addEventListener('input', function() {
            userTouchedSlug = this.value.trim().length > 0;
            updatePreview(this.value);
        });

        titleInput.addEventListener('input', function() {
            if (!userTouchedSlug) {
                const slugVal = generateSlug(this.value);
                slugInput.value = slugVal;
                updatePreview(slugVal);
            }
        });

        function generateSlug(text) {
            return text.toString().toLowerCase()
                .trim()
                .replace(/\s+/g, '-')           // Ganti spasi dengan -
                .replace(/[^\w\-]+/g, '')       // Hapus karakter non-word
                .replace(/\-\-+/g, '-')         // Ganti multi - dengan satu -
                .replace(/^-+/, '')             // Potong - di awal
                .replace(/-+$/, '');            // Potong - di akhir
        }

        function updatePreview(slug) {
            const displaySlug = slug ? slug : 'link-kegiatan';
            previewUrl.textContent = baseUrl + displaySlug;
        }

        // Initialize preview
        if (slugInput.value) {
            updatePreview(slugInput.value);
        } else if (titleInput.value) {
            updatePreview(generateSlug(titleInput.value));
        }
    });
</script>
@endpush
