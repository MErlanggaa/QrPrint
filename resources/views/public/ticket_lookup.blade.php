@extends('layouts.app')

@section('title', 'Cari Tiket / Barcode - SNMIP 2026')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Cari E-Tiket & Barcode</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Masukkan nama lengkap atau kode tiket Anda untuk melihat kembali e-tiket resmi.
        </p>
    </div>

    <!-- Search Form -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6 shadow-xs">
        <form action="{{ route('public.ticket.search') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ $query }}" placeholder="Ketik nama lengkap atau kode tiket (misal: MUHAMMAD REZKI)..."
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#0f2b5c] transition">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-bold text-xs transition flex items-center justify-center shrink-0">
                <i class="fa-solid fa-magnifying-glass mr-1.5"></i> Cari
            </button>
        </form>
    </div>

    <!-- Search Results -->
    @if(!empty($query))
        <div class="space-y-3">
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Hasil Pencarian: "{{ $query }}"</div>

            @if($results->isEmpty())
                <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500 text-xs">
                    <i class="fa-solid fa-user-slash text-2xl text-slate-300 mb-2 block"></i>
                    Tiket tidak ditemukan. Pastikan ejaan nama lengkap sesuai saat mendaftar.
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach($results as $res)
                        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs hover:border-slate-400 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm uppercase">{{ $res->name }}</h4>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    {{ $res->campus ?? 'MNC UNIVERSITY' }} &bull; <span class="font-mono">{{ $res->ticket_code }}</span>
                                </div>
                            </div>

                            <a href="{{ route('public.ticket', ['slug' => $res->event->slug, 'ticket_code' => $res->ticket_code]) }}" class="px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-qrcode mr-1.5"></i> Buka E-Tiket
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
