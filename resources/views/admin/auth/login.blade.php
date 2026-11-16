<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - EventQRr</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="w-14 h-14 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center text-white mx-auto shadow-lg shadow-blue-500/30 text-2xl mb-4">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Login Administrator</h1>
            <p class="text-xs text-slate-500 mt-1">Masuk untuk mengelola kegiatan, formulir pendaftaran, dan data tiket.</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-8">
            @if(session('info'))
                <div class="bg-blue-50 text-blue-800 text-xs p-3 rounded-xl mb-4 border border-blue-200">
                    {{ session('info') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Email Admin</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email', 'admin@gmail.com') }}" required autofocus
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-key text-sm"></i>
                        </div>
                        <input type="password" name="password" value="admin123" required
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center text-slate-600">
                        <input type="checkbox" name="remember" class="rounded text-blue-600 mr-2">
                        Ingat Saya
                    </label>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md transition flex items-center justify-center mt-2">
                    <i class="fa-solid fa-arrow-right-to-bracket mr-2"></i> Masuk ke Panel Admin
                </button>
            </form>

            <!-- Default Credential Box -->
            <div class="mt-6 pt-6 border-t border-slate-100 bg-slate-50 -mx-8 -mb-8 p-4 rounded-b-3xl text-center text-xs text-slate-500">
                <p class="font-bold text-slate-700">Akun Demo Default:</p>
                <p class="mt-0.5">Email: <span class="font-mono font-semibold text-blue-600">admin@gmail.com</span></p>
                <p>Password: <span class="font-mono font-semibold text-blue-600">admin123</span></p>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Halaman Publik
            </a>
        </div>
    </div>

</body>
</html>

