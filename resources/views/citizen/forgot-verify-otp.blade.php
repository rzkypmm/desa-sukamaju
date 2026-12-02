<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Verifikasi OTP Reset Password - Portal Warga Desa Sukamaju</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
        .otp-box {
            width: 48px; height: 56px; text-align: center; font-size: 1.4rem; font-weight: 800;
            font-family: 'Plus Jakarta Sans', monospace; border: 2px solid #cbd5e1; border-radius: 14px;
            background: #f8fafc; color: #0f172a; outline: none; transition: border-color 0.2s, box-shadow 0.2s;
        }
        .otp-box:focus { border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.18); }
        .otp-box.filled { border-color: #059669; background: #f0fdf4; }
        .otp-box::-webkit-outer-spin-button, .otp-box::-webkit-inner-spin-button { -webkit-appearance: none; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 py-8 selection:bg-emerald-600 selection:text-white">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">

        <!-- Header -->
        <div class="p-6 bg-emerald-800 text-white text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 16px 16px;"></div>
            <div class="relative z-10 space-y-2">
                <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center mx-auto shadow-inner">
                    <svg class="w-7 h-7 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                </div>
                <h1 class="text-xl font-extrabold tracking-tight">Verifikasi OTP Reset</h1>
                <p class="text-xs text-emerald-100">Kode telah dikirim ke email Anda</p>
            </div>
        </div>

        <!-- Body -->
        <div class="p-6 sm:p-8 space-y-6">

            <div class="text-center space-y-2">
                <p class="text-xs text-slate-500 font-medium">Kode 6 digit telah dikirim ke alamat email:</p>
                <p class="text-base font-extrabold font-mono text-slate-900 bg-slate-50 py-1.5 px-3 rounded-xl border border-slate-200 inline-block">{{ $email }}</p>
                <div class="mt-2 p-3 bg-emerald-50/70 border border-emerald-200 rounded-xl text-left text-xs text-emerald-900 space-y-1">
                    <div class="flex items-center gap-2 font-bold text-emerald-800">
                        <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                        <span>Ketentuan Keamanan Reset:</span>
                    </div>
                    <ul class="text-[11px] text-emerald-800/90 list-disc list-inside space-y-0.5 pl-0.5">
                        <li>Kode OTP hanya berlaku selama <strong>60 detik</strong>.</li>
                        <li>Batas salah memasukkan kode: maksimal <strong>3 kali</strong> (akan dijeda 5 menit demi keamanan).</li>
                    </ul>
                </div>
            </div>

            @if(session('resent'))
            <div class="p-3 bg-emerald-100 border border-emerald-300 rounded-xl text-center text-xs text-emerald-900 font-bold flex items-center justify-center gap-2 shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span>Kode OTP baru berhasil dikirim ulang ke email Anda!</span>
            </div>
            @endif

            @if(session('cooldown_seconds'))
            <div id="cooldown-box" class="p-3.5 bg-rose-50 border-2 border-rose-300 rounded-xl text-xs text-rose-900 font-bold space-y-1">
                <div class="flex items-center gap-2 text-rose-700">
                    <i class="fa-solid fa-triangle-exclamation text-base"></i>
                    <span class="text-xs font-extrabold uppercase tracking-wide">Jeda Keamanan Aktif (3x Gagal)</span>
                </div>
                <p class="text-[11.5px] font-medium text-rose-800">
                    Anda telah 3 kali salah memasukkan OTP. Silakan tunggu jeda <span id="cooldown-display" class="font-mono font-bold text-rose-900 underline">{{ session('cooldown_seconds') }}s</span> sebelum dapat mencoba kembali.
                </p>
            </div>
            @elseif($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 font-semibold space-y-1">
                @foreach($errors->all() as $err)
                    <p class="flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation text-rose-500 shrink-0"></i><span>{{ $err }}</span></p>
                @endforeach
            </div>
            @endif

            @if(isset($otp_dev) && $otp_dev)
            <div class="p-2.5 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-900 font-semibold text-center">
                <i class="fa-solid fa-flask text-amber-600 mr-1"></i>Dev Mode: Kode OTP Anda adalah <code class="font-mono bg-amber-100 px-2 py-0.5 rounded font-extrabold text-amber-950">{{ $otp_dev }}</code>
            </div>
            @endif

            <!-- OTP Form -->
            <form action="{{ route('citizen.forgot-password.verify.post') }}" method="POST" id="otp-form">
                @csrf
                <input type="hidden" name="otp" id="otp-hidden">

                <div class="flex justify-center gap-2 mb-5">
                    @for($i = 1; $i <= 6; $i++)
                    <input type="text" inputmode="numeric" maxlength="1" id="otp-{{ $i }}" class="otp-box" autocomplete="off"
                           oninput="handleOtpInput(this, {{ $i }})"
                           onkeydown="handleOtpKeydown(event, {{ $i }})"
                           onpaste="{{ $i === 1 ? 'handlePaste(event)' : 'return false' }}">
                    @endfor
                </div>

                <button type="submit" id="btn-verify"
                        class="w-full py-3.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition shadow-sm text-xs flex items-center justify-center gap-2 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Verifikasi &amp; Lanjut Reset Password</span>
                </button>
            </form>

            <!-- Resend & Back -->
            <div class="flex items-center justify-between text-xs pt-1">
                <a href="{{ route('citizen.forgot-password') }}" class="text-slate-500 hover:text-slate-800 font-bold">← Ganti Akun</a>
                <div class="text-right space-y-0.5">
                    <span id="countdown-text" class="text-slate-500 text-[11px] font-medium">
                        Kirim ulang (<span id="countdown" class="font-mono font-bold text-emerald-800">60</span>s)
                    </span>
                    <form id="resend-form" action="{{ route('citizen.forgot-password.resend') }}" method="POST" class="hidden">@csrf</form>
                    <button id="btn-resend" onclick="resendOtp()" class="hidden text-emerald-700 font-extrabold hover:underline text-xs flex items-center gap-1 ml-auto">
                        <i class="fa-solid fa-arrows-rotate"></i> Kirim Ulang OTP
                    </button>
                </div>
            </div>
        </div>

        <div class="p-4 bg-slate-50 border-t border-slate-100 text-center text-[11px] text-slate-400 font-medium">
            <a href="{{ route('citizen.login') }}" class="hover:text-slate-700">← Kembali ke Login</a>
        </div>
    </div>

    <script>
    // ── Countdown Timer (60 Detik) ──────────────────────────
    let seconds = 60;
    const countdownEl = document.getElementById('countdown');
    const countdownText = document.getElementById('countdown-text');
    const btnResend = document.getElementById('btn-resend');

    const timer = setInterval(() => {
        seconds--;
        if (countdownEl) {
            countdownEl.textContent = seconds < 10 ? '0' + seconds : seconds;
        }
        if (seconds <= 0) {
            clearInterval(timer);
            if (countdownText) countdownText.classList.add('hidden');
            if (btnResend) btnResend.classList.remove('hidden');
        }
    }, 1000);

    // ── Cooldown Jeda Keamanan (Jika 3x Gagal) ───────────────
    let cooldownRemaining = {{ (int) session('cooldown_seconds', 0) }};
    const cooldownDisplay = document.getElementById('cooldown-display');
    const verifyBtn = document.getElementById('btn-verify');

    if (cooldownRemaining > 0) {
        document.querySelectorAll('.otp-box').forEach(el => el.disabled = true);
        if (verifyBtn) {
            verifyBtn.disabled = true;
            verifyBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }

        const cdInterval = setInterval(() => {
            cooldownRemaining--;
            const mins = Math.floor(cooldownRemaining / 60);
            const secs = cooldownRemaining % 60;
            if (cooldownDisplay) {
                cooldownDisplay.textContent = (mins > 0 ? mins + 'm ' : '') + (secs < 10 ? '0' + secs : secs) + 's';
            }
            if (cooldownRemaining <= 0) {
                clearInterval(cdInterval);
                document.querySelectorAll('.otp-box').forEach(el => el.disabled = false);
                if (verifyBtn) {
                    verifyBtn.disabled = false;
                    verifyBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
                const cdBox = document.getElementById('cooldown-box');
                if (cdBox) cdBox.classList.add('hidden');
            }
        }, 1000);
    }

    function resendOtp() {
        if (cooldownRemaining > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Jeda Keamanan Aktif',
                text: 'Harap tunggu masa jeda berakhir sebelum meminta kode baru.',
                confirmButtonColor: '#065f46'
            });
            return;
        }
        document.getElementById('resend-form').submit();
    }

    function handleOtpInput(el, idx) {
        const val = el.value.replace(/\D/g, ''); el.value = val.slice(0, 1);
        el.classList.toggle('filled', el.value !== '');
        if (el.value && idx < 6) document.getElementById('otp-' + (idx + 1)).focus();
        updateHidden();
    }
    function handleOtpKeydown(e, idx) {
        if (e.key === 'Backspace') { const el = document.getElementById('otp-' + idx); if (!el.value && idx > 1) document.getElementById('otp-' + (idx - 1)).focus(); el.value = ''; el.classList.remove('filled'); updateHidden(); }
        if (e.key === 'ArrowLeft' && idx > 1) document.getElementById('otp-' + (idx - 1)).focus();
        if (e.key === 'ArrowRight' && idx < 6) document.getElementById('otp-' + (idx + 1)).focus();
    }
    function handlePaste(e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
        pasted.split('').forEach((ch, i) => { const box = document.getElementById('otp-' + (i + 1)); if (box) { box.value = ch; box.classList.add('filled'); } });
        const next = document.getElementById('otp-' + (pasted.length < 6 ? pasted.length + 1 : 6)); if (next) next.focus();
        updateHidden();
    }
    function updateHidden() { let code = ''; for (let i = 1; i <= 6; i++) code += document.getElementById('otp-' + i).value; document.getElementById('otp-hidden').value = code; }

    document.getElementById('otp-form').addEventListener('submit', function(e) {
        const code = document.getElementById('otp-hidden').value;
        if (code.length < 6) { e.preventDefault(); Swal.fire({ icon: 'warning', title: 'Kode Belum Lengkap', text: 'Masukkan 6 digit kode OTP.', confirmButtonColor: '#065f46' }); return; }
        const btn = document.getElementById('btn-verify'); btn.disabled = true;
        btn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Memverifikasi...</span>`;
    });

    window.addEventListener('load', () => document.getElementById('otp-1').focus());
    </script>
</body>
</html>
