@extends('layouts.app')

@section('title', 'Pendaftaran Kegiatan & Tiket QR')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-700 via-indigo-700 to-slate-900 rounded-3xl p-8 sm:p-12 text-white shadow-xl mb-12">
        <div class="relative z-10 max-w-3xl">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-blue-200 border border-white/20 mb-4">
                <i class="fa-solid fa-sparkles mr-2 text-amber-300"></i> Sistem Registrasi & Tiket QR Cerdas
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                Pendaftaran & Penukaran Tiket Otomatis Barcode
            </h1>
            <p class="mt-4 text-base sm:text-lg text-blue-100 font-normal leading-relaxed">
                Pilih kegiatan yang ingin Anda ikuti, isi data formulir pendaftaran, dan dapatkan langsung Kode QR Tiket Anda untuk ditukarkan di pintu masuk venue.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#daftar-kegiatan" class="px-6 py-3 rounded-xl bg-white text-blue-700 font-bold text-sm shadow-md hover:bg-blue-50 transition flex items-center">
                    <i class="fa-solid fa-arrow-down mr-2"></i> Pilih Kegiatan
                </a>
                <a href="{{ route('public.ticket.search') }}" class="px-6 py-3 rounded-xl bg-white/10 backdrop-blur text-white font-medium text-sm hover:bg-white/20 transition flex items-center border border-white/20">
                    <i class="fa-solid fa-magnifying-glass mr-2 text-blue-300"></i> Sudah Daftar? Cek Tiket
                </a>
            </div>
        </div>

        <!-- Decorative background elements -->
        <div class="absolute -right-12 -bottom-12 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-12 top-12 opacity-10 text-9xl hidden lg:block">
            <i class="fa-solid fa-qrcode"></i>
        </div>
    </div>

    <!-- Workflow Steps Banner -->
    <div class="mb-12 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-6 text-center">Alur Pendaftaran Hingga Masuk Acara</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="flex items-start space-x-3.5">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0">1</div>
                <div>
                    <h4 class="font-bold text-sm text-slate-900">Pilih & Registrasi</h4>
                    <p class="text-xs text-slate-500 mt-1">Pilih link kegiatan dan isi nama, prodi, atau data yang diminta panitia.</p>
                </div>
            </div>
            <div class="flex items-start space-x-3.5">
                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center shrink-0">2</div>
                <div>
                    <h4 class="font-bold text-sm text-slate-900">Dapatkan Kode QR</h4>
                    <p class="text-xs text-slate-500 mt-1">Simpan atau unduh gambar e-tiket berisikan Kode QR unik Anda.</p>
                </div>
            </div>
            <div class="flex items-start space-x-3.5">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 font-bold flex items-center justify-center shrink-0">3</div>
                <div>
                    <h4 class="font-bold text-sm text-slate-900">Gate 1: Scan & Cetak</h4>
                    <p class="text-xs text-slate-500 mt-1">Panitia scan QR Anda dan otomatis cetak stiker barcode fisik Blueprint.</p>
                </div>
            </div>
            <div class="flex items-start space-x-3.5">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center shrink-0">4</div>
                <div>
                    <h4 class="font-bold text-sm text-slate-900">Gate 2: Absensi Sesi</h4>
                    <p class="text-xs text-slate-500 mt-1">Barcode fisik di-scan di dalam ruangan untuk absensi kehadiran resmi.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Events Section -->
    <div id="daftar-kegiatan" class="scroll-mt-20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-200 mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Kegiatan Aktif</h2>
                <p class="text-sm text-slate-500 mt-1">Setiap kegiatan memiliki tautan pendaftaran unik dan formulir khusus.</p>
            </div>
            <span class="inline-flex items-center text-xs font-semibold px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                <i class="fa-solid fa-circle text-[8px] text-blue-600 mr-2"></i> {{ $events->count() }} Kegiatan Tersedia
            </span>
        </div>

        @if($events->isEmpty())
            <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-slate-300">
                <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-4 text-2xl">
                    <i class="fa-solid fa-calendar-xmark"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800">Belum ada kegiatan yang dibuka</h3>
                <p class="text-sm text-slate-500 mt-1">Silakan hubungi administrator atau buat kegiatan baru melalui panel admin.</p>
                @auth
                    <a href="{{ route('admin.events.create') }}" class="mt-4 inline-flex items-center px-4 py-2 rounded-xl bg-blue-600 text-white font-medium text-sm hover:bg-blue-700 transition">
                        <i class="fa-solid fa-plus mr-2"></i> Buat Kegiatan Baru
                    </a>
                @endauth
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($events as $event)
                    <div class="bg-white rounded-2xl border border-slate-200 hover:border-blue-400 shadow-sm hover:shadow-md transition flex flex-col overflow-hidden group">
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Buka Pendaftaran
                                </span>
                                <span class="text-xs text-slate-500 flex items-center">
                                    <i class="fa-solid fa-users mr-1.5 text-slate-400"></i> {{ $event->participants_count }} Peserta
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition leading-snug mb-2">
                                <a href="{{ route('public.register', $event->slug) }}">
                                    {{ $event->title }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-500 line-clamp-2 mb-4 leading-relaxed">
                                {{ $event->description ?? 'Tidak ada deskripsi tambahan.' }}
                            </p>

                            <div class="mt-auto space-y-2 pt-4 border-t border-slate-100 text-xs text-slate-600">
                                @if($event->event_date)
                                    <div class="flex items-center">
                                        <i class="fa-regular fa-calendar text-blue-500 w-5"></i>
                                        <span>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') }}</span>
                                    </div>
                                @endif
                                @if($event->location)
                                    <div class="flex items-center">
                                        <i class="fa-solid fa-location-dot text-rose-500 w-5"></i>
                                        <span class="truncate">{{ $event->location }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Card Footer Links -->
                        <div class="bg-slate-50 p-4 border-t border-slate-100 flex items-center justify-between gap-2">
                            <button type="button" onclick="navigator.clipboard.writeText('{{ route('public.register', $event->slug) }}'); alert('Tautan pendaftaran disalin!');" title="Salin link pendaftaran" class="p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-200 transition text-xs flex items-center">
                                <i class="fa-solid fa-link mr-1.5"></i> Salin Link
                            </button>
                            <a href="{{ route('public.register', $event->slug) }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition flex items-center shadow-xs">
                                Form Pendaftaran <i class="fa-solid fa-arrow-right ml-2 text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

