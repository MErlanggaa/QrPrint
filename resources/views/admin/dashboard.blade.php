@extends('layouts.admin')

@section('title', 'Dashboard SNMIP 2026')
@section('page_title', 'Ringkasan Dashboard: ' . ($activeEvent->title ?? 'SNMIP 2026'))

@section('top_actions')
    @if($activeEvent)
        <a href="{{ route('admin.events.participants.index', $activeEvent) }}" class="px-3.5 py-2 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-semibold text-xs transition flex items-center shadow-xs">
            <i class="fa-solid fa-users mr-1.5 text-amber-400"></i> Kelola Data Peserta
        </a>
        <a href="{{ route('admin.events.export-excel', $activeEvent) }}" class="px-3.5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs transition flex items-center shadow-xs">
            <i class="fa-solid fa-file-excel mr-1.5"></i> Download Excel (2 Sheet)
        </a>
    @endif
@endsection

@section('content')
<div class="space-y-6">

    <!-- Event Summary Card -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200 mb-2">
                <i class="fa-solid fa-gear text-amber-600"></i>
                <span>Event Utama Aktif</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">{{ $activeEvent->title ?? 'SNMIP 2026' }}</h2>
            <p class="text-xs text-slate-600 mt-0.5">Seminar Nasional Manajemen Industri dan Rantai Pasok</p>
            <div class="mt-3 flex flex-wrap gap-2 text-xs text-slate-600 font-medium">
                <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-50 border border-slate-200">
                    <i class="fa-regular fa-calendar text-amber-600 mr-1.5"></i> 3 Desember 2026
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-50 border border-slate-200">
                    <i class="fa-solid fa-location-dot text-rose-600 mr-1.5"></i> Auditorium MNC University
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-50 border border-slate-200">
                    <i class="fa-solid fa-print text-blue-600 mr-1.5"></i> Stiker 80x40 mm
                </span>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 shrink-0">
            <a href="{{ route('panitia.scan-venue') }}" target="_blank" class="px-4 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs transition flex items-center shadow-xs">
                <i class="fa-solid fa-barcode mr-2"></i> Buka Meja Scanner Barcode
            </a>
            <a href="{{ route('public.register', $activeEvent->slug ?? 'snmip-2026') }}" target="_blank" class="px-3.5 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs transition flex items-center">
                <i class="fa-solid fa-arrow-up-right-from-square mr-1.5 text-slate-500"></i> Form Publik
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Terdaftar</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalRegistered }}</div>
            <div class="text-[11px] text-blue-700 font-medium mt-0.5">&rarr; Sheet 1 Excel</div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Selesai Hadir</div>
            <div class="text-2xl font-bold text-emerald-700 mt-1">{{ $totalCompleted }}</div>
            <div class="text-[11px] text-emerald-700 font-medium mt-0.5">&rarr; Sheet 2 Excel</div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Belum Hadir</div>
            <div class="text-2xl font-bold text-amber-700 mt-1">{{ $totalUnattended }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Menunggu kedatangan</div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Hak Merchandise</div>
            <div class="text-2xl font-bold text-slate-800 mt-1">{{ $totalMerchandise }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">{{ $totalMerchandiseClaimed }} sudah diambil</div>
        </div>
    </div>

    <!-- Recent Registrations -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="p-4 border-b border-slate-200 flex justify-between items-center">
            <h3 class="font-bold text-slate-900 text-sm">Pendaftar & Tamu Terbaru</h3>
            <a href="{{ route('admin.events.participants.index', $activeEvent) }}" class="text-xs font-semibold text-[#0f2b5c] hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 px-4">Nama Lengkap</th>
                        <th class="py-2.5 px-4">Asal Kampus</th>
                        <th class="py-2.5 px-4">Role</th>
                        <th class="py-2.5 px-4 text-center">Merchandise</th>
                        <th class="py-2.5 px-4 text-center">Status</th>
                        <th class="py-2.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentParticipants as $p)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900 uppercase">{{ $p->name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->email ?? 'Tanpa Email' }}</div>
                            </td>
                            <td class="py-3 px-4 uppercase font-medium text-slate-800">
                                {{ $p->campus ?? $p->getCustomValue('campus', 'MNC UNIVERSITY') }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-800">
                                    {{ $p->formatted_role }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($p->merchandise_eligible)
                                    @if($p->merchandise_claimed)
                                        <span class="text-emerald-700 font-bold text-[11px]">Sudah Diambil</span>
                                    @else
                                        <span class="text-amber-700 font-bold text-[11px]">Dapat (Belum)</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($p->isCompleted())
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">SELESAI</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-600">BELUM</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('panitia.print-label', ['ticket_code' => $p->ticket_code]) }}" target="_blank" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs border border-slate-200">
                                    <i class="fa-solid fa-print mr-1"></i> Stiker
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">Belum ada data pendaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
