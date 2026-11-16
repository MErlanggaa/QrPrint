@extends('layouts.admin')

@section('title', 'Data Peserta - ' . $event->title)
@section('page_title', 'Data Peserta: ' . $event->title)

@section('top_actions')
    <!-- 2-Sheet Excel Download Button -->
    <a href="{{ route('admin.events.export-excel', $event) }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center shadow-xs">
        <i class="fa-solid fa-file-excel mr-2 text-sm"></i> Download Excel (2 Sheet)
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Header Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.events.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600 transition flex items-center">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar Kegiatan
        </a>
    </div>

    <!-- Quick Stats Cards & Sheet Mapping -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Pendaftar</p>
                <h4 class="text-2xl font-black text-slate-900 mt-0.5">{{ $stats['total'] }}</h4>
                <span class="text-[10px] text-blue-600 font-semibold font-mono">&rarr; Masuk ke Excel Sheet 1</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Masuk Venue (Gate 1)</p>
                <h4 class="text-2xl font-black text-amber-600 mt-0.5">{{ $stats['venue'] }}</h4>
                <span class="text-[10px] text-amber-700 font-semibold font-mono">&rarr; Masuk ke Excel Sheet 2</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-print"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Hadir Absensi (Gate 2)</p>
                <h4 class="text-2xl font-black text-emerald-600 mt-0.5">{{ $stats['attended'] }}</h4>
                <span class="text-[10px] text-emerald-700 font-semibold">Tercatat di ruangan</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-barcode"></i>
            </div>
        </div>
    </div>

    <!-- Filter and Search Toolbar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-4 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex flex-wrap gap-1.5 w-full md:w-auto">
            <a href="{{ route('admin.events.participants.index', [$event, 'status' => 'all', 'q' => $search]) }}"
                class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ $status === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua (Sheet 1)
            </a>
            <a href="{{ route('admin.events.participants.index', [$event, 'status' => 'venue_checked_in', 'q' => $search]) }}"
                class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ $status === 'venue_checked_in' ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                <i class="fa-solid fa-check mr-1"></i> Masuk Venue (Sheet 2)
            </a>
            <a href="{{ route('admin.events.participants.index', [$event, 'status' => 'venue_unattended', 'q' => $search]) }}"
                class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ $status === 'venue_unattended' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Belum Masuk Venue
            </a>
            <a href="{{ route('admin.events.participants.index', [$event, 'status' => 'attended', 'q' => $search]) }}"
                class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ $status === 'attended' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                <i class="fa-solid fa-barcode mr-1"></i> Hadir Absensi
            </a>
        </div>

        <!-- Search Input -->
        <form action="{{ route('admin.events.participants.index', $event) }}" method="GET" class="w-full md:w-72 flex gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-search text-xs"></i>
                </div>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau tiket..."
                    class="w-full pl-8 pr-3 py-1.5 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs">
                Cari
            </button>
            @if($search)
                <a href="{{ route('admin.events.participants.index', [$event, 'status' => $status]) }}" class="px-2 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs flex items-center">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Participants Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-6">Nama Peserta & Email</th>
                        <th class="py-3.5 px-4">Kode Tiket QR</th>
                        <th class="py-3.5 px-4">Barcode Kotak</th>
                        @foreach($fields->take(3) as $f)
                            <th class="py-3.5 px-4">{{ $f->label }}</th>
                        @endforeach
                        <th class="py-3.5 px-4 text-center">Gate 1: Masuk Venue</th>
                        <th class="py-3.5 px-4 text-center">Gate 2: Absensi Sesi</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($participants as $p)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-6">
                                <span class="font-extrabold text-sm text-slate-900 block">{{ $p->name }}</span>
                                <div class="text-[11px] text-slate-500 flex items-center mt-0.5">
                                    <i class="fa-solid fa-envelope text-slate-400 mr-1 text-[10px]"></i> {{ $p->email ?? '-' }}
                                </div>
                                <span class="text-[10px] text-slate-400 block mt-0.5">Daftar: {{ $p->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="py-4 px-4 font-mono font-bold text-blue-700">
                                {{ $p->ticket_code }}
                            </td>
                            <td class="py-4 px-4 font-mono font-bold text-indigo-700">
                                {{ $p->barcode_number }}
                            </td>

                            <!-- Dynamic field previews -->
                            @foreach($fields->take(3) as $f)
                                <td class="py-4 px-4 text-slate-600 max-w-xs truncate">
                                    {{ $p->getCustomValue($f->field_name, '-') }}
                                </td>
                            @endforeach

                            <!-- Gate 1 Check-In Status & Toggle -->
                            <td class="py-4 px-4 text-center">
                                <form action="{{ route('admin.participants.toggle-venue', $p) }}" method="POST">
                                    @csrf
                                    @if($p->isCheckedInVenue())
                                        <button type="submit" title="Klik untuk membatalkan status masuk" class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-300 transition">
                                            <i class="fa-solid fa-check mr-1"></i> MASUK ({{ $p->venue_checked_in_at ? $p->venue_checked_in_at->format('H:i') : '' }})
                                        </button>
                                    @else
                                        <button type="submit" title="Klik untuk menandai sudah masuk venue" class="px-2.5 py-1 rounded-md text-[10px] font-medium bg-slate-100 hover:bg-slate-200 text-slate-600 transition">
                                            Belum Masuk
                                        </button>
                                    @endif
                                </form>
                            </td>

                            <!-- Gate 2 Absensi Status & Toggle -->
                            <td class="py-4 px-4 text-center">
                                <form action="{{ route('admin.participants.toggle-attendance', $p) }}" method="POST">
                                    @csrf
                                    @if($p->isAttended())
                                        <button type="submit" title="Klik untuk membatalkan absensi" class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-100 hover:bg-emerald-200 text-emerald-900 border border-emerald-300 transition">
                                            <i class="fa-solid fa-check-double mr-1"></i> HADIR ({{ $p->attended_at ? $p->attended_at->format('H:i') : '' }})
                                        </button>
                                    @else
                                        <button type="submit" title="Klik untuk menandai hadir absensi" class="px-2.5 py-1 rounded-md text-[10px] font-medium bg-slate-100 hover:bg-slate-200 text-slate-600 transition">
                                            Belum Absen
                                        </button>
                                    @endif
                                </form>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6 text-right space-x-1.5 whitespace-nowrap">
                                <!-- Print Blueprint Badge -->
                                <a href="{{ route('panitia.print-label', $p->ticket_code) }}" target="_blank" title="Cetak Badge Blueprint" class="p-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs inline-flex items-center shadow-xs">
                                    <i class="fa-solid fa-print text-amber-400 mr-1"></i> Cetak
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('admin.participants.destroy', $p) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus peserta {{ $p->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition" title="Hapus Data">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 6 + min(3, $fields->count()) }}" class="py-12 text-center text-slate-400 text-xs">
                                Tidak ada data peserta yang cocok dengan filter atau pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($participants->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $participants->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

