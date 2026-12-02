<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Reset Password - Portal Warga Desa Sukamaju</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
<body class="min-h-screen flex items-center justify-center p-4 selection:bg-emerald-600 selection:text-white">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">

        <!-- Header -->
        <div class="p-6 bg-emerald-800 text-white text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 16px 16px;"></div>
            <div class="relative z-10 space-y-2">
                <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center mx-auto shadow-inner">
                    <i class="fa-solid fa-lock-open text-2xl text-amber-300"></i>
                </div>
                <h1 class="text-xl font-extrabold tracking-tight">Buat Kata Sandi Baru</h1>
                <p class="text-xs text-emerald-100">Verifikasi berhasil — silakan buat password baru</p>
            </div>
        </div>

        <!-- Body -->
        <div class="px-6 sm:px-8 py-6 space-y-5">

            <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800 font-semibold flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Identitas terverifikasi. Silakan buat kata sandi baru.
            </div>

            @if($errors->any())
            <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 font-semibold space-y-1">
                @foreach($errors->all() as $err)
                    <p><i class="fa-solid fa-triangle-exclamation text-rose-500 mr-1"></i>{{ $err }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('citizen.reset-password.post') }}" class="space-y-4 text-xs">
                @csrf

                <!-- Password Baru -->
                <div class="space-y-1.5">
                    <label class="block font-bold text-slate-700">Kata Sandi Baru *</label>
                    <div class="relative">
                        <input type="password" name="password" id="new-pass"
                               placeholder="Minimal 6 karakter, wajib ada huruf besar" minlength="6" required
                               class="w-full px-3.5 py-3 pr-11 rounded-xl border border-slate-300 bg-slate-50/50 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                        <button type="button" onclick="togglePass('new-pass')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <!-- Strength indicator -->
                    <div class="flex gap-1 mt-1.5">
                        <div id="str-1" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors duration-300"></div>
                        <div id="str-2" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors duration-300"></div>
                        <div id="str-3" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors duration-300"></div>
                        <div id="str-4" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors duration-300"></div>
                    </div>
                    <p id="str-text" class="text-[10px] text-slate-500 font-semibold mt-0.5">Masukkan kata sandi baru</p>
                </div>

                <!-- Konfirmasi -->
                <div class="space-y-1.5">
                    <label class="block font-bold text-slate-700">Konfirmasi Kata Sandi *</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="confirm-pass"
                               placeholder="Ulangi kata sandi yang sama" required
                               class="w-full px-3.5 py-3 pr-11 rounded-xl border border-slate-300 bg-slate-50/50 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                        <button type="button" onclick="togglePass('confirm-pass')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition shadow-sm text-xs flex items-center justify-center gap-2 active:scale-95">
                    <i class="fa-solid fa-check-circle text-emerald-300"></i>
                    <span>Simpan Kata Sandi Baru</span>
                </button>
            </form>
        </div>

        <div class="p-4 bg-slate-50 border-t border-slate-100 text-center text-[11px] text-slate-400 font-medium">
            <a href="{{ route('citizen.login') }}" class="hover:text-slate-700">← Kembali ke Login</a>
        </div>
    </div>

    <script>
    function togglePass(id) { const inp = document.getElementById(id); inp.type = inp.type === 'password' ? 'text' : 'password'; }

    document.getElementById('new-pass').addEventListener('input', function() {
        const val = this.value;
        const bars = [document.getElementById('str-1'), document.getElementById('str-2'), document.getElementById('str-3'), document.getElementById('str-4')];
        const textEl = document.getElementById('str-text');
        let score = 0;
        if (val.length >= 6) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[a-z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        const colors = ['bg-rose-400', 'bg-amber-400', 'bg-yellow-400', 'bg-emerald-400', 'bg-emerald-500'];
        const texts = ['Sangat lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'];
        const level = Math.min(score, 4);
        bars.forEach((bar, i) => { bar.className = `h-1 flex-1 rounded-full transition-colors duration-300 ${i < level ? colors[level] : 'bg-slate-200'}`; });
        if (val.length === 0) { textEl.textContent = 'Masukkan kata sandi baru'; textEl.className = 'text-[10px] text-slate-500 font-semibold mt-0.5'; }
        else if (!/[A-Z]/.test(val)) { textEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-rose-500 mr-0.5"></i> Wajib ada huruf besar (A-Z)'; textEl.className = 'text-[10px] text-rose-700 font-semibold mt-0.5'; }
        else { textEl.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600 mr-0.5"></i> ' + texts[level]; textEl.className = 'text-[10px] text-emerald-700 font-semibold mt-0.5'; }
    });
    </script>
</body>
</html>
