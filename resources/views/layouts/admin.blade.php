<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin SNMIP 2026') - SNMIP 2026</title>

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
    <!-- JsBarcode -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col md:flex-row">

    @php
        $activeEvent = \App\Models\Event::where('is_active', true)->first() ?? \App\Models\Event::first();
    @endphp

    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-200 flex flex-col shrink-0 border-r border-slate-800">
        <!-- Brand Header -->
        <div class="h-16 px-6 flex items-center justify-between border-b border-slate-800">
            <div class="flex items-center space-x-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-amber-500 to-orange-600 flex items-center justify-center text-white font-bold shadow-md">
                    <i class="fa-solid fa-gear text-base"></i>
                </div>
                <div>
                    <span class="font-black text-white tracking-tight block text-sm">SNMIP 2026</span>
                    <span class="text-[10px] text-amber-400 font-bold uppercase">Admin Management</span>
                </div>
            </div>
            <!-- Mobile Toggle -->
            <button class="md:hidden text-slate-400 hover:text-white" onclick="document.getElementById('adminSidebarLinks').classList.toggle('hidden')">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <div id="adminSidebarLinks" class="hidden md:flex flex-col flex-1 p-4 space-y-1.5 overflow-y-auto">
            <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold px-3 py-1">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-slate-950 shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-gauge-high w-5 text-center mr-3 text-sm {{ request()->routeIs('admin.dashboard') ? 'text-slate-950' : 'text-amber-400' }}"></i>
                Dashboard Utama
            </a>

            @if($activeEvent)
                <a href="{{ route('admin.events.participants.index', $activeEvent) }}" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.events.participants.*') ? 'bg-amber-500 text-slate-950 shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-users w-5 text-center mr-3 text-sm {{ request()->routeIs('admin.events.participants.*') ? 'text-slate-950' : 'text-blue-400' }}"></i>
                    Data Tamu & Peserta
                </a>

                <a href="{{ route('admin.events.badge.designer', $activeEvent) }}" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.events.badge.*') ? 'bg-amber-500 text-slate-950 shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-id-badge w-5 text-center mr-3 text-sm {{ request()->routeIs('admin.events.badge.*') ? 'text-slate-950' : 'text-emerald-400' }}"></i>
                    Desain Stiker (80x40mm)
                </a>

                <a href="{{ route('admin.events.email.edit', $activeEvent) }}" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.events.email.*') ? 'bg-amber-500 text-slate-950 shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-envelope-open-text w-5 text-center mr-3 text-sm {{ request()->routeIs('admin.events.email.*') ? 'text-slate-950' : 'text-rose-400' }}"></i>
                    Desain Email & SMTP
                </a>
            @endif

            <div class="pt-3 text-[10px] uppercase tracking-wider text-slate-400 font-bold px-3 py-1">Area Scanner Meja Registrasi</div>

            <a href="{{ route('panitia.scan-venue') }}" target="_blank" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-bold text-amber-300 hover:bg-slate-800 hover:text-amber-200 transition">
                <i class="fa-solid fa-barcode w-5 text-center mr-3 text-sm text-amber-400"></i>
                Scanner Barcode & Cetak
                <i class="fa-solid fa-arrow-up-right-from-square ml-auto text-xs text-slate-500"></i>
            </a>

            <a href="{{ route('panitia.qr-online') }}" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('panitia.qr-online') ? 'bg-amber-500 text-slate-950 shadow-sm' : 'text-emerald-300 hover:bg-slate-800 hover:text-emerald-200' }}">
                <i class="fa-solid fa-qrcode w-5 text-center mr-3 text-sm {{ request()->routeIs('panitia.qr-online') ? 'text-slate-950' : 'text-emerald-400' }}"></i>
                QR Absensi Online
            </a>

            <div class="pt-3 text-[10px] uppercase tracking-wider text-slate-400 font-bold px-3 py-1">Akses Publik</div>

            <a href="{{ route('home') }}" target="_blank" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-bold text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-globe w-5 text-center mr-3 text-sm text-sky-400"></i>
                Buka Formulir Pendaftaran
                <i class="fa-solid fa-arrow-up-right-from-square ml-auto text-xs text-slate-500"></i>
            </a>

            <!-- User Info & Logout -->
            <div class="mt-auto pt-6 border-t border-slate-800">
                <div class="px-3 py-2 flex items-center space-x-3 mb-2">
                    <div class="w-9 h-9 rounded-full bg-slate-700 flex items-center justify-center text-sm font-bold text-amber-400">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                        <p class="text-[10px] text-slate-400 truncate">{{ auth()->user()->email ?? 'admin@gmail.com' }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-3 py-2 rounded-xl text-xs font-bold text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center mr-3 text-sm"></i>
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- Top bar -->
        <header class="min-h-16 py-3 bg-white border-b border-slate-200 px-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 shadow-xs sticky top-0 z-30">
            <div class="flex items-center space-x-3 min-w-0">
                <h1 class="text-sm sm:text-base font-black text-slate-900 tracking-tight truncate">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @yield('top_actions')
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-3 sm:px-6 pt-3 sm:pt-4">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl mb-4 flex items-center shadow-xs">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-lg mr-3 shrink-0"></i>
                    <div class="text-xs font-bold">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl mb-4 flex items-center shadow-xs">
                    <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg mr-3 shrink-0"></i>
                    <div class="text-xs font-bold">{{ session('error') }}</div>
                </div>
            @endif
        </div>

        <main class="p-3 sm:p-6 flex-1">
            @yield('content')
        </main>

        <footer class="mt-auto px-4 sm:px-6 py-4 border-t border-slate-200 bg-white text-center sm:text-right text-[11px] text-slate-400">
            SNMIP 2026 &copy; Developed by <span class="font-semibold text-slate-600">muhammaderlanggaputraw</span>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
