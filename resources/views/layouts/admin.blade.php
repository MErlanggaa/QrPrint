<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - EventQRr</title>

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
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-200 flex flex-col shrink-0 border-r border-slate-800">
        <!-- Brand Header -->
        <div class="h-16 px-6 flex items-center justify-between border-b border-slate-800">
            <div class="flex items-center space-x-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold shadow-md">
                    <i class="fa-solid fa-qrcode text-base"></i>
                </div>
                <div>
                    <span class="font-bold text-white tracking-tight block text-base">Admin Panel</span>
                    <span class="text-[11px] text-slate-400">Event & Barcode System</span>
                </div>
            </div>
            <!-- Mobile Toggle -->
            <button class="md:hidden text-slate-400 hover:text-white" onclick="document.getElementById('adminSidebarLinks').classList.toggle('hidden')">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <div id="adminSidebarLinks" class="hidden md:flex flex-col flex-1 p-4 space-y-1.5 overflow-y-auto">
            <div class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold px-3 py-1">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-gauge-high w-5 text-center mr-3 text-sm {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-blue-400' }}"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.events.index') }}" class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.events.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-calendar-check w-5 text-center mr-3 text-sm {{ request()->routeIs('admin.events.*') ? 'text-white' : 'text-indigo-400' }}"></i>
                Kelola Kegiatan
            </a>

            <div class="pt-3 text-[10px] uppercase tracking-wider text-slate-400 font-semibold px-3 py-1">Area Scanner Panitia</div>

            <a href="{{ route('panitia.scan-venue') }}" target="_blank" class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium text-amber-300 hover:bg-slate-800 hover:text-amber-200 transition">
                <i class="fa-solid fa-print w-5 text-center mr-3 text-sm text-amber-400"></i>
                Gate 1: Check-in & Print
                <i class="fa-solid fa-arrow-up-right-from-square ml-auto text-xs text-slate-500"></i>
            </a>

            <a href="{{ route('panitia.scan-absensi') }}" target="_blank" class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium text-emerald-300 hover:bg-slate-800 hover:text-emerald-200 transition">
                <i class="fa-solid fa-barcode w-5 text-center mr-3 text-sm text-emerald-400"></i>
                Gate 2: Absensi Sesi
                <i class="fa-solid fa-arrow-up-right-from-square ml-auto text-xs text-slate-500"></i>
            </a>

            <div class="pt-3 text-[10px] uppercase tracking-wider text-slate-400 font-semibold px-3 py-1">Akses Publik</div>

            <a href="{{ route('home') }}" target="_blank" class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-globe w-5 text-center mr-3 text-sm text-sky-400"></i>
                Lihat Halaman Publik
                <i class="fa-solid fa-arrow-up-right-from-square ml-auto text-xs text-slate-500"></i>
            </a>

            <!-- User Info & Logout -->
            <div class="mt-auto pt-6 border-t border-slate-800">
                <div class="px-3 py-2 flex items-center space-x-3 mb-2">
                    <div class="w-9 h-9 rounded-full bg-slate-700 flex items-center justify-center text-sm font-bold text-slate-300">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email ?? 'admin@gmail.com' }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-3 py-2 rounded-xl text-sm font-medium text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition">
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
        <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between shadow-xs sticky top-0 z-30">
            <div class="flex items-center space-x-3">
                <h1 class="text-lg font-bold text-slate-900 tracking-tight">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center space-x-3">
                @yield('top_actions')
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-4 flex items-center shadow-xs">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-lg mr-3"></i>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl mb-4 flex items-center shadow-xs">
                    <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg mr-3"></i>
                    <div class="text-sm font-medium">{{ session('error') }}</div>
                </div>
            @endif
        </div>

        <main class="p-6">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>

