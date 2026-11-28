@extends('layouts.admin')

@section('title', 'Desain Email & Pengaturan SMTP - ' . $event->title)
@section('page_title', 'Desain E-Tiket Email & Pengaturan SMTP')

@section('content')
<div class="space-y-6">

    <!-- Top Alert Messages -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-center space-x-2">
            <i class="fa-solid fa-circle-check text-emerald-600 text-base shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs flex items-center space-x-2">
            <i class="fa-solid fa-triangle-exclamation text-rose-600 text-base shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Main Two-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Form & SMTP Tester (7 cols) -->
        <div class="lg:col-span-7 space-y-6">

            <!-- 1. Email Content Customizer Form -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 flex items-center">
                            <i class="fa-solid fa-pen-nib text-[#0f2b5c] mr-2"></i> Kustomisasi Isi & Desain Email Barcode
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Atur subjek, teks sapaan, petunjuk kehadiran, dan warna email.</p>
                    </div>
                </div>

                <form action="{{ route('admin.events.email.update', $event) }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Subjek Email</label>
                        <input type="text" id="inputSubject" name="subject" value="{{ $template['subject'] }}" required
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c] font-medium">
                        <div class="text-[11px] text-slate-400 mt-1">Gunakan tag <code>{name}</code>, <code>{event}</code>, atau <code>{ticket_code}</code> untuk variabel dinamis.</div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Judul Header Email</label>
                            <input type="text" id="inputHeaderTitle" name="header_title" value="{{ $template['header_title'] }}" required
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c] font-bold">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Subjudul / Keterangan Event</label>
                            <input type="text" id="inputHeaderSubtitle" name="header_subtitle" value="{{ $template['header_subtitle'] }}"
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c]">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Keterangan Tanggal & Lokasi</label>
                        <input type="text" id="inputVenueInfo" name="venue_info" value="{{ $template['venue_info'] }}"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c]">
                    </div>

                    <!-- Colors -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3 bg-slate-50 border border-slate-200 rounded-lg">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Warna Utama (Header & Tombol)</label>
                            <div class="flex items-center space-x-2">
                                <input type="color" id="inputPrimaryColorPicker" value="{{ $template['primary_color'] }}" class="w-8 h-8 rounded border border-slate-300 cursor-pointer p-0">
                                <input type="text" id="inputPrimaryColor" name="primary_color" value="{{ $template['primary_color'] }}" required
                                    class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-mono text-xs uppercase">
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Warna Aksen (Teks Judul Header)</label>
                            <div class="flex items-center space-x-2">
                                <input type="color" id="inputAccentColorPicker" value="{{ $template['accent_color'] }}" class="w-8 h-8 rounded border border-slate-300 cursor-pointer p-0">
                                <input type="text" id="inputAccentColor" name="accent_color" value="{{ $template['accent_color'] }}" required
                                    class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-mono text-xs uppercase">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Salam Pembuka & Isi Pengantar</label>
                        <textarea id="inputGreeting" name="greeting_text" rows="3" required
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c] leading-relaxed">{{ $template['greeting_text'] }}</textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Petunjuk Kedatangan di Lokasi Acara</label>
                        <textarea id="inputInstructions" name="instructions" rows="3" required
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c] leading-relaxed">{{ $template['instructions'] }}</textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Catatan Kaki / Penyelenggara (Footer)</label>
                        <textarea id="inputFooter" name="footer_text" rows="2"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c]">{{ $template['footer_text'] }}</textarea>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-bold transition flex items-center shadow-xs">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Desain & Isi Email
                        </button>
                    </div>
                </form>
            </div>

            <!-- 2. SMTP Connection Status & Uji Coba Pengiriman -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 flex items-center">
                            <i class="fa-solid fa-server text-emerald-600 mr-2"></i> Status SMTP & Uji Coba Pengiriman
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Konfigurasi SMTP pengiriman email barcode e-tiket.</p>
                    </div>

                    @if(!empty($smtpConfig['host']) && $smtpConfig['host'] !== '127.0.0.1' && !empty($smtpConfig['username']))
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            <i class="fa-solid fa-check mr-1"></i> SMTP Terhubung
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i> Perlu Setting .env
                        </span>
                    @endif
                </div>

                <!-- SMTP Parameter Badges -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-[11px]">
                    <div class="p-2.5 bg-slate-50 rounded-lg border border-slate-200">
                        <span class="text-slate-400 block font-medium">MAIL_MAILER:</span>
                        <strong class="text-slate-800">{{ $smtpConfig['mailer'] ?? 'smtp' }}</strong>
                    </div>
                    <div class="p-2.5 bg-slate-50 rounded-lg border border-slate-200">
                        <span class="text-slate-400 block font-medium">MAIL_HOST:</span>
                        <strong class="text-slate-800">{{ $smtpConfig['host'] ?? '-' }}</strong>
                    </div>
                    <div class="p-2.5 bg-slate-50 rounded-lg border border-slate-200">
                        <span class="text-slate-400 block font-medium">MAIL_PORT:</span>
                        <strong class="text-slate-800">{{ $smtpConfig['port'] ?? '-' }} ({{ $smtpConfig['encryption'] ?? 'tls' }})</strong>
                    </div>
                    <div class="p-2.5 bg-slate-50 rounded-lg border border-slate-200">
                        <span class="text-slate-400 block font-medium">MAIL_USERNAME:</span>
                        <strong class="text-slate-800 truncate block">{{ $smtpConfig['username'] ?? '(Belum diset)' }}</strong>
                    </div>
                    <div class="p-2.5 bg-slate-50 rounded-lg border border-slate-200">
                        <span class="text-slate-400 block font-medium">PASSWORD:</span>
                        <strong class="{{ $smtpConfig['has_password'] ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ $smtpConfig['has_password'] ? '●●●●●●●● Terisi' : 'Kosong' }}
                        </strong>
                    </div>
                    <div class="p-2.5 bg-slate-50 rounded-lg border border-slate-200">
                        <span class="text-slate-400 block font-medium">FROM ADDRESS:</span>
                        <strong class="text-slate-800 truncate block">{{ $smtpConfig['from_address'] ?? '-' }}</strong>
                    </div>
                </div>

                <!-- Test Email Form -->
                <form action="{{ route('admin.events.email.test', $event) }}" method="POST" onsubmit="handleTestMailSubmit()" class="pt-2 space-y-2.5">
                    @csrf
                    <label class="block font-bold text-slate-700 text-xs">
                        <i class="fa-solid fa-paper-plane text-blue-600 mr-1"></i> Uji Coba Pengiriman Barcode E-Tiket ke Email Anda:
                    </label>
                    <div class="flex gap-2 text-xs">
                        <input type="email" name="test_email" required placeholder="Masukkan email Gmail Anda..."
                            class="flex-1 px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c]">
                        <button type="submit" id="testMailBtn" class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold transition flex items-center shrink-0 cursor-pointer">
                            <i class="fa-solid fa-envelope mr-1.5"></i> Kirim Email Uji Coba
                        </button>
                    </div>

                    <!-- Loading Bar -->
                    <div id="testMailLoading" class="hidden space-y-1.5 p-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-[11px] font-bold text-emerald-800">
                        <div class="flex items-center justify-between">
                            <span><i class="fa-solid fa-spinner fa-spin mr-1.5"></i> Menghubungkan ke smtp.gmail.com & mengirim email...</span>
                            <span class="animate-pulse">Mohon Tunggu</span>
                        </div>
                        <div class="w-full bg-emerald-200 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-emerald-600 h-1.5 rounded-full animate-pulse w-full"></div>
                        </div>
                    </div>
                </form>

                <script>
                    function handleTestMailSubmit() {
                        document.getElementById('testMailLoading').classList.remove('hidden');
                        const btn = document.getElementById('testMailBtn');
                        btn.disabled = true;
                        btn.classList.add('opacity-75', 'cursor-not-allowed');
                        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1.5"></i> Mengirim...';
                    }
                </script>

                <!-- Panduan Singkat SMTP -->
                <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <strong class="text-slate-800 flex items-center"><i class="fa-solid fa-info-circle text-blue-600 mr-1.5"></i> Cara Menghubungkan Gmail SMTP di File .env:</strong>
                    <div>1. Buka file <code>.env</code> di root folder proyek aplikasi.</div>
                    <div>2. Pastikan baris email diisi seperti ini:
                        <pre class="mt-1 p-2 bg-slate-900 text-amber-300 rounded text-[11px] font-mono overflow-x-auto">MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=emailpanitia@gmail.com
