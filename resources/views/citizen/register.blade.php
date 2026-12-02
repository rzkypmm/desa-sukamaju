<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Daftar Akun Warga - Portal Resmi Desa Sukamaju</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 Free -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #064e3b;
            background-image: radial-gradient(rgba(16, 185, 129, 0.12) 1px, transparent 1px);
            background-size: 28px 28px;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 py-8 selection:bg-emerald-600 selection:text-white">

    <!-- Register Container Card -->
    <div class="w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
        
        <!-- Header Branding -->
        <div class="p-6 bg-emerald-800 text-white text-center space-y-2 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 16px 16px;"></div>
            <div class="relative z-10">
                <div class="mb-3 flex justify-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Kab. Bogor" class="w-16 h-20 object-contain drop-shadow-lg">
                </div>
                <h1 class="text-xl font-extrabold text-white tracking-tight">Pendaftaran Akun Warga</h1>
                <p class="text-xs text-emerald-100">Buat Akun Portal Pelayanan Desa Sukamaju</p>
            </div>
        </div>

        <!-- FORM PENDAFTARAN -->
        <div class="p-6 sm:p-8 space-y-5">
            <div class="space-y-1 border-b border-slate-100 pb-3">
                <h3 class="text-sm font-extrabold text-slate-900">Isi Data Kependudukan</h3>
                <p class="text-xs text-slate-500">Pastikan NIK dan nomor WhatsApp sesuai dengan e-KTP / KK asli.</p>
            </div>

            @if($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <p class="text-rose-800 font-semibold"><i class="fa-solid fa-triangle-exclamation text-rose-500 mr-1"></i>{{ $err }}</p>
                @endforeach
            </div>
            @endif

            <form action="{{ route('citizen.register.post') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <!-- NIK (16 Digit) -->
                <div class="space-y-1.5">
                    <label class="block font-bold text-slate-700">Nomor NIK (16 Digit) *</label>
                    <input type="text" name="nik" id="reg-nik" maxlength="16"
                           value="{{ old('nik') }}"
                           placeholder="Contoh: 3201012345670001" required
                           class="w-full px-3.5 py-3 rounded-xl border {{ $errors->has('nik') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-slate-50/50' }} text-xs font-mono font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                    @error('nik')<p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Nama Lengkap -->
                <div class="space-y-1.5">
                    <label class="block font-bold text-slate-700">Nama Lengkap (Sesuai KTP) *</label>
                    <input type="text" name="name" id="reg-nama"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Ahmad Subagja" required
                           class="w-full px-3.5 py-3 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-slate-50/50' }} text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                    @error('name')<p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Nomor WhatsApp -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center">
                        <label class="block font-bold text-slate-700">Nomor WhatsApp Aktif *</label>
                        <span class="text-[10px] text-emerald-700 font-semibold">Verifikasi OTP via Email</span>
                    </div>
                    <input type="text" name="whatsapp" id="reg-target-input"
                           value="{{ old('whatsapp') }}"
                           placeholder="Contoh: 081234567890" required
                           class="w-full px-3.5 py-3 rounded-xl border {{ $errors->has('whatsapp') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-slate-50/50' }} text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                    @error('whatsapp')<p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Email -->
                <div class="space-y-1.5">
                    <label class="block font-bold text-slate-700">Alamat Email *</label>
                    <input type="email" name="email" id="reg-email"
                           value="{{ old('email') }}"
                           placeholder="Contoh: email@contoh.com" required
                           class="w-full px-3.5 py-3 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-slate-50/50' }} text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                    @error('email')<p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Kata Sandi -->
                <div class="space-y-1.5">
                    <label class="block font-bold text-slate-700">Buat Kata Sandi *</label>
                    <div class="relative">
                        <input type="password" name="password" id="reg-pass"
                               placeholder="Minimal 6 karakter, wajib ada huruf besar" minlength="6" required
                               class="w-full px-3.5 py-3 pr-11 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-slate-50/50' }} text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                        <button type="button" onclick="togglePass('reg-pass')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                            <svg id="eye-icon-pass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <!-- Strength indicator -->
                        <div id="pass-strength-indicator" class="mt-1.5 flex gap-1">
                            <div id="strength-bar-1" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors duration-300"></div>
                            <div id="strength-bar-2" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors duration-300"></div>
                            <div id="strength-bar-3" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors duration-300"></div>
                            <div id="strength-bar-4" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors duration-300"></div>
                        </div>
                        <p id="strength-text" class="text-[10px] text-slate-500 font-semibold mt-0.5">Masukkan kata sandi</p>
                        @error('password')<p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div class="space-y-1.5">
                    <label class="block font-bold text-slate-700">Konfirmasi Kata Sandi *</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="reg-pass-confirm"
                               placeholder="Ulangi kata sandi yang sama" required
                               class="w-full px-3.5 py-3 pr-11 rounded-xl border {{ $errors->has('password_confirmation') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-slate-50/50' }} text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                        <button type="button" onclick="togglePass('reg-pass-confirm')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    @error('password_confirmation')<p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit" id="btn-submit"
                        class="w-full py-3.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition shadow-sm text-xs flex items-center justify-center gap-2 active:scale-95">
                    <svg class="w-4 h-4 text-emerald-300" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                    </svg>
                    <span>Lanjutkan &amp; Kirim Kode OTP Email</span>
                </button>
            </form>
        </div>

        <!-- Footer Card Switch to Login -->
        <div class="p-5 bg-slate-50 border-t border-slate-100 text-center space-y-3 text-xs">
            <div>
                <p class="text-slate-500 font-medium">Sudah memiliki akun terdaftar?</p>
                <a href="{{ route('citizen.login') }}" class="inline-flex items-center gap-1.5 font-bold text-emerald-800 hover:text-emerald-900 hover:underline mt-1 text-sm">
                    <span>Masuk ke Akun Anda</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
            <div class="pt-3 border-t border-slate-200 flex justify-center text-[11px] text-slate-400 font-medium">
                <a href="{{ route('home') }}" class="hover:text-slate-700">← Kembali ke Beranda Utama Desa</a>
            </div>
        </div>

    </div>

    <script>
    function togglePass(id) {
        const inp = document.getElementById(id);
        inp.type = inp.type === 'password' ? 'text' : 'password';
    }

    // Password strength checker
    document.getElementById('reg-pass').addEventListener('input', function() {
        const val = this.value;
        const bars = [
            document.getElementById('strength-bar-1'),
            document.getElementById('strength-bar-2'),
            document.getElementById('strength-bar-3'),
            document.getElementById('strength-bar-4'),
        ];
        const textEl = document.getElementById('strength-text');

        let score = 0;
        if (val.length >= 6) score++;
        if (/[A-Z]/.test(val)) score++; // uppercase
        if (/[a-z]/.test(val)) score++; // lowercase
        if (/[0-9]/.test(val)) score++; // number
        if (/[^A-Za-z0-9]/.test(val)) score++; // special char

        const colors = ['bg-rose-400', 'bg-amber-400', 'bg-yellow-400', 'bg-emerald-400', 'bg-emerald-500'];
        const texts = [
            'Sangat lemah',
            'Lemah — tambah huruf besar',
            'Cukup — wajib ada huruf besar',
            'Kuat — hampir baik',
            'Sangat kuat',
        ];

        const level = Math.min(score, 4);
        bars.forEach((bar, i) => {
            bar.className = `h-1 flex-1 rounded-full transition-colors duration-300 ${i < level ? colors[level] : 'bg-slate-200'}`;
        });

        if (val.length === 0) {
            textEl.textContent = 'Masukkan kata sandi';
            textEl.className = 'text-[10px] text-slate-500 font-semibold mt-0.5';
        } else if (level < 2) {
            textEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-rose-500 mr-0.5"></i> ' + texts[level] + ' (wajib huruf besar)';
            textEl.className = 'text-[10px] text-rose-700 font-semibold mt-0.5';
        } else if (/[A-Z]/.test(val)) {
            textEl.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600 mr-0.5"></i> ' + texts[level];
            textEl.className = 'text-[10px] text-emerald-700 font-semibold mt-0.5';
        } else {
            textEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-amber-500 mr-0.5"></i> ' + texts[level] + ' (wajib huruf besar)';
            textEl.className = 'text-[10px] text-amber-700 font-semibold mt-0.5';
        }
    });

    document.getElementById('btn-submit').addEventListener('click', function(e) {
        const nik = document.getElementById('reg-nik').value.trim();
        if (nik && nik.length !== 16) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'NIK Tidak Valid',
                text: 'NIK harus tepat 16 digit angka.',
                confirmButtonColor: '#065f46',
            });
            return false;
        }
    });
    </script>
</body>
</html>
