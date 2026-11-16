<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Registrasi & Check-in QR Event')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- QRCode.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <!-- JsBarcode -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <!-- HTML5 QR Code Scanner -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased">

    <!-- Top Navigation -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-md shadow-blue-500/20">
                            <i class="fa-solid fa-qrcode text-lg"></i>
                        </div>
                        <div>
                            <span class="font-bold text-lg text-slate-900 tracking-tight block leading-tight">EventQRr</span>
                            <span class="text-[11px] text-slate-500 font-medium">Registrasi & Print Barcode</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Nav Links -->
                <div class="hidden md:flex items-center space-x-2">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-calendar-days mr-1.5 text-blue-600"></i> Kegiatan
                    </a>
                    <a href="{{ route('public.ticket.search') }}" class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('public.ticket.search') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-ticket mr-1.5 text-indigo-600"></i> Cek Tiket
                    </a>

                    @auth
                        <div class="h-5 w-px bg-slate-200 mx-1"></div>
                        <a href="{{ route('panitia.scan-venue') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition flex items-center shadow-xs">
                            <i class="fa-solid fa-print mr-1.5 text-amber-600"></i> Gate 1: Check-in & Print
                        </a>
                        <a href="{{ route('panitia.scan-absensi') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 transition flex items-center shadow-xs">
                            <i class="fa-solid fa-barcode mr-1.5 text-emerald-600"></i> Gate 2: Absensi Sesi
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-slate-900 text-white hover:bg-slate-800 transition flex items-center shadow-sm ml-1">
                            <i class="fa-solid fa-gauge-high mr-1.5 text-blue-400"></i> Admin Panel
                        </a>
                    @else
                        <div class="h-5 w-px bg-slate-200 mx-1"></div>
                        <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                            <i class="fa-solid fa-arrow-right-to-bracket mr-1.5"></i> Login Panitia
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Toggle -->
                <div class="flex items-center md:hidden">
                    <button type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 pt-2 pb-4 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">
                <i class="fa-solid fa-calendar-days mr-2 text-blue-600"></i> Daftar Kegiatan
            </a>
            <a href="{{ route('public.ticket.search') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">
                <i class="fa-solid fa-ticket mr-2 text-indigo-600"></i> Cek & Unduh Tiket
            </a>
            @auth
                <div class="pt-2 border-t border-slate-100 my-1">
                    <span class="text-[10px] uppercase font-bold text-slate-400 px-3">Menu Panitia:</span>
                </div>
                <a href="{{ route('panitia.scan-venue') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-amber-700 bg-amber-50">
                    <i class="fa-solid fa-print mr-2"></i> Gate 1: Check-in & Print Barcode
                </a>
                <a href="{{ route('panitia.scan-absensi') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-emerald-700 bg-emerald-50">
                    <i class="fa-solid fa-barcode mr-2"></i> Gate 2: Absensi Dalam Venue
                </a>
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-blue-700 bg-blue-50">
                    <i class="fa-solid fa-gauge-high mr-2"></i> Admin Panel
                </a>
            @else
                <div class="pt-1 border-t border-slate-100 my-1"></div>
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">
                    <i class="fa-solid fa-arrow-right-to-bracket mr-2"></i> Login Panitia
                </a>
            @endauth
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="flex-grow">
        <!-- Flash Messages -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-4 flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-lg mr-3"></i>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl mb-4 flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg mr-3"></i>
                    <div class="text-sm font-medium">{{ session('error') }}</div>
                </div>
            @endif

            @if(session('info'))
                <div class="bg-sky-50 border border-sky-200 text-sky-800 px-4 py-3 rounded-xl mb-4 flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-info text-sky-500 text-lg mr-3"></i>
                    <div class="text-sm font-medium">{{ session('info') }}</div>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-16 py-6 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4">
            <p class="font-medium text-slate-600">&copy; {{ date('Y') }} EventQRr. Sistem Registrasi & Penukaran Tiket Otomatis Barcode Blueprint.</p>
            <p class="mt-1 text-slate-400">Gate 1: Scan QR & Auto-Print Barcode Thermal | Gate 2: Absensi Ruangan Venue</p>
        </div>
    </footer>

    <!-- Audio Beeper for Scanners -->
    <script>
        function playScanBeep(success = true) {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                
                if (success) {
                    osc.frequency.setValueAtTime(880, audioCtx.currentTime); // A5
                    gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
                    osc.start();
                    osc.stop(audioCtx.currentTime + 0.15);
                } else {
                    osc.frequency.setValueAtTime(220, audioCtx.currentTime); // Low buzz
                    gain.gain.setValueAtTime(0.2, audioCtx.currentTime);
                    osc.start();
                    osc.stop(audioCtx.currentTime + 0.35);
                }
            } catch (e) {
                console.warn('Audio feedback error', e);
            }
        }
    </script>
    @stack('scripts')
</body>
</html>

