@extends('layouts.app')

@section('title', 'Cari & Cek Tiket QR')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
    <div class="text-center mb-8">
        <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center mx-auto mb-3 text-xl shadow-xs">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Cari & Unduh Kembali Tiket QR</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-lg mx-auto">
            Masukkan Nama Lengkap atau Kode Tiket yang Anda gunakan saat mendaftar untuk melihat kembali Kode QR tiket Anda.
        </p>
    </div>

    <!-- Search Form -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 mb-8">
        <form action="{{ route('public.ticket.search') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-search"></i>
                </div>
                <input type="text" name="q" value="{{ $query }}" placeholder="Ketik nama lengkap atau kode tiket (misal: TKT-...)"
                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-3 focus:ring-blue-100 text-sm focus:outline-none transition">
            </div>
            <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md transition flex items-center justify-center shrink-0">
                <i class="fa-solid fa-search mr-2"></i> Cari Tiket
            </button>
        </form>
    </div>

    <!-- Search Results -->
    @if(!empty($query))
        <div class="space-y-4">
            <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Hasil Pencarian untuk "{{ $query }}":</h3>

            @if($results->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-lg">
                        <i class="fa-solid fa-user-slash"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-800">Tiket tidak ditemukan</p>
                    <p class="text-xs text-slate-500 mt-1">Pastikan nama lengkap atau kode tiket sesuai dengan saat mendaftar.</p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-4">
                    @foreach($results as $res)
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-blue-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 mb-1 inline-block">
                                    {{ $res->event->title ?? 'Event' }}
                                </span>
                                <h4 class="text-base font-bold text-slate-900">{{ $res->name }}</h4>
                                <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-4 gap-y-1">
                                    <span><i class="fa-solid fa-ticket text-slate-400 mr-1"></i> {{ $res->ticket_code }}</span>
                                    <span><i class="fa-solid fa-calendar text-slate-400 mr-1"></i> {{ $res->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>

                            <a href="{{ route('public.ticket', ['slug' => $res->event->slug, 'ticket_code' => $res->ticket_code]) }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition flex items-center justify-center shadow-xs shrink-0">
                                <i class="fa-solid fa-qrcode mr-2"></i> Buka E-Tiket QR
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
@endsection

