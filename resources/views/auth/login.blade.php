<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Login Staf & Super Admin - Pemdes Sukamaju</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 Free -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Anti-FOUC Theme Init -->
    <script>
        (function(){
            var t = localStorage.getItem('theme');
            var p = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (t === 'dark' || (!t && p)) document.documentElement.classList.add('dark');
        })();
    </script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #064e3b;
            background-image: 
                radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.2) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(5, 150, 105, 0.25) 0px, transparent 50%),
                radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 24px 24px;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 selection:bg-emerald-600 selection:text-white">

    <div class="w-full max-w-md bg-white dark:bg-slate-900 rounded-3xl shadow-2xl overflow-hidden border border-emerald-800/30 dark:border-slate-800 p-7 sm:p-8 space-y-5 transition-colors">
        
        <!-- Header Brand Logo & Security Badge -->
        <div class="text-center space-y-2.5">
            <div class="inline-flex items-center justify-center mb-1">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Kab. Bogor" class="w-16 h-20 object-contain drop-shadow-md">
            </div>
            
            <div>
                <div class="inline-flex items-center gap-1.5 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800/50 text-emerald-800 dark:text-emerald-300 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>PORTAL INTERNAL STAF DESA</span>
                </div>
                <h1 class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight">Pemerintah Desa Sukamaju</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Sistem Verifikasi Berkas & Administrasi Pelayanan</p>
            </div>
        </div>

        <!-- Error / Info Feedback -->
        @if($errors->any())
            <div class="p-3.5 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-2xl text-xs text-rose-700 dark:text-rose-300 font-bold space-y-0.5">
                @foreach($errors->all() as $error)
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        @if(session('info'))
            <div class="p-3 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 rounded-2xl text-xs text-blue-700 dark:text-blue-300 font-semibold flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            
            <!-- Email / NIK Input -->
            <div class="space-y-1.5">
                <label class="block font-bold text-slate-700 dark:text-slate-300">Alamat Email / NIK Petugas *</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </span>
                    <input type="text" name="email" id="email-field" value="{{ old('email', 'superadmin@desasukamaju.id') }}" required placeholder="Contoh: superadmin@desasukamaju.id" class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 dark:text-white bg-slate-50/50 dark:bg-slate-800/80 transition">
                </div>
            </div>

            <!-- Password Input with Toggle View -->
            <div class="space-y-1.5">
                <div class="flex justify-between items-center">
                    <label class="block font-bold text-slate-700 dark:text-slate-300">Kata Sandi Akun *</label>
                    <span class="text-[10px] text-slate-400 font-medium">Akses Rahasia Staf</span>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </span>
                    <input type="password" name="password" id="password-field" value="superadmin123" required placeholder="Masukkan kata sandi" class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 dark:text-white bg-slate-50/50 dark:bg-slate-800/80 transition">
                    <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
            </div>

            <!-- Quick Account Switcher for Demo -->
           

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold rounded-xl transition shadow-lg shadow-emerald-950/30 text-xs active:scale-95 flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                <span>Masuk ke Dashboard Staf</span>
            </button>
        </form>

        <!-- Back to Citizen Home Link -->
        <div class="pt-3 border-t border-slate-100 dark:border-slate-800 text-center">
            <a href="/" class="text-xs font-bold text-slate-400 hover:text-emerald-700 dark:hover:text-emerald-400 transition inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Halaman Utama Desa</span>
            </a>
        </div>
    </div>

    <!-- Script Autofill & Toggle Password -->
    <script>
        function fillCredential(email, password) {
            document.getElementById('email-field').value = email;
            document.getElementById('password-field').value = password;
        }

        function togglePasswordVisibility() {
            const pwd = document.getElementById('password-field');
            const isPwd = pwd.type === 'password';
            pwd.type = isPwd ? 'text' : 'password';
        }
    </script>

</body>
</html>
