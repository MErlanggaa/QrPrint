@extends('layouts.app')

@section('title', 'Pendaftaran Ditutup - ' . $event->title)

@section('content')
<div class="max-w-xl mx-auto px-4 py-16 text-center">
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
        <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mx-auto mb-4 text-2xl">
            <i class="fa-solid fa-lock"></i>
        </div>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">Pendaftaran Ditutup</h2>
        <p class="text-sm text-slate-500 mb-6">
            Mohon maaf, pendaftaran untuk kegiatan <strong>{{ $event->title }}</strong> saat ini telah ditutup oleh panitia.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white font-medium text-sm hover:bg-slate-800 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Lihat Kegiatan Lain
            </a>
            <a href="{{ route('public.ticket.search') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-medium text-sm hover:bg-slate-200 transition">
                <i class="fa-solid fa-ticket mr-2"></i> Cek Tiket Terdaftar
            </a>
        </div>
    </div>
</div>
@endsection

