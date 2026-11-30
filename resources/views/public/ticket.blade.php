@extends('layouts.app')

@section('title', 'E-Tiket & Barcode - ' . $participant->name)

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 py-8">

    <!-- Status Notice -->
    <div class="mb-5 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 text-xl mb-2">
            <i class="fa-solid fa-check"></i>
        </div>
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Pendaftaran Berhasil!</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Barcode e-tiket resmi telah dibuat. Silakan simpan halaman ini atau tunjukkan email konfirmasi Anda saat kedatangan.
        </p>
    </div>

    <!-- E-Ticket Slip Container -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" id="printableTicket">
        <!-- Official Banner -->
        <div class="border-b border-slate-200 bg-[#f9b233]">
            <img src="{{ asset('images/badge_header.png') }}" alt="SNMIP 2026 Banner" class="w-full h-auto object-cover block">
        </div>

        <div class="p-6 sm:p-8">
            <!-- QR Code Box -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 flex flex-col items-center justify-center mb-6">
                <div id="qrcode" class="p-2 bg-white rounded-lg border border-slate-200 shadow-2xs"></div>
                <div class="mt-3 font-mono font-bold text-base text-slate-900 tracking-wider">
                    {{ $participant->ticket_code }}
                </div>
                <div class="text-xs text-slate-500 font-mono mt-0.5">
                    Barcode: {{ $participant->barcode_number }}
                </div>
            </div>

            <!-- Participant Details Table -->
            <div class="divide-y divide-slate-100 text-xs sm:text-sm border-t border-b border-slate-100 py-2">
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Nama Peserta:</span>
                    <span class="font-bold text-slate-900 text-right uppercase">{{ $participant->name }}</span>
                </div>
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Asal Kampus / Instansi:</span>
                    <span class="font-semibold text-slate-800 text-right uppercase">
                        {{ $participant->campus ?? $participant->getCustomValue('campus', 'MNC UNIVERSITY') }}
                    </span>
                </div>
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Status / Role:</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-slate-100 text-slate-800 border border-slate-200">
                        {{ $participant->formatted_role }}
                    </span>
                </div>
                @if($participant->email)
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Email Terdaftar:</span>
                    <span class="text-slate-700 text-right">{{ $participant->email }}</span>
                </div>
                @endif
                @if($participant->merchandise_eligible)
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Fasilitas:</span>
                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-emerald-100 text-emerald-800">
                        🎁 Berhak Mendapatkan Merchandise
                    </span>
                </div>
                @endif
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Mode Kehadiran:</span>
                    @if(($participant->attendance_mode ?? 'offline') === 'online')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                            <i class="fa-solid fa-laptop mr-1"></i> ONLINE (DARING)
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-blue-100 text-[#0f2b5c] border border-blue-200">
                            <i class="fa-solid fa-building-user mr-1"></i> OFFLINE (LOKASI)
                        </span>
                    @endif
                </div>
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Status Verifikasi:</span>
                    @if($participant->isAttended() || $participant->isCompleted())
                        <span class="px-2.5 py-1 rounded text-xs font-bold bg-emerald-600 text-white">
                            <i class="fa-solid fa-check mr-1"></i> HADIR ({{ strtoupper($participant->attendance_mode ?? 'OFFLINE') }})
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                            BELUM DIVERIFIKASI
                        </span>
                    @endif
                </div>
            </div>

            <!-- Petunjuk Meja Registrasi / Absensi -->
            <div class="mt-5 p-3.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-600 flex items-start space-x-2">
                <i class="fa-solid fa-circle-info text-slate-400 text-sm mt-0.5 shrink-0"></i>
                <div class="leading-relaxed">
                    @if(($participant->attendance_mode ?? 'offline') === 'online')
                        <strong>Petunjuk Peserta Online:</strong> Simpan <strong>Kode Tiket ({{ $participant->ticket_code }})</strong> dan Email Anda. Saat acara online berlangsung, scan QR Code yang ditampilkan oleh panitia di layar Zoom/Meet lalu masukkan Email & Kode Tiket Anda untuk mencatat kehadiran.
                    @else
                        <strong>Petunjuk di Lokasi Acara:</strong> Tunjukkan barcode ini kepada panitia di Meja Registrasi (Auditorium MNC University). Setelah barcode di-scan, status Anda otomatis berubah menjadi <strong>Selesai</strong> dan stiker ID Card resmi Anda akan langsung dicetak.
                    @endif
                </div>
            </div>
        </div>

        <!-- Footer host image -->
        <div class="border-t border-slate-200 bg-[#f7a81b]">
            <img src="{{ asset('images/badge_footer.png') }}" alt="Host Footer" class="w-full h-auto object-cover block">
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-5 flex gap-3">
        <button type="button" onclick="window.print()" class="flex-1 py-2.5 px-4 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-semibold text-xs sm:text-sm transition flex items-center justify-center cursor-pointer shadow-xs">
            <i class="fa-solid fa-print mr-2"></i> Cetak / Simpan PDF
        </button>
        <a href="{{ route('public.register', $event->slug) }}" class="py-2.5 px-4 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold text-xs sm:text-sm transition flex items-center justify-center">
            <i class="fa-solid fa-user-plus mr-1.5"></i> Daftar Lagi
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
                width: 150,
                height: 150,
                colorDark : "#0f172a",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.H
            });
        }
    });
</script>
@endpush
