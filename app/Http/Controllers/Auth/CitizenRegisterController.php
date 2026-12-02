<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Citizen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CitizenRegisterController extends Controller
{
    /**
     * Tampilkan form pendaftaran (Step 1)
     */
    public function showForm()
    {
        if (Session::has('citizen_logged_in')) {
            return redirect()->route('citizen.dashboard');
        }
        return view('citizen.register');
    }

    /**
     * Proses Step 1: Validasi form → simpan pending di session → "kirim OTP" (simulasi JS)
     * Route: POST /citizen/register/otp
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'nik'             => ['required', 'digits:16'],
            'name'            => ['required', 'string', 'min:3', 'max:100'],
            'whatsapp'        => ['required', 'string', 'min:10', 'max:15'],
            'email'           => ['required', 'email', 'max:255'],
            'password'        => ['required', 'string', 'min:6', 'confirmed',
                                  function ($attribute, $value, $fail) {
                                      if (!preg_match('/[A-Z]/', $value)) {
                                          $fail('Kata sandi harus terdiri dari minimal satu huruf besar (A-Z).');
                                      }
                                  }],
        ], [
            'nik.required'          => 'Nomor NIK wajib diisi.',
            'nik.digits'            => 'NIK harus tepat 16 digit angka.',
            'name.required'         => 'Nama lengkap wajib diisi.',
            'name.min'              => 'Nama terlalu pendek.',
            'whatsapp.required'     => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.min'          => 'Nomor WhatsApp tidak valid.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.min'          => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
            'password.Uppercase'    => 'Kata sandi harus ada huruf besar (A-Z).',
        ]);

        $normalizedWa = Citizen::normalizeWa($request->whatsapp);
        $nik          = trim($request->nik);

        // Cek NIK sudah terdaftar
        if (Citizen::where('nik', $nik)->exists()) {
            return back()->withInput()->withErrors([
                'nik' => 'NIK ini sudah terdaftar. Silakan login.',
            ]);
        }

        // Cek WhatsApp sudah terdaftar
        if (Citizen::where('whatsapp', $normalizedWa)->exists()) {
            return back()->withInput()->withErrors([
                'whatsapp' => 'Nomor WhatsApp ini sudah terdaftar.',
            ]);
        }

        // Cek Email sudah terdaftar
        if (Citizen::where('email', $request->email)->exists()) {
            return back()->withInput()->withErrors([
                'email' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau login.',
            ]);
        }

        // Buat OTP 6 digit
        $otpCode = (string) random_int(100000, 999999);

        // Simpan data pendaftaran sementara di session
        Session::put('reg_pending', [
            'nik'      => $nik,
            'name'     => trim($request->name),
            'whatsapp' => $normalizedWa,
            'email'    => $request->email,
            'password' => $request->password,
            'otp'      => $otpCode,
            'otp_sent_at' => now()->timestamp,
        ]);

        // Kirim OTP via EMAIL (Gmail SMTP dengan Template Resmi)
        try {
            Mail::to($request->email)->send(
                new \App\Mail\OtpMail($otpCode, 'registration', trim($request->name), $request->email, 60)
            );
            Log::info('OTP email dikirim ke ' . $request->email . ': ' . $otpCode);
        } catch (\Exception $e) {
            Log::warning('Gagal kirim email OTP: ' . $e->getMessage());
            // Lanjutkan — OTP tetap disimpan di session dan ditampilkan di dev mode
        }

        // Tampilkan halaman OTP dengan kode (dev mode: kode tampil di page)
        return view('citizen.verify-otp', [
            'email'    => $request->email,
            'whatsapp' => $normalizedWa,
            'otp_dev'  => config('app.debug') ? $otpCode : null, // Tampilkan di dev saja
        ]);
    }

    /**
     * Proses Step 2: Verifikasi OTP → buat akun → auto-login
     * Route: POST /citizen/verify-otp
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits'   => 'Kode OTP harus 6 digit.',
        ]);

        $pending = Session::get('reg_pending');

        if (!$pending) {
            return redirect()->route('citizen.register')
                ->withErrors(['otp' => 'Sesi pendaftaran tidak ditemukan. Silakan ulangi.']);
        }

        // Cek apakah sedang dalam masa jeda keamanan (cooldown 3x gagal)
        if (isset($pending['cooldown_until']) && now()->timestamp < $pending['cooldown_until']) {
            $sisaDetik = $pending['cooldown_until'] - now()->timestamp;
            $sisaMenit = ceil($sisaDetik / 60);
            return back()->withErrors([
                'otp' => "Anda telah 3 kali salah memasukkan OTP. Demi keamanan, silakan tunggu jeda {$sisaMenit} menit ({$sisaDetik} detik) sebelum mencoba lagi."
            ])->with('cooldown_seconds', $sisaDetik);
        }

        // Cek kedaluwarsa OTP (hanya berlaku 60 detik)
        $elapsed = now()->timestamp - ($pending['otp_sent_at'] ?? 0);
        if ($elapsed > 60) {
            return back()->withErrors([
                'otp' => 'Kode OTP telah kedaluwarsa (hanya berlaku 60 detik). Silakan klik tombol "Kirim Ulang OTP" di bawah.'
            ])->with('otp_expired', true);
        }

        // Validasi kecocokan kode OTP
        if ($request->otp !== $pending['otp']) {
            $attempts = ($pending['otp_attempts'] ?? 0) + 1;
            $pending['otp_attempts'] = $attempts;

            if ($attempts >= 3) {
                // Terapkan jeda 5 menit (300 detik)
                $pending['cooldown_until'] = now()->addMinutes(5)->timestamp;
                $pending['otp_attempts'] = 0;
                Session::put('reg_pending', $pending);

                return back()->withErrors([
                    'otp' => 'Anda telah 3 kali salah memasukkan kode OTP. Akun pendaftaran dijeda selama 5 menit demi keamanan.'
                ])->with('cooldown_seconds', 300);
            }

            Session::put('reg_pending', $pending);
            $sisa = 3 - $attempts;
            return back()->withErrors([
                'otp' => "Kode OTP salah. Sisa kesempatan: {$sisa} kali lagi sebelum akun dijeda."
            ]);
        }

        // Simpan warga baru ke database
        $citizen = Citizen::create([
            'nik'            => $pending['nik'],
            'name'           => $pending['name'],
            'whatsapp'       => $pending['whatsapp'],
            'email'          => $pending['email'],
            'password'       => Hash::make($pending['password']),
            'wa_verified_at' => now(),
        ]);

        // Hapus data pending dari session
        Session::forget('reg_pending');

        // Auto-login setelah registrasi berhasil
        Session::put('citizen_logged_in', true);
        Session::put('citizen_id',   $citizen->id);
        Session::put('citizen_nik',  $citizen->nik);
        Session::put('citizen_name', $citizen->name);
        Session::put('citizen_wa',   $citizen->whatsapp);
        Session::put('citizen_rt',   $citizen->rt);
        Session::put('citizen_rw',   $citizen->rw);
        $request->session()->regenerate();

        return redirect()->route('citizen.dashboard')
            ->with('success', 'Akun berhasil dibuat! Selamat datang, ' . $citizen->name . '!');
    }

    /**
     * Kirim ulang OTP
     * Route: POST /citizen/verify-otp/resend
     */
    public function resendOtp(Request $request)
    {
        $pending = Session::get('reg_pending');

        if (!$pending) {
            return redirect()->route('citizen.register');
        }

        // Cek apakah masih dalam masa cooldown
        if (isset($pending['cooldown_until']) && now()->timestamp < $pending['cooldown_until']) {
            $sisaDetik = $pending['cooldown_until'] - now()->timestamp;
            return back()->withErrors([
                'otp' => "Akun masih dalam masa jeda keamanan. Tunggu {$sisaDetik} detik lagi sebelum dapat meminta kode baru."
            ])->with('cooldown_seconds', $sisaDetik);
        }

        // Buat OTP baru & reset percobaan
        $otpCode = (string) random_int(100000, 999999);
        $pending['otp']          = $otpCode;
        $pending['otp_sent_at']  = now()->timestamp;
        $pending['otp_attempts'] = 0;
        unset($pending['cooldown_until']);
        Session::put('reg_pending', $pending);

        // Kirim ulang OTP via EMAIL (Template Resmi)
        try {
            Mail::to($pending['email'])->send(
                new \App\Mail\OtpMail($otpCode, 'registration', $pending['name'] ?? null, $pending['email'], 60)
            );
            Log::info('OTP email dikirim ulang ke ' . $pending['email'] . ': ' . $otpCode);
        } catch (\Exception $e) {
            Log::warning('Gagal kirim ulang email OTP: ' . $e->getMessage());
        }

        return view('citizen.verify-otp', [
            'email'    => $pending['email'],
            'whatsapp' => $pending['whatsapp'],
            'otp_dev'  => config('app.debug') ? $otpCode : null,
            'resent'   => true,
        ]);
    }
}
