@extends('layouts.admin')

@section('title', 'QR Absensi Online - ' . $event->title)
@section('page_title', 'QR Absensi Online (Peserta Scan QR Panitia)')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-center space-x-2">
            <i class="fa-solid fa-circle-check text-emerald-600 text-base shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left: Big QR Code Display for Screen Share -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs flex flex-col items-center text-center">
            <div class="mb-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $event->online_checkin_active ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-rose-100 text-rose-800 border border-rose-300' }}">
                    <span class="w-2 h-2 rounded-full mr-2 {{ $event->online_checkin_active ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></span>
                    {{ $event->online_checkin_active ? 'Absensi Online SEDANG DIBUKA' : 'Absensi Online SEDANG DITUTUP' }}
                </span>
            </div>

            <h2 class="text-lg sm:text-xl font-black text-slate-900">{{ $event->title }}</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-md">
                Tampilkan QR Code ini di layar Zoom / Google Meet. Peserta Online cukup scan menggunakan kamera HP / Google Lens untuk mencatat kehadiran.
            </p>

            <!-- QR Code Container -->
            <div class="my-6 p-5 bg-white rounded-2xl border-2 {{ $event->online_checkin_active ? 'border-emerald-500 shadow-md' : 'border-slate-200 opacity-60' }} relative">
                <div id="onlineQrCode" class="flex items-center justify-center"></div>
                @if(!$event->online_checkin_active)
                    <div class="mt-3 text-xs font-bold text-rose-600">
                        <i class="fa-solid fa-lock mr-1"></i> Aktifkan absensi di panel kanan sebelum dibagikan
                    </div>
                @endif
            </div>

            <!-- Copyable Direct Link -->
            <div class="w-full max-w-lg">
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5 text-left">
                    Link Absensi Online (Bisa dibagikan di Chat Zoom / Meet)
                </label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="text" id="checkinUrlInput" value="{{ $checkinUrl }}" readonly
                        class="flex-1 px-3 py-2 rounded-lg border border-slate-300 bg-slate-50 text-xs font-mono text-slate-700 focus:outline-none">
                    <button type="button" onclick="copyCheckinLink()" id="copyBtn"
                        class="px-4 py-2 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white text-xs font-bold transition shrink-0 cursor-pointer flex items-center justify-center">
                        <i class="fa-solid fa-copy mr-1.5"></i> Salin Link
                    </button>
                </div>
            </div>
        </div>

        <!-- Right: Controls & Live Stats -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Control Panel -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center border-b border-slate-100 pb-3">
                    <i class="fa-solid fa-sliders text-[#0f2b5c] mr-2"></i> Kontrol Keamanan Panitia
                </h3>

                <form action="{{ route('panitia.qr-online.toggle', $event) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full py-3 px-4 rounded-xl font-bold text-xs sm:text-sm transition flex items-center justify-center cursor-pointer shadow-xs {{ $event->online_checkin_active ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}">
                        @if($event->online_checkin_active)
                            <i class="fa-solid fa-circle-stop mr-2"></i> Tutup Absensi Online Sekarang
                        @else
                            <i class="fa-solid fa-circle-play mr-2"></i> Buka Absensi Online Sekarang
                        @endif
                    </button>
                </form>

                <form action="{{ route('panitia.qr-online.regenerate', $event) }}" method="POST"
                    onsubmit="return confirm('Acak ulang QR Code? QR dan link lama tidak akan bisa dipakai lagi.');">
                    @csrf
                    <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center justify-center cursor-pointer border border-slate-200">
                        <i class="fa-solid fa-arrows-rotate mr-2"></i> Acak Ulang QR & Token Baru
                    </button>
                </form>

                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1.5">
                    <div class="font-bold flex items-center">
                        <i class="fa-solid fa-shield-halved mr-1.5 text-amber-600"></i> Proteksi Anti Titip Absen Aktif:
                    </div>
                    <ul class="list-disc pl-4 space-y-1 text-[11px] leading-relaxed">
                        <li>Peserta wajib memasukkan <strong>Email + Kode Tiket (`TKT-...`)</strong> yang dikirim ke email masing-masing.</li>
                        <li><strong>1 Perangkat = 1 Absen:</strong> Setelah berhasil absen, browser/HP peserta dikunci dan tidak bisa mengabsenkan nama teman lain.</li>
                        <li>QR Code hanya berlaku saat status <strong>SEDANG DIBUKA</strong>.</li>
                    </ul>
                </div>
            </div>

            <!-- Live Stats -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center">
                        <i class="fa-solid fa-chart-simple text-emerald-600 mr-2"></i> Statistik Peserta Online
                    </h3>
                    <button type="button" onclick="window.location.reload()" class="text-[11px] text-blue-600 hover:underline font-bold cursor-pointer">
                        <i class="fa-solid fa-rotate-right mr-1"></i> Refresh
                    </button>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                        <div class="text-2xl font-black text-slate-900">{{ $totalOnlineRegistered }}</div>
                        <div class="text-[11px] font-bold text-slate-500 mt-1">Terdaftar Online</div>
                    </div>
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-center">
                        <div class="text-2xl font-black text-emerald-700">{{ $totalOnlineAttended }}</div>
                        <div class="text-[11px] font-bold text-emerald-700 mt-1">Sudah Absen Online</div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('onlineQrCode');
        if (container) {
            new QRCode(container, {
                text: @json($checkinUrl),
                width: 260,
                height: 260,
                colorDark: "#0f172a",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        }
    });

    function copyCheckinLink() {
        const input = document.getElementById('checkinUrlInput');
        input.select();
        input.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(input.value).then(() => {
            const btn = document.getElementById('copyBtn');
            btn.innerHTML = '<i class="fa-solid fa-check mr-1.5"></i> Tersalin!';
            btn.classList.replace('bg-[#0f2b5c]', 'bg-emerald-600');
            setTimeout(() => {
                btn.innerHTML = '<i class="fa-solid fa-copy mr-1.5"></i> Salin Link';
                btn.classList.replace('bg-emerald-600', 'bg-[#0f2b5c]');
            }, 2000);
        });
    }
</script>
@endpush
