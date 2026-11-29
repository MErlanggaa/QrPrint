<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SNMIP 2026 - Seminar Nasional Manajemen Industri & Rantai Pasok')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            navy: '#0f2b5c',
                            blue: '#1b4d89',
                            gold: '#f59e0b',
                            darkGold: '#d97706',
                            green: '#15803d',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- QRCode.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <!-- JsBarcode -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <!-- HTML5 QR Code Scanner -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f8fafc] text-slate-800 min-h-screen flex flex-col antialiased">

    <!-- Clean Top Navigation -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex justify-between h-16 items-center">
                <!-- Brand / Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg bg-[#0f2b5c] text-white flex items-center justify-center font-bold text-lg">
                        <i class="fa-solid fa-gear text-amber-400"></i>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="font-extrabold text-base text-slate-900 tracking-tight">SNMIP 2026</span>
                            <span class="text-[10px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded font-semibold border border-slate-200">Seminar Nasional</span>
                        </div>
                        <span class="text-[11px] text-slate-500 font-medium block">Politeknik APP Jakarta &bull; MNC University</span>
                    </div>
                </a>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-1 text-sm font-medium">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('home') || request()->routeIs('public.register') ? 'text-[#0f2b5c] font-bold bg-slate-100' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        Formulir Registrasi
                    </a>
                    <a href="{{ route('public.ticket.search') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('public.ticket.search') ? 'text-[#0f2b5c] font-bold bg-slate-100' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        Cari Tiket / Barcode
                    </a>

                    @auth
                        <span class="h-4 w-px bg-slate-200 mx-2"></span>
                        <a href="{{ route('panitia.scan-venue') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-500 hover:bg-amber-600 text-slate-950 transition flex items-center">
                            <i class="fa-solid fa-barcode mr-1.5"></i> Scanner Barcode
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-[#0f2b5c] hover:bg-[#1b4d89] text-white transition flex items-center ml-1">
                            <i class="fa-solid fa-gauge mr-1.5"></i> Admin
                        </a>
                    @else
                        <span class="h-4 w-px bg-slate-200 mx-2"></span>
                        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-900 transition flex items-center">
                            <i class="fa-solid fa-lock mr-1.5 text-slate-400"></i> Panitia Login
                        </a>
                    @endauth
                </div>

                <!-- Mobile menu toggle -->
                <div class="flex items-center md:hidden">
                    <button type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="p-2 text-slate-600 hover:text-slate-900">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile dropdown -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 text-sm font-medium">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-slate-800 hover:bg-slate-50 font-semibold">Formulir Registrasi</a>
            <a href="{{ route('public.ticket.search') }}" class="block px-3 py-2 rounded-lg text-slate-800 hover:bg-slate-50">Cari Tiket / Barcode</a>
            @auth
                <a href="{{ route('panitia.scan-venue') }}" class="block px-3 py-2 rounded-lg font-bold text-amber-900 bg-amber-50">Scanner Barcode Meja Registrasi</a>
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg font-bold text-white bg-[#0f2b5c]">Panel Admin</a>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-slate-500 hover:bg-slate-50">Panitia Login</a>
            @endauth
        </div>
    </nav>

    <!-- Global Alerts -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 pt-4 w-full">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3 rounded-xl mb-4 flex items-center text-sm shadow-xs">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base mr-3 shrink-0"></i>
                <div class="font-medium">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3 rounded-xl mb-4 flex items-center text-sm shadow-xs">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-base mr-3 shrink-0"></i>
                <div class="font-medium">{{ session('error') }}</div>
            </div>
        @endif

        @if(session('info'))
            <div class="bg-blue-50 border border-blue-300 text-blue-900 px-4 py-3 rounded-xl mb-4 flex items-center text-sm shadow-xs">
                <i class="fa-solid fa-circle-info text-blue-600 text-base mr-3 shrink-0"></i>
                <div class="font-medium">{{ session('info') }}</div>
            </div>
        @endif
    </div>

    <!-- Main Content Body -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Professional Institution Footer -->
    <footer class="bg-white border-t border-slate-200 mt-16 py-8 text-xs text-slate-500">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 text-center sm:text-left">
                <div>
                    <div class="font-bold text-slate-800 text-sm">SNMIP 2026 &bull; Seminar Nasional Manajemen Industri dan Rantai Pasok</div>
                    <div class="text-slate-500 text-xs mt-0.5">Politeknik APP Jakarta &bull; MNC University &bull; MNP &bull; UNIBI</div>
                </div>
                <div class="text-[11px] text-slate-400">
                    Sistem Registrasi & Verifikasi Barcode Tiket &copy; 2026 &bull; Developed by <span class="font-semibold text-slate-600">muhammaderlanggaputraw</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
