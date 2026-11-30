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
    <aside class="w-full md:w-60 flex flex-col shrink-0" style="background: linear-gradient(180deg, #0a1f42 0%, #0f2b5c 60%, #0d2550 100%);">
        <!-- Brand Header -->
        <div class="h-16 px-5 flex items-center justify-between border-b border-white/10">
            <div class="flex items-center space-x-2.5">
                <div class="flex flex-col">
                    <span class="font-black text-white tracking-tight text-sm leading-tight">SNMIP <span class="text-amber-400">2026</span></span>
                    <span class="text-[10px] text-blue-300/70 font-semibold uppercase tracking-widest">Admin Management</span>
                </div>
            </div>
            <!-- Mobile Toggle -->
            <button class="md:hidden text-white/60 hover:text-white" onclick="document.getElementById('adminSidebarLinks').classList.toggle('hidden')">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <div id="adminSidebarLinks" class="hidden md:flex flex-col flex-1 p-3 space-y-0.5 overflow-y-auto">
            <div class="text-[10px] uppercase tracking-wider text-blue-300/50 font-bold px-3 py-2 mt-1">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/8 hover:text-white' }}">
                <i class="fa-solid fa-gauge-high w-4 text-center mr-3 text-sm {{ request()->routeIs('admin.dashboard') ? 'text-amber-400' : 'text-blue-300/60' }}"></i>
                Dashboard Utama
                @if(request()->routeIs('admin.dashboard'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                @endif
            </a>

            @if($activeEvent)
                <a href="{{ route('admin.events.participants.index', $activeEvent) }}" class="flex items-center px-3 py-2.5 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.events.participants.*') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/8 hover:text-white' }}">
                    <i class="fa-solid fa-users w-4 text-center mr-3 text-sm {{ request()->routeIs('admin.events.participants.*') ? 'text-amber-400' : 'text-blue-300/60' }}"></i>
                    Data Tamu & Peserta
                    @if(request()->routeIs('admin.events.participants.*'))
                        <span class="ml-auto w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    @endif
                </a>

                <a href="{{ route('admin.events.badge.designer', $activeEvent) }}" class="flex items-center px-3 py-2.5 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.events.badge.*') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/8 hover:text-white' }}">
                    <i class="fa-solid fa-id-badge w-4 text-center mr-3 text-sm {{ request()->routeIs('admin.events.badge.*') ? 'text-amber-400' : 'text-blue-300/60' }}"></i>
                    Desain Stiker (80x40mm)
                    @if(request()->routeIs('admin.events.badge.*'))
                        <span class="ml-auto w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    @endif
                </a>

                <a href="{{ route('admin.events.email.edit', $activeEvent) }}" class="flex items-center px-3 py-2.5 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.events.email.*') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/8 hover:text-white' }}">
                    <i class="fa-solid fa-envelope-open-text w-4 text-center mr-3 text-sm {{ request()->routeIs('admin.events.email.*') ? 'text-amber-400' : 'text-blue-300/60' }}"></i>
                    Desain Email & SMTP
                    @if(request()->routeIs('admin.events.email.*'))
                        <span class="ml-auto w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    @endif
                </a>
            @endif

            <div class="text-[10px] uppercase tracking-wider text-blue-300/50 font-bold px-3 py-2 mt-3">Scanner & Registrasi</div>

            <a href="{{ route('panitia.scan-venue') }}" target="_blank" class="flex items-center px-3 py-2.5 rounded-lg text-xs font-semibold text-blue-100/80 hover:bg-white/8 hover:text-white transition-all">
                <i class="fa-solid fa-barcode w-4 text-center mr-3 text-sm text-blue-300/60"></i>
                Scanner Barcode & Cetak
                <i class="fa-solid fa-arrow-up-right-from-square ml-auto text-[10px] text-blue-300/40"></i>
            </a>

            <a href="{{ route('panitia.qr-online') }}" class="flex items-center px-3 py-2.5 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('panitia.qr-online') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/8 hover:text-white' }}">
                <i class="fa-solid fa-qrcode w-4 text-center mr-3 text-sm {{ request()->routeIs('panitia.qr-online') ? 'text-amber-400' : 'text-blue-300/60' }}"></i>
                QR Absensi Online
                @if(request()->routeIs('panitia.qr-online'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                @endif
            </a>

            <div class="text-[10px] uppercase tracking-wider text-blue-300/50 font-bold px-3 py-2 mt-3">Akses Publik</div>

            <a href="{{ route('home') }}" target="_blank" class="flex items-center px-3 py-2.5 rounded-lg text-xs font-semibold text-blue-100/80 hover:bg-white/8 hover:text-white transition-all">
                <i class="fa-solid fa-globe w-4 text-center mr-3 text-sm text-blue-300/60"></i>
                Formulir Pendaftaran
                <i class="fa-solid fa-arrow-up-right-from-square ml-auto text-[10px] text-blue-300/40"></i>
            </a>

            <!-- User Info & Logout -->
            <div class="mt-auto pt-4 border-t border-white/10">
                <div class="px-3 py-2.5 flex items-center space-x-2.5 mb-1">
                    <div class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center text-xs font-black text-amber-400 shrink-0 border border-white/10">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="overflow-hidden min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                        <p class="text-[10px] text-blue-300/60 truncate">{{ auth()->user()->email ?? '' }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-3 py-2 rounded-lg text-xs font-semibold text-red-300/80 hover:bg-red-500/15 hover:text-red-300 transition-all">
                        <i class="fa-solid fa-right-from-bracket w-4 text-center mr-3 text-sm"></i>
                        Keluar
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
            SNMIP 2026 &copy; Developed by <a href="https://www.linkedin.com/in/muhammad-erlangga-putra-witanto-bb4249288" target="_blank" rel="noopener noreferrer" class="font-semibold text-slate-600 hover:text-[#0f2b5c] hover:underline transition">muhammaderlanggaputraw</a>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
