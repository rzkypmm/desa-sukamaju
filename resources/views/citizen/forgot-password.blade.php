<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Lupa Password - Portal Warga Desa Sukamaju</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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

    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">

        <!-- Header -->
        <div class="p-6 bg-emerald-800 text-white text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 16px 16px;"></div>
            <div class="relative z-10 space-y-2">
                <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center mx-auto shadow-inner">
                    <i class="fa-solid fa-key text-2xl text-amber-300"></i>
                </div>
                <h1 class="text-xl font-extrabold tracking-tight">Lupa Kata Sandi</h1>
                <p class="text-xs text-emerald-100">Masukkan NIK, Email, atau No. WhatsApp terdaftar</p>
            </div>
        </div>

        <!-- Body -->
        <div class="px-6 sm:px-8 py-6 space-y-5">

            @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl px-4 py-3 text-xs font-semibold flex items-start gap-2">
                <i class="fa-solid fa-triangle-exclamation text-rose-500 mt-0.5 shrink-0"></i>
                <div>
                    @foreach($errors->all() as $err)
                        <p>{{ $err }}</p>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="space-y-1 border-b border-slate-100 pb-3">
                <h3 class="text-sm font-extrabold text-slate-900">Identifikasi Akun Anda</h3>
                <p class="text-xs text-slate-500">Kami akan mengirim kode OTP ke email yang terdaftar pada akun Anda.</p>
            </div>

            <form method="POST" action="{{ route('citizen.forgot-password.post') }}" class="space-y-4 text-xs">
                @csrf

                <div class="space-y-1.5">
                    <label for="identity" class="block font-bold text-slate-700">NIK / Email / No. WhatsApp *</label>
                    <input type="text"
                           id="identity"
                           name="identity"
                           value="{{ old('identity') }}"
                           placeholder="Contoh: 3201012345670001 atau email@contoh.com"
                           required
                           class="w-full px-3.5 py-3 rounded-xl border {{ $errors->has('identity') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-slate-50/50' }} text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 transition">
                </div>

                <button type="submit"
                        class="w-full py-3.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition shadow-sm text-xs flex items-center justify-center gap-2 active:scale-95">
                    <i class="fa-solid fa-paper-plane text-emerald-300"></i>
                    <span>Kirim Kode OTP ke Email</span>
                </button>
            </form>
        </div>

        <!-- Footer -->
        <div class="p-5 bg-slate-50 border-t border-slate-100 text-center space-y-3 text-xs">
            <a href="{{ route('citizen.login') }}" class="inline-flex items-center gap-1.5 font-bold text-emerald-800 hover:text-emerald-900 hover:underline text-sm">
                ← Kembali ke Halaman Login
            </a>
        </div>
    </div>

</body>
</html>