MAIL_PASSWORD=xxxx-xxxx-xxxx-xxxx  # Gunakan 16-digit Google App Password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=emailpanitia@gmail.com
MAIL_FROM_NAME="Panitia SNMIP 2026"</pre>
                    </div>
                    <div>3. <em>Tips Gmail App Password:</em> Buka akun Google &rarr; Keamanan &rarr; Verifikasi 2 Langkah &rarr; Buat <strong>Sandi Aplikasi (App Password)</strong>.</div>
                </div>
            </div>

        </div>

        <!-- Right Column: Live Interactive Email Preview (5 cols) -->
        <div class="lg:col-span-5">
            <div class="sticky top-6 bg-white rounded-xl border border-slate-200 p-5 shadow-2xs space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wide flex items-center">
                        <i class="fa-solid fa-eye text-blue-600 mr-1.5"></i> Live Preview Email Tamu
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-mono">
                        Inbox View
                    </span>
                </div>

                <!-- Email Simulation Container -->
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-100 p-3 shadow-inner">
                    <div class="bg-white rounded-lg border border-slate-300 overflow-hidden shadow-xs text-left text-xs">
                        <!-- Official Header Artwork (Same as Registration Page) -->
                        <div class="border-b border-slate-200 bg-[#f9b233]">
                            <img src="{{ asset('images/badge_header.png') }}" alt="SNMIP 2026 Header Banner" class="w-full h-auto block object-cover">
                        </div>

                        <!-- Sub-Header Bar (Title & Venue) -->
                        <div id="prevHeader" class="py-2.5 px-4 text-center text-white" style="background-color: {{ $template['primary_color'] }};">
                            <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider" style="background-color: {{ $template['accent_color'] }}; color: #0f172a;">
                                E-Tiket & Barcode Resmi Kehadiran
                            </span>
                            <div id="prevHeaderSubtitle" class="text-xs font-bold text-white mt-1">
                                {{ $template['header_subtitle'] ?: 'Seminar Nasional Manajemen Industri dan Rantai Pasok' }}
                            </div>
                            <div id="prevVenueInfo" class="text-[10px] text-slate-300 mt-0.5">
                                {{ $template['venue_info'] ?: '3 DESEMBER 2026 • AUDITORIUM MNC UNIVERSITY' }}
                            </div>
                        </div>

                        <!-- Simulated Body -->
                        <div class="p-4 space-y-3 text-slate-700">
                            <div id="prevGreeting" class="text-[11px] leading-relaxed">
                                {!! nl2br(e(str_replace('{name}', 'MUHAMMAD REZKI', $template['greeting_text']))) !!}
                            </div>

                            <!-- Simulated QR Card -->
                            <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg text-center">
                                <div class="w-24 h-24 bg-white border border-slate-300 mx-auto flex items-center justify-center text-slate-800 text-3xl font-mono shadow-xs">
                                    <i class="fa-solid fa-qrcode"></i>
                                </div>
                                <div id="prevTicketCode" class="font-mono font-black text-xs mt-2" style="color: {{ $template['primary_color'] }};">
                                    TKT-SNMIP-TEST01
                                </div>
                                <div class="font-mono text-[10px] text-slate-400">Barcode: 20261203</div>
                            </div>

                            <!-- Simulated Details -->
                            <div class="border-t border-b border-slate-100 py-1.5 text-[11px] space-y-1">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Nama:</span>
                                    <span class="font-bold text-slate-800">MUHAMMAD REZKI</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Kampus:</span>
                                    <span class="font-bold text-slate-800">MNC UNIVERSITY</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Role:</span>
                                    <span class="font-bold text-slate-800">PESERTA</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Fasilitas:</span>
                                    <span class="font-bold text-emerald-700">🎁 Berhak Merchandise</span>
                                </div>
                            </div>

                            <!-- Simulated Instructions -->
                            <div class="p-2.5 rounded bg-emerald-50 border-l-2 border-emerald-600 text-[10px] text-emerald-900 leading-relaxed">
                                <strong>Petunjuk di Lokasi:</strong><br>
                                <span id="prevInstructions">{!! nl2br(e($template['instructions'])) !!}</span>
                            </div>

                            <!-- Simulated Button -->
                            <div id="prevActionBtn" class="text-center py-2 px-3 rounded text-white font-bold text-xs shadow-xs" style="background-color: {{ $template['primary_color'] }};">
                                Buka E-Tiket di Browser
                            </div>
                        </div>

                        <!-- Official Footer Artwork (Same as ID Card) -->
                        <div class="border-t border-slate-200 bg-[#f7a81b]">
                            <img src="{{ asset('images/badge_footer.png') }}" alt="Host & Co-Host Logos" class="w-full h-auto block object-cover">
                        </div>

                        <!-- Simulated Footer Text -->
                        <div id="prevFooter" class="p-3 bg-slate-50 border-t border-slate-100 text-center text-[10px] text-slate-500 leading-tight">
                            {!! nl2br(e($template['footer_text'])) !!}
                        </div>
                    </div>
                </div>

                <div class="text-[11px] text-slate-500 text-center italic">
                    Perubahan teks dan warna di samping langsung tercermin pada pratinjau ini secara real-time.
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const primaryPicker = document.getElementById('inputPrimaryColorPicker');
        const primaryText = document.getElementById('inputPrimaryColor');
        const accentPicker = document.getElementById('inputAccentColorPicker');
        const accentText = document.getElementById('inputAccentColor');

        const headerTitleInput = document.getElementById('inputHeaderTitle');
        const headerSubtitleInput = document.getElementById('inputHeaderSubtitle');
        const venueInfoInput = document.getElementById('inputVenueInfo');
        const greetingInput = document.getElementById('inputGreeting');
        const instructionsInput = document.getElementById('inputInstructions');
        const footerInput = document.getElementById('inputFooter');

        // Color sync
        primaryPicker.addEventListener('input', function() {
            primaryText.value = this.value;
            updateColors();
        });
        primaryText.addEventListener('input', function() {
            primaryPicker.value = this.value;
            updateColors();
        });

        accentPicker.addEventListener('input', function() {
            accentText.value = this.value;
            updateColors();
        });
        accentText.addEventListener('input', function() {
            accentPicker.value = this.value;
            updateColors();
        });

        function updateColors() {
            const pColor = primaryText.value;
            const aColor = accentText.value;
            document.getElementById('prevHeader').style.backgroundColor = pColor;
            document.getElementById('prevActionBtn').style.backgroundColor = pColor;
            document.getElementById('prevTicketCode').style.color = pColor;
            document.getElementById('prevHeaderTitle').style.color = aColor;
        }

        // Live text sync
        headerTitleInput.addEventListener('input', function() {
            document.getElementById('prevHeaderTitle').textContent = this.value || 'SNMIP 2026';
        });

        headerSubtitleInput.addEventListener('input', function() {
            document.getElementById('prevHeaderSubtitle').textContent = this.value;
        });

        venueInfoInput.addEventListener('input', function() {
            document.getElementById('prevVenueInfo').textContent = this.value;
        });

        greetingInput.addEventListener('input', function() {
            const val = this.value.replace(/{name}/g, 'MUHAMMAD REZKI');
            document.getElementById('prevGreeting').innerHTML = val.replace(/\n/g, '<br>');
        });

        instructionsInput.addEventListener('input', function() {
            document.getElementById('prevInstructions').innerHTML = this.value.replace(/\n/g, '<br>');
        });

        footerInput.addEventListener('input', function() {
            document.getElementById('prevFooter').innerHTML = this.value.replace(/\n/g, '<br>');
        });
    });
</script>
@endpush
