@extends('layouts.admin')

@section('title', 'Kelola Kegiatan')
@section('page_title', 'Kelola Kegiatan & Link Pendaftaran')

@section('top_actions')
    <a href="{{ route('admin.events.create') }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition flex items-center shadow-xs">
        <i class="fa-solid fa-plus mr-1.5"></i> Buat Kegiatan Baru
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Information Card -->
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 text-xs text-blue-900 flex items-start space-x-3">
        <i class="fa-solid fa-circle-info text-blue-600 text-base mt-0.5 shrink-0"></i>
        <div class="leading-relaxed">
            <strong>Multi-Event & Link Berbeda:</strong>
            Setiap kegiatan di bawah ini memiliki tautan unik (slug) agar pendaftaran tidak saling tabrak. Anda dapat menyesuaikan kolom formulir (prodi, alamat, dll), mendesain posisi cetak barcode badge, serta mengunduh rekap Excel dengan 2 sheet (Pendaftar & Masuk Venue).
        </div>
    </div>

    <!-- Events Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Kegiatan & Link</th>
                        <th class="py-4 px-4">Tanggal & Lokasi</th>
                        <th class="py-4 px-4 text-center">Pendaftar</th>
                        <th class="py-4 px-4 text-center">Masuk Venue</th>
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-6 text-right">Aksi & Fitur</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($events as $event)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-6">
                                <span class="font-extrabold text-sm text-slate-900 block">{{ $event->title }}</span>
                                <div class="flex items-center space-x-2 mt-1">
                                    <span class="font-mono text-[11px] text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">
                                        {{ url('/daftar/' . $event->slug) }}
                                    </span>
                                    <button type="button" onclick="navigator.clipboard.writeText('{{ route('public.register', $event->slug) }}'); alert('Link disalin ke clipboard!');" title="Salin link pendaftaran" class="text-blue-600 hover:text-blue-800">
                                        <i class="fa-solid fa-copy"></i>
                                    </button>
                                    <a href="{{ route('public.register', $event->slug) }}" target="_blank" title="Buka form pendaftaran" class="text-slate-400 hover:text-slate-600">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-slate-600 space-y-0.5">
                                <div><i class="fa-regular fa-calendar text-slate-400 mr-1"></i> {{ $event->event_date ? $event->event_date->translatedFormat('d M Y') : '-' }}</div>
                                <div><i class="fa-solid fa-location-dot text-slate-400 mr-1"></i> {{ $event->location ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="font-extrabold text-sm text-slate-800">{{ $event->participants_count }}</span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2 py-1 rounded-md font-bold text-xs bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $event->venue_count }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if($event->is_active)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Buka
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-200 text-slate-600">
                                        Tutup
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right space-x-1 whitespace-nowrap">
                                <!-- Form Builder -->
                                <a href="{{ route('admin.events.fields.index', $event) }}" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold inline-flex items-center" title="Atur Form Registrasi (Prodi, Alamat, dll)">
                                    <i class="fa-solid fa-sliders mr-1 text-slate-500"></i> Form
                                </a>

                                <!-- Desain Badge -->
                                <a href="{{ route('admin.events.badge.designer', $event) }}" class="p-2 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold inline-flex items-center" title="Desain Cetak Badge Blueprint Barcode">
                                    <i class="fa-solid fa-paint-brush mr-1"></i> Desain Badge
                                </a>

                                <!-- Data Peserta -->
                                <a href="{{ route('admin.events.participants.index', $event) }}" class="p-2 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold inline-flex items-center" title="Lihat & Kelola Peserta">
                                    <i class="fa-solid fa-users mr-1"></i> Peserta
                                </a>

                                <!-- Excel 2-Sheet Export -->
                                <a href="{{ route('admin.events.export-excel', $event) }}" class="p-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center shadow-xs" title="Download Excel 2 Sheet (Semua Pendaftar & Masuk Venue)">
                                    <i class="fa-solid fa-file-excel mr-1"></i> Excel
                                </a>

                                <!-- Edit -->
                                <a href="{{ route('admin.events.edit', $event) }}" class="p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition inline-block" title="Edit Kegiatan">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus kegiatan ini beserta seluruh data pesertanya?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition" title="Hapus Kegiatan">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 text-xs">
                                Belum ada kegiatan terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($events->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $events->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

