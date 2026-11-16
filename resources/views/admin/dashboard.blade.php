@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan & Dashboard Utama')

@section('top_actions')
    <a href="{{ route('admin.events.create') }}" class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition flex items-center shadow-xs">
        <i class="fa-solid fa-plus mr-1.5"></i> Buat Kegiatan Baru
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Overview Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Total Kegiatan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Kegiatan</p>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $eventsCount }}</h3>
                <span class="text-[11px] text-slate-500 font-medium">Link & formulir terdaftar</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
        </div>

        <!-- Card 2: Total Semua Registrasi (Sheet 1) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pendaftar</p>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalRegistered }}</h3>
                <span class="text-[11px] text-indigo-600 font-medium font-mono">Data Sheet 1 (Semua)</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Card 3: Masuk Venue Gate 1 (Sheet 2) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Masuk Venue (Gate 1)</p>
                <h3 class="text-2xl font-extrabold text-amber-600 mt-1">{{ $totalVenueCheckedIn }}</h3>
                <span class="text-[11px] text-amber-700 font-medium font-mono">Data Sheet 2 (Tukar Tiket)</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-print"></i>
            </div>
        </div>

        <!-- Card 4: Absensi Sesi Gate 2 -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Absensi Sesi (Gate 2)</p>
                <h3 class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $totalAttended }}</h3>
                <span class="text-[11px] text-emerald-700 font-medium">Hadir di ruangan</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-barcode"></i>
            </div>
        </div>
    </div>

    <!-- Quick Gate Actions Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-900 rounded-3xl p-6 text-white shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold">Akses Cepat Scanner Panitia</h3>
            <p class="text-xs text-slate-300 mt-0.5">Buka scanner kamera atau barcode gun untuk Gate 1 dan Gate 2 di browser atau perangkat panitia.</p>
        </div>
        <div class="flex flex-wrap gap-2.5 shrink-0">
            <a href="{{ route('panitia.scan-venue') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs transition flex items-center shadow-xs">
                <i class="fa-solid fa-print mr-2"></i> Buka Gate 1 (Check-in & Print)
            </a>
            <a href="{{ route('panitia.scan-absensi') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-xs transition flex items-center shadow-xs">
                <i class="fa-solid fa-barcode mr-2"></i> Buka Gate 2 (Absensi Sesi)
            </a>
        </div>
    </div>

    <!-- Events Management List -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Kegiatan & Tautan Pendaftaran</h2>
                <p class="text-xs text-slate-500 mt-0.5">Setiap kegiatan memiliki tautan unik, konfigurasi formulir kustom, dan cetak badge.</p>
            </div>
            <a href="{{ route('admin.events.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                Kelola Semua Kegiatan &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-6">Nama Kegiatan & Link</th>
                        <th class="py-3.5 px-4 text-center">Pendaftar</th>
                        <th class="py-3.5 px-4 text-center">Masuk Venue (Gate 1)</th>
                        <th class="py-3.5 px-4 text-center">Hadir (Gate 2)</th>
                        <th class="py-3.5 px-6 text-right">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($activeEvents as $ev)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-6">
                                <a href="{{ route('admin.events.participants.index', $ev) }}" class="font-bold text-slate-900 hover:text-blue-600 text-sm block">
                                    {{ $ev->title }}
                                </a>
                                <div class="flex items-center space-x-2 mt-1">
                                    <span class="font-mono text-[11px] text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                        /daftar/{{ $ev->slug }}
                                    </span>
                                    <button type="button" onclick="navigator.clipboard.writeText('{{ route('public.register', $ev->slug) }}'); alert('Link pendaftaran disalin!');" class="text-blue-600 hover:text-blue-800 text-xs">
                                        <i class="fa-solid fa-copy"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="font-extrabold text-sm text-slate-800">{{ $ev->participants_count }}</span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2 py-1 rounded-md font-bold text-xs bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $ev->venue_count }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2 py-1 rounded-md font-bold text-xs bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $ev->attended_count }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.events.fields.index', $ev) }}" title="Sesuaikan Kolom Formulir (Prodi, Alamat, dll)" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition inline-flex items-center text-xs font-semibold">
                                    <i class="fa-solid fa-sliders mr-1 text-slate-500"></i> Form
                                </a>
                                <a href="{{ route('admin.events.badge.designer', $ev) }}" title="Desain Stiker Badge Blueprint" class="p-2 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 transition inline-flex items-center text-xs font-semibold">
                                    <i class="fa-solid fa-paint-brush mr-1"></i> Desain Badge
                                </a>
                                <a href="{{ route('admin.events.participants.index', $ev) }}" title="Lihat Data Peserta" class="p-2 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 transition inline-flex items-center text-xs font-semibold">
                                    <i class="fa-solid fa-users mr-1"></i> Peserta
                                </a>
                                <a href="{{ route('admin.events.export-excel', $ev) }}" title="Unduh Excel (2 Sheet: Pendaftar & Masuk Venue)" class="p-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white transition inline-flex items-center text-xs font-bold shadow-xs">
                                    <i class="fa-solid fa-file-excel mr-1"></i> Excel 2-Sheet
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 text-xs">
                                Belum ada kegiatan yang dibuat. <a href="{{ route('admin.events.create') }}" class="text-blue-600 underline font-semibold">Buat kegiatan baru</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Participants Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Pendaftar Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">8 peserta terakhir yang melakukan registrasi di sistem.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-6">Nama Peserta</th>
                        <th class="py-3 px-4">Kegiatan</th>
                        <th class="py-3 px-4">Kode Tiket</th>
                        <th class="py-3 px-4">Nomor Barcode</th>
                        <th class="py-3 px-4 text-center">Gate 1 (Venue)</th>
                        <th class="py-3 px-4 text-center">Gate 2 (Absensi)</th>
                        <th class="py-3 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentParticipants as $p)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-6 font-bold text-slate-900">
                                {{ $p->name }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $p->event->title ?? '-' }}
                            </td>
                            <td class="py-3 px-4 font-mono font-semibold text-slate-700">
                                {{ $p->ticket_code }}
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-indigo-700">
                                {{ $p->barcode_number }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($p->isCheckedInVenue())
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Masuk
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500">
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($p->isAttended())
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Hadir
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500">
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right">
                                <a href="{{ route('panitia.print-label', $p->ticket_code) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                                    <i class="fa-solid fa-print mr-1"></i> Cetak
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400 text-xs">Belum ada peserta terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

