@extends('layouts.app')

@section('title', 'Absensi Online - ' . $event->title)

@section('content')
<div class="max-w-lg mx-auto px-4 sm:px-6 py-8">

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Official Banner -->
        <div class="border-b border-slate-200 bg-[#f9b233]">
            <img src="{{ asset('images/badge_header.png') }}" alt="{{ $event->title }}" class="w-full h-auto object-cover block">
        </div>

        <div class="p-6 sm:p-8">
            <div class="text-center mb-6">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200 mb-2">
                    <i class="fa-solid fa-laptop mr-1.5"></i> Absensi Kehadiran Online
                </span>
                <h1 class="text-lg sm:text-xl font-black text-slate-900">{{ $event->title }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Isi data kehadiran online Anda di bawah ini dengan lengkap.
                </p>
            </div>

            @if(session('error'))
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs flex items-start space-x-2">
                    <i class="fa-solid fa-triangle-exclamation text-rose-600 text-sm mt-0.5 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-start space-x-2">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(!$isTokenValid)
                <!-- Invalid QR Token -->
                <div class="p-6 rounded-xl bg-rose-50 border border-rose-200 text-center space-y-2">
                    <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto text-xl">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <h2 class="text-sm font-bold text-rose-900">QR Code Tidak Valid / Kedaluwarsa</h2>
                    <p class="text-xs text-rose-700 leading-relaxed">
                        Link atau QR Code absensi ini sudah tidak berlaku. Silakan scan ulang QR Code terbaru yang ditampilkan oleh panitia di layar Zoom/Meet.
                    </p>
                </div>

            @elseif(!$event->online_checkin_active)
                <!-- Online Check-in Closed -->
                <div class="p-6 rounded-xl bg-amber-50 border border-amber-200 text-center space-y-2">
                    <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center mx-auto text-xl">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h2 class="text-sm font-bold text-amber-900">Absensi Online Belum Dibuka / Sudah Ditutup</h2>
                    <p class="text-xs text-amber-800 leading-relaxed">
                        Panitia belum membuka atau sudah menutup sesi absensi online saat ini. Mohon tunggu instruksi dari panitia di ruang Zoom/Meet.
                    </p>
                </div>

            @elseif($lockedParticipant)
                <!-- Device Locked: Already Checked In -->
                <div class="p-5 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-center space-y-3">
                    <div class="w-14 h-14 rounded-full bg-emerald-600 text-white flex items-center justify-center mx-auto text-2xl shadow-sm">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Kehadiran Online Tercatat</span>
                        <h2 class="text-lg font-black text-slate-900 uppercase mt-0.5">{{ $lockedParticipant->name }}</h2>
                        <p class="text-xs font-mono font-bold text-emerald-800 mt-1">{{ $lockedParticipant->ticket_code }}</p>
                    </div>
                    <div class="pt-3 border-t border-emerald-200 text-xs text-emerald-900 space-y-1">
                        <div><strong>Email:</strong> {{ $lockedParticipant->email ?? '-' }}</div>
                        <div><strong>Asal:</strong> {{ $lockedParticipant->campus ?? '-' }}</div>
                        <div><strong>Breakout Room:</strong> {{ $lockedParticipant->breakout_room ?? '-' }}</div>
                        <div><strong>Nomor Artikel:</strong> {{ $lockedParticipant->article_number ?? '-' }}</div>
                        <div><strong>Waktu Absen:</strong> {{ $lockedParticipant->attended_at?->translatedFormat('d F Y, H:i:s') ?? now()->translatedFormat('d F Y, H:i:s') }} WIB</div>
                    </div>
                    <div class="p-2.5 rounded-lg bg-white/80 border border-emerald-200 text-[11px] text-emerald-800 font-medium">
                        <i class="fa-solid fa-lock mr-1"></i> Perangkat ini terkunci untuk 1 peserta (anti titip absen).
                    </div>
                </div>

            @else
                <!-- Active Check-in Form -->
                <div id="localLockNotice" class="hidden p-5 rounded-2xl bg-amber-50 border border-amber-300 text-center space-y-2">
                    <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center mx-auto text-xl">
                        <i class="fa-solid fa-mobile-screen"></i>
                    </div>
                    <h2 class="text-sm font-bold text-amber-900">Perangkat Ini Sudah Melakukan Absensi</h2>
                    <p class="text-xs text-amber-800 leading-relaxed">
                        Sistem mendeteksi perangkat ini sudah digunakan untuk absen online atas kode tiket <strong id="localLockedCode"></strong>. Satu perangkat hanya dapat digunakan untuk 1 peserta.
                    </p>
                </div>

                <form id="onlineCheckinForm" action="{{ route('public.online-checkin.store', $event->slug) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            placeholder="Contoh: Cahaya"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-[#0f2b5c] focus:ring-1 focus:ring-[#0f2b5c] text-sm text-slate-900 focus:outline-none">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                            Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            placeholder="nama@gmail.com"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-[#0f2b5c] focus:ring-1 focus:ring-[#0f2b5c] text-sm text-slate-900 focus:outline-none">
                    </div>

                    <div>
                        <label for="campus" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                            Asal Kampus / Instansi <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="campus" id="campus" value="{{ old('campus') }}" required
                            placeholder="Contoh: MNC University"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-[#0f2b5c] focus:ring-1 focus:ring-[#0f2b5c] text-sm text-slate-900 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="breakout_room" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                Breakout Room <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="breakout_room" id="breakout_room" value="{{ old('breakout_room') }}" required
                                placeholder="Contoh: Cahaya / Room 1"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-[#0f2b5c] focus:ring-1 focus:ring-[#0f2b5c] text-sm text-slate-900 focus:outline-none">
                        </div>

                        <div>
                            <label for="article_number" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                Nomor Artikel <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="article_number" id="article_number" value="{{ old('article_number') }}" required
                                placeholder="Contoh: 20"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-[#0f2b5c] focus:ring-1 focus:ring-[#0f2b5c] text-sm text-slate-900 focus:outline-none">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition cursor-pointer shadow-sm flex items-center justify-center">
                        <i class="fa-solid fa-check-to-slot mr-2"></i> Konfirmasi Hadir Online
                    </button>

                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-[11px] text-slate-600 flex items-start space-x-2">
                        <i class="fa-solid fa-shield-halved text-slate-400 mt-0.5 shrink-0"></i>
                        <span>
                            <strong>Keamanan:</strong> 1 perangkat hanya dapat melakukan 1 kali absensi online.
                        </span>
                    </div>
                </form>
            @endif
        </div>

        <!-- Footer host image -->
        <div class="border-t border-slate-200 bg-[#f7a81b]">
            <img src="{{ asset('images/badge_footer.png') }}" alt="Host Footer" class="w-full h-auto object-cover block">
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const storageKey = 'snmip_online_checkin_event_{{ $event->id }}';

        @if($lockedParticipant)
            try {
                localStorage.setItem(storageKey, @json($lockedParticipant->ticket_code));
            } catch (e) {}
        @else
            try {
                const savedTicket = localStorage.getItem(storageKey);
                const form = document.getElementById('onlineCheckinForm');
                const notice = document.getElementById('localLockNotice');
                if (savedTicket && form && notice) {
                    form.classList.add('hidden');
                    notice.classList.remove('hidden');
                    document.getElementById('localLockedCode').textContent = savedTicket;
                }
            } catch (e) {}
        @endif
    });
</script>
@endpush
