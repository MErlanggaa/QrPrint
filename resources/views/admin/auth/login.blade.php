<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - SNMIP 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex" style="background: linear-gradient(135deg, #0f2b5c 0%, #1b4d89 50%, #0f2b5c 100%);">

    <!-- Left branding panel (hidden on mobile) -->
    <div class="hidden lg:flex lg:w-1/2 flex-col items-center justify-center p-12 relative overflow-hidden">
        <!-- Decorative circles -->
        <div class="absolute top-0 left-0 w-72 h-72 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/5 rounded-full translate-x-1/3 translate-y-1/3"></div>
        <div class="absolute top-1/2 right-0 w-48 h-48 bg-amber-400/10 rounded-full translate-x-1/2"></div>

        <div class="relative text-center text-white max-w-sm">
            <div class="mb-6">
                <div class="inline-block px-3 py-1 rounded-full bg-amber-400/20 border border-amber-400/30 text-amber-300 text-xs font-bold uppercase tracking-wider mb-4">
                    Panel Admin
                </div>
                <h1 class="text-4xl font-black tracking-tight leading-tight">
                    SNMIP<br>
                    <span class="text-amber-400">2026</span>
                </h1>
                <p class="text-blue-200 text-sm mt-3 leading-relaxed">
                    Seminar Nasional Manajemen Industri<br>dan Rantai Pasok
                </p>
            </div>

            <div class="mt-8 pt-8 border-t border-white/10 space-y-3 text-left">
                <div class="flex items-center space-x-3 text-blue-100 text-sm">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-users text-xs text-amber-400"></i>
                    </div>
                    <span>Kelola Data Tamu & Peserta</span>
                </div>
                <div class="flex items-center space-x-3 text-blue-100 text-sm">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-barcode text-xs text-amber-400"></i>
                    </div>
                    <span>Scanner Barcode & Cetak ID Card</span>
                </div>
                <div class="flex items-center space-x-3 text-blue-100 text-sm">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-qrcode text-xs text-amber-400"></i>
                    </div>
                    <span>QR Absensi Online</span>
                </div>
                <div class="flex items-center space-x-3 text-blue-100 text-sm">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-file-excel text-xs text-amber-400"></i>
                    </div>
                    <span>Export Data Excel</span>
                </div>
            </div>

            <div class="mt-10 text-blue-300/60 text-xs">
                Politeknik APP Jakarta &bull; MNC University
            </div>
        </div>
    </div>

    <!-- Right login panel -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-12">
        <div class="w-full max-w-sm">

            <!-- Mobile-only header -->
            <div class="lg:hidden text-center mb-8">
                <h1 class="text-2xl font-black text-white tracking-tight">SNMIP <span class="text-amber-400">2026</span></h1>
                <p class="text-blue-200 text-xs mt-1">Seminar Nasional Manajemen Industri & Rantai Pasok</p>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
                <!-- Card header -->
                <div class="px-7 pt-7 pb-5 border-b border-slate-100">
                    <h2 class="text-lg font-black text-slate-900">Masuk ke Panel Admin</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Kelola data pendaftaran SNMIP 2026</p>
                </div>

                <div class="px-7 py-6">
                    @if($errors->any())
                        <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start space-x-2">
                            <i class="fa-solid fa-triangle-exclamation mt-0.5 shrink-0"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="mb-4 p-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs">
                            {{ session('info') }}
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Alamat Email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400 text-xs">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                    placeholder="admin@email.com"
                                    class="w-full pl-9 pr-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50' : 'border-slate-200 bg-slate-50 focus:bg-white' }} text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0f2b5c]/30 focus:border-[#0f2b5c] transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400 text-xs">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" name="password" required
                                    placeholder="••••••••"
                                    class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0f2b5c]/30 focus:border-[#0f2b5c] transition">
                            </div>
                        </div>

                        <div class="flex items-center text-xs text-slate-500">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#0f2b5c] mr-2">
                                Ingat saya di perangkat ini
                            </label>
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 rounded-xl font-bold text-sm text-white transition shadow-sm flex items-center justify-center cursor-pointer"
                            style="background: linear-gradient(135deg, #0f2b5c 0%, #1b4d89 100%);"
                            onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                            <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk ke Panel
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-5 text-center">
                <a href="{{ route('home') }}" class="text-xs text-blue-200 hover:text-white transition font-medium">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Halaman Publik
                </a>
            </div>
        </div>
    </div>

</body>
</html>
