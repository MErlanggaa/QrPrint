@extends('layouts.app')

@section('title', 'E-Tiket QR - ' . $participant->name)

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-10">

    <!-- Success Header -->
    <div class="text-center mb-6">
        <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl shadow-sm">
            <i class="fa-solid fa-check"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pendaftaran Anda Berhasil!</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Simpan atau screenshot e-tiket di bawah ini untuk ditunjukkan ke panitia di lokasi acara.
        </p>
    </div>

    <!-- E-Ticket Card (Can be printed / saved) -->
    <div id="ticketCard" class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden relative">
        <!-- Ticket Top Banner -->
        <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-slate-900 p-6 text-white text-center relative">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/20 text-blue-100 mb-2">
                <i class="fa-solid fa-ticket mr-1.5 text-amber-300"></i> E-TIKET RESMI KEGIATAN
            </div>
            <h2 class="text-xl font-bold tracking-tight leading-snug">{{ $event->title }}</h2>
            <p class="text-xs text-blue-100 mt-1">
                @if($event->event_date)
                    <i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}
                @endif
                @if($event->location)
                    &bull; <i class="fa-solid fa-location-dot mr-1"></i> {{ $event->location }}
                @endif
            </p>
        </div>

        <!-- Ticket Body -->
        <div class="p-6 sm:p-8">
            <!-- QR Code Box -->
            <div class="flex flex-col items-center justify-center p-6 bg-slate-50 rounded-2xl border border-slate-200 mb-6">
                <div id="qrcode" class="p-3 bg-white rounded-xl shadow-sm border border-slate-200"></div>
                
                <span class="mt-4 font-mono font-extrabold text-base text-slate-900 tracking-wider px-3 py-1 bg-white rounded-lg border border-slate-200 shadow-xs">
                    {{ $participant->ticket_code }}
                </span>
                <span class="text-[11px] text-slate-400 mt-1">Kode Tiket QR Peserta</span>
            </div>

            <!-- Participant Details Table -->
            <div class="space-y-3 border-t border-b border-slate-100 py-4 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-slate-500 font-medium">Nama Peserta:</span>
                    <span class="font-bold text-slate-900 text-right">{{ $participant->name }}</span>
                </div>

                @if($participant->email)
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-500 font-medium">Alamat Email:</span>
                        <span class="font-semibold text-slate-700 text-right">{{ $participant->email }}</span>
                    </div>
                @endif

                @if(is_array($participant->custom_data))
                    @foreach($participant->custom_data as $key => $val)
                        @if(!empty($val))
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-slate-500 font-medium uppercase tracking-wider">{{ str_replace('_', ' ', $key) }}:</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $val }}</span>
                            </div>
                        @endif
                    @endforeach
                @endif

                <div class="flex justify-between items-center">
                    <span class="text-xs text-slate-500 font-medium">Status Penukaran Gate 1:</span>
                    @if($participant->isCheckedInVenue())
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                            <i class="fa-solid fa-check mr-1"></i> SUDAH MASUK VENUE
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                            <i class="fa-solid fa-clock mr-1"></i> Belum Ditukar
                        </span>
                    @endif
                </div>
            </div>

            <!-- Gate Exchange Instructions -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-start space-x-3 text-xs text-blue-900">
                <i class="fa-solid fa-circle-info text-blue-600 text-base mt-0.5 shrink-0"></i>
                <div class="leading-relaxed">
                    <strong>Petunjuk Penukaran Tiket:</strong>
                    Tunjukkan Kode QR ini kepada Panitia di Meja Registrasi (Gate 1). Panitia akan men-scan kode ini dan mesin printer thermal Blueprint akan otomatis mencetak Barcode badge Anda.
                </div>
            </div>
        </div>

        <!-- Ticket Footer Cutout Circles -->
        <div class="absolute left-0 bottom-24 -ml-3 w-6 h-6 bg-slate-50 rounded-full border border-slate-200"></div>
        <div class="absolute right-0 bottom-24 -mr-3 w-6 h-6 bg-slate-50 rounded-full border border-slate-200"></div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-6 flex flex-col sm:flex-row gap-3">
        <button type="button" onclick="window.print()" class="flex-1 py-3 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm transition flex items-center justify-center shadow-sm">
            <i class="fa-solid fa-print mr-2"></i> Cetak / Simpan PDF
        </button>
        <a href="{{ route('public.register', $event->slug) }}" class="flex-1 py-3 px-4 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold text-sm transition flex items-center justify-center">
            <i class="fa-solid fa-user-plus mr-2"></i> Daftarkan Peserta Lain
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const qrContainer = document.getElementById('qrcode');
        if (qrContainer) {
            new QRCode(qrContainer, {
                text: "{{ $participant->ticket_code }}",
                width: 180,
                height: 180,
                colorDark : "#0f172a",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.H
            });
        }
    });
</script>
@endpush

