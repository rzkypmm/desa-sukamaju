<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Masuk Warga - Portal Resmi Desa Sukamaju</title>

    <!-- Cegah browser cache (back button setelah logout) -->
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 Free -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #064e3b;
            background-image: radial-gradient(rgba(16, 185, 129, 0.12) 1px, transparent 1px);
            background-size: 28px 28px;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 selection:bg-emerald-600 selection:text-white">

    <!-- Login Container Card -->
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
        
        <!-- Header Branding -->
        <div class="p-6 bg-emerald-800 text-white text-center space-y-2 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 16px 16px;"></div>
            <div class="relative z-10">
                <div class="mb-3 flex justify-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Kab. Bogor" class="w-16 h-20 object-contain drop-shadow-lg">
                </div>
                <h1 class="text-xl font-extrabold text-white tracking-tight">Masuk Akun Warga</h1>
                <p class="text-xs text-emerald-100">Portal Layanan Administrasi Desa Sukamaju</p>
            </div>
        </div>

        <!-- Session Alerts -->
        <div class="px-6 sm:px-8 pt-5 space-y-3">

            {{-- Sukses / info flash message --}}
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-xs font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-xl px-4 py-3 text-xs font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('info') }}
                </div>
            @endif

            {{-- Error validasi --}}
            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl px-4 py-3 text-xs font-semibold flex items-start gap-2">
                    <svg class="w-4 h-4 shrink-0 text-rose-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div>
                        @foreach($errors->all() as $err)
                            <p>{{ $err }}</p>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- FORM LOGIN -->
        <div class="px-6 sm:px-8 py-5 space-y-5">
            <div class="space-y-1 border-b border-slate-100 pb-3">
                <h3 class="text-sm font-extrabold text-slate-900">Masuk ke Akun Anda</h3>
                <p class="text-xs text-slate-500">Masukkan NIK / No. WhatsApp dan kata sandi Anda.</p>
            </div>

            <form method="POST" action="{{ route('citizen.login.post') }}" id="login-form" class="space-y-4 text-xs">
                @csrf

                <!-- Identifier Input -->
                <div class="space-y-1.5">
                    <label for="identity" class="block font-bold text-slate-700">NIK (16 Digit) atau Email *</label>
                    <input type="text"
                           id="identity"
                           name="identity"
                           value="{{ old('identity') }}"
                           placeholder="Contoh: 3201012345670001 atau 08123456xxxx"
                           required
                           autocomplete="username"
                           class="w-full px-3.5 py-3 rounded-xl border {{ $errors->has('identity') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-slate-50/50' }} text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 transition">
                </div>

                <!-- Password Input -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center">
                        <label for="password" class="block font-bold text-slate-700">Kata Sandi *</label>
                        <a href="{{ route('citizen.forgot-password') }}" class="text-[11px] font-bold text-emerald-800 hover:underline">
                            Lupa Sandi?
                        </a>
                    </div>
                    <div class="relative">
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               class="w-full px-3.5 py-3 pr-11 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-slate-50/50' }} text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 transition">
                        <button type="button" onclick="togglePass()" class="absolute right-3 top-3 text-slate-400 hover:text-slate-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        id="btn-login"
                        class="w-full py-3.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition shadow-sm text-xs flex items-center justify-center gap-2 active:scale-95">
                    <span id="btn-label">Masuk ke Dashboard Warga</span>
                    <svg id="btn-arrow" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                    <svg id="btn-spin" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                    </svg>
                </button>

                
            </form>
        </div>

        <!-- Footer: Daftar + Kembali -->
        <div class="p-5 bg-slate-50 border-t border-slate-100 text-center space-y-3 text-xs">
            <div>
                <p class="text-slate-500 font-medium">Belum memiliki akun warga?</p>
                <a href="{{ route('citizen.register') }}"
                   class="inline-flex items-center gap-1.5 font-bold text-emerald-800 hover:text-emerald-900 hover:underline mt-1 text-sm">
                    <span>Daftar Akun Baru (Verifikasi Email OTP)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
            <div class="pt-3 border-t border-slate-200 flex justify-center text-[11px] text-slate-400 font-medium">
                <a href="{{ route('home') }}" class="hover:text-slate-700">← Kembali ke Beranda Utama Desa</a>
            </div>
        </div>

    </div>

    <script>
        function togglePass() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        // Loading state on submit
        document.getElementById('login-form').addEventListener('submit', function () {
            const btn = document.getElementById('btn-login');
            const label = document.getElementById('btn-label');
            const arrow = document.getElementById('btn-arrow');
            const spin = document.getElementById('btn-spin');
            btn.disabled = true;
            btn.classList.add('opacity-80');
            label.textContent = 'Memverifikasi...';
            arrow.classList.add('hidden');
            spin.classList.remove('hidden');
        });
    </script>
</body>
</html>
