<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class CitizenController extends Controller
{
    // ==========================================================
    // SHOW LOGIN PAGE
    // ==========================================================
    public function showLogin()
    {
        if (Session::has('citizen_logged_in')) {
            return redirect()->route('citizen.submissions');
        }
        return view('citizen.login');
    }

    // ==========================================================
    // PROSES LOGIN (POST)
    // ==========================================================
    public function processLogin(Request $request)
    {
        $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
        ], [
            'identity.required' => 'Masukkan NIK atau nomor WhatsApp.',
            'password.required' => 'Masukkan kata sandi.',
        ]);

        $identity = trim($request->input('identity'));
        $password = $request->input('password');

        // Normalisasi input: hilangkan karakter non-numerik pada angka
        $cleanIdentity = preg_replace('/[\s\-\+\(\)]/', '', $identity);

        // Cari warga berdasarkan NIK, nomor WhatsApp, atau email
        $citizen = Citizen::where('nik', $cleanIdentity)
            ->orWhere('whatsapp', $cleanIdentity)
            ->orWhere('whatsapp', Citizen::normalizeWa($cleanIdentity))
            ->orWhere('email', $identity)
            ->first();

        if (!$citizen || !Hash::check($password, $citizen->password)) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'NIK/No. WhatsApp atau kata sandi tidak sesuai.']);
        }

        // Simpan session warga
        $this->refreshSession($request, $citizen);

        return redirect()->route('citizen.submissions')
            ->with('success', 'Selamat datang kembali, ' . $citizen->name . '!');
    }

    // ==========================================================
    // LOGOUT
    // ==========================================================
    public function logout(Request $request)
    {
        Session::forget([
            'citizen_logged_in',
            'citizen_id',
            'citizen_nik',
            'citizen_name',
            'citizen_wa',
            'citizen_rt',
            'citizen_rw',
            'citizen_photo',
            'citizen_doc_kk',
            'citizen_doc_ktp',
            'citizen_doc_pengantar',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('citizen.login')
            ->with('info', 'Anda telah berhasil keluar dari Portal Warga.');
    }

    // ==========================================================
    // HALAMAN PROFIL
    // ==========================================================
    public function profile()
    {
        $citizenId = Session::get('citizen_id');
        $citizen   = $citizenId ? Citizen::find($citizenId) : null;

        return view('citizen.profile', [
            'citizen'      => $citizen,
            'citizen_name' => Session::get('citizen_name', 'Warga Desa'),
            'citizen_nik'  => Session::get('citizen_nik', '-'),
            'citizen_rt'   => Session::get('citizen_rt', '-'),
            'citizen_rw'   => Session::get('citizen_rw', '-'),
            'citizen_wa'   => Session::get('citizen_wa', '-'),
        ]);
    }

    // ==========================================================
    // UPDATE PROFIL (POST)
    // ==========================================================
    public function updateProfile(Request $request)
    {
        $request->validate([
            'address'        => 'nullable|string|max:500',
            'birth_place'    => 'nullable|string|max:100',
            'birth_date'     => 'nullable|date',
            'gender'         => 'nullable|in:Laki-laki,Perempuan',
            'religion'       => 'nullable|string|max:50',
            'marital_status' => 'nullable|string|max:30',
            'photo'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $citizenId = Session::get('citizen_id');
        $citizen   = Citizen::findOrFail($citizenId);

        $data = $request->only(['address', 'birth_place', 'birth_date', 'gender', 'religion', 'marital_status']);

        // Upload foto profil
        if ($request->hasFile('photo')) {
            // Hapus foto lama
            if ($citizen->photo && Storage::disk('public')->exists($citizen->photo)) {
                Storage::disk('public')->delete($citizen->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos/citizens', 'public');
            Session::put('citizen_photo', Storage::url($data['photo']));
        }

        $citizen->update($data);
        $this->refreshSession($request, $citizen);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // ==========================================================
    // UPDATE DOKUMEN BAWAAN (POST)
    // ==========================================================
    public function updateDocuments(Request $request)
    {
        $request->validate([
            'doc_kk'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'doc_ktp'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'doc_pengantar'=> 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'doc_kk.max'        => 'File KK maksimal 5MB.',
            'doc_ktp.max'       => 'File KTP maksimal 5MB.',
            'doc_pengantar.max' => 'File Pengantar maksimal 5MB.',
        ]);

        $citizenId = Session::get('citizen_id');
        $citizen   = Citizen::findOrFail($citizenId);

        $data = [];

        // Upload KK
        if ($request->hasFile('doc_kk')) {
            if ($citizen->doc_kk && Storage::disk('public')->exists($citizen->doc_kk)) {
                Storage::disk('public')->delete($citizen->doc_kk);
            }
            $data['doc_kk']      = $request->file('doc_kk')->store('docs/citizens', 'public');
            $data['doc_kk_name'] = $request->file('doc_kk')->getClientOriginalName();
        }

        // Upload KTP
        if ($request->hasFile('doc_ktp')) {
            if ($citizen->doc_ktp && Storage::disk('public')->exists($citizen->doc_ktp)) {
                Storage::disk('public')->delete($citizen->doc_ktp);
            }
            $data['doc_ktp']      = $request->file('doc_ktp')->store('docs/citizens', 'public');
            $data['doc_ktp_name'] = $request->file('doc_ktp')->getClientOriginalName();
        }

        // Upload Surat Pengantar
        if ($request->hasFile('doc_pengantar')) {
            if ($citizen->doc_pengantar && Storage::disk('public')->exists($citizen->doc_pengantar)) {
                Storage::disk('public')->delete($citizen->doc_pengantar);
            }
            $data['doc_pengantar']      = $request->file('doc_pengantar')->store('docs/citizens', 'public');
            $data['doc_pengantar_name'] = $request->file('doc_pengantar')->getClientOriginalName();
        }

        if (!empty($data)) {
            $citizen->update($data);

            // Refresh session docs
            Session::put('citizen_doc_kk',        $citizen->fresh()->doc_kk);
            Session::put('citizen_doc_ktp',       $citizen->fresh()->doc_ktp);
            Session::put('citizen_doc_pengantar', $citizen->fresh()->doc_pengantar);
        }

        return back()->with('success_docs', 'Dokumen bawaan berhasil diperbarui!');
    }

    // ==========================================================
    // UPDATE PASSWORD (POST)
    // ==========================================================
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:6|confirmed',
        ], [
            'new_password.min'       => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $citizenId = Session::get('citizen_id');
        $citizen   = Citizen::findOrFail($citizenId);

        if (!Hash::check($request->current_password, $citizen->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])->with('tab', 'security');
        }

        $citizen->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success_password', 'Password berhasil diubah!')->with('tab', 'security');
    }

    // ==========================================================
    // HALAMAN BANTUAN
    // ==========================================================
    public function help()
    {
        return view('citizen.help', [
            'citizen_name' => Session::get('citizen_name', 'Warga Desa'),
        ]);
    }

    // ==========================================================
    // HELPER: Refresh session warga setelah login/update
    // ==========================================================
    private function refreshSession(Request $request, Citizen $citizen): void
    {
        Session::put('citizen_logged_in',   true);
        Session::put('citizen_id',          $citizen->id);
        Session::put('citizen_nik',         $citizen->nik);
        Session::put('citizen_name',        $citizen->name);
        Session::put('citizen_wa',          $citizen->whatsapp);
        Session::put('citizen_rt',          $citizen->rt);
        Session::put('citizen_rw',          $citizen->rw);
        Session::put('citizen_photo',       $citizen->photo ? Storage::url($citizen->photo) : null);
        Session::put('citizen_no_kk',       $citizen->no_kk);
        Session::put('citizen_doc_kk',      $citizen->doc_kk);
        Session::put('citizen_doc_ktp',     $citizen->doc_ktp);
        Session::put('citizen_doc_pengantar', $citizen->doc_pengantar);

        $ttl = '';
        if ($citizen->birth_place && $citizen->birth_date) {
            $ttl = trim($citizen->birth_place) . ', ' . $citizen->birth_date->format('d-m-Y');
        } elseif ($citizen->birth_place) {
            $ttl = trim($citizen->birth_place);
        } elseif ($citizen->birth_date) {
            $ttl = $citizen->birth_date->format('d-m-Y');
        }

        Session::put('citizen_gender',           $citizen->gender);
        Session::put('citizen_birth_place_date', $ttl);

        $request->session()->regenerate();
    }

    // ==========================================================
    // LUPA PASSWORD — Step 1: Form input NIK/Email
    // ==========================================================
    public function showForgotPassword()
    {
        return view('citizen.forgot-password');
    }

    // ==========================================================
    // LUPA PASSWORD — Step 2: Kirim OTP ke email
    // ==========================================================
    public function sendForgotOtp(Request $request)
    {
        $request->validate([
            'identity' => 'required|string',
        ], [
            'identity.required' => 'Masukkan NIK atau Email Anda.',
        ]);

        $identity = trim($request->identity);
        $clean = preg_replace('/[\s\-\+\(\)]/', '', $identity);

        $citizen = Citizen::where('nik', $clean)
            ->orWhere('email', $identity)
            ->orWhere('whatsapp', $clean)
            ->orWhere('whatsapp', Citizen::normalizeWa($clean))
            ->first();

        if (!$citizen) {
            return back()->withInput()->withErrors([
                'identity' => 'NIK / Email / No. WhatsApp tidak ditemukan. Pastikan Anda sudah terdaftar.',
            ]);
        }

        if (empty($citizen->email)) {
            return back()->withInput()->withErrors([
                'identity' => 'Akun ini belum memiliki email terdaftar. Hubungi petugas desa untuk bantuan reset password.',
            ]);
        }

        $otpCode = (string) random_int(100000, 999999);

        Session::put('forgot_pending', [
            'citizen_id' => $citizen->id,
            'email'      => $citizen->email,
            'otp'        => $otpCode,
            'otp_sent_at'=> now()->timestamp,
        ]);

        try {
            Mail::to($citizen->email)->send(
                new \App\Mail\OtpMail($otpCode, 'forgot_password', $citizen->name, $citizen->email, 60)
            );
            Log::info('Forgot password OTP sent to ' . $citizen->email . ': ' . $otpCode);
        } catch (\Exception $e) {
            Log::warning('Gagal kirim forgot password OTP: ' . $e->getMessage());
        }

        return redirect()->route('citizen.forgot-password.verify');
    }

    // ==========================================================
    // LUPA PASSWORD — Step 3: Form verifikasi OTP
    // ==========================================================
    public function showForgotVerify()
    {
        $pending = Session::get('forgot_pending');
        if (!$pending) {
            return redirect()->route('citizen.forgot-password');
        }

        return view('citizen.forgot-verify-otp', [
            'email'   => $pending['email'],
            'otp_dev' => config('app.debug') ? $pending['otp'] : null,
        ]);
    }

    public function verifyForgotOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6'], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits'   => 'Kode OTP harus 6 digit.',
        ]);

        $pending = Session::get('forgot_pending');

        if (!$pending) {
            return redirect()->route('citizen.forgot-password')
                ->withErrors(['otp' => 'Sesi reset password tidak ditemukan. Ulangi dari awal.']);
        }

        // Cek jeda keamanan jika sudah 3x salah
        if (isset($pending['cooldown_until']) && now()->timestamp < $pending['cooldown_until']) {
            $sisaDetik = $pending['cooldown_until'] - now()->timestamp;
            $sisaMenit = ceil($sisaDetik / 60);
            return back()->withErrors([
                'otp' => "Anda telah 3 kali salah memasukkan OTP. Demi keamanan, silakan tunggu jeda {$sisaMenit} menit ({$sisaDetik} detik) sebelum mencoba lagi."
            ])->with('cooldown_seconds', $sisaDetik);
        }

        // Cek expired (hanya berlaku 60 detik)
        $elapsed = now()->timestamp - ($pending['otp_sent_at'] ?? 0);
        if ($elapsed > 60) {
            return back()->withErrors([
                'otp' => 'Kode OTP telah kedaluwarsa (hanya berlaku 60 detik). Silakan klik "Kirim Ulang OTP" di bawah.'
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
                Session::put('forgot_pending', $pending);

                return back()->withErrors([
                    'otp' => 'Anda telah 3 kali salah memasukkan kode OTP. Akun dijeda selama 5 menit demi keamanan.'
                ])->with('cooldown_seconds', 300);
            }

            Session::put('forgot_pending', $pending);
            $sisa = 3 - $attempts;
            return back()->withErrors([
                'otp' => "Kode OTP salah. Sisa kesempatan: {$sisa} kali lagi sebelum jeda keamanan."
            ]);
        }

        Session::put('forgot_verified', true);
        return redirect()->route('citizen.reset-password');
    }

    public function resendForgotOtp()
    {
        $pending = Session::get('forgot_pending');
        if (!$pending) {
            return redirect()->route('citizen.forgot-password');
        }

        // Cek apakah masih dalam masa cooldown
        if (isset($pending['cooldown_until']) && now()->timestamp < $pending['cooldown_until']) {
            $sisaDetik = $pending['cooldown_until'] - now()->timestamp;
            return back()->withErrors([
                'otp' => "Akun masih dalam masa jeda keamanan. Tunggu {$sisaDetik} detik lagi sebelum meminta kode baru."
            ])->with('cooldown_seconds', $sisaDetik);
        }

        $otpCode = (string) random_int(100000, 999999);
        $pending['otp']          = $otpCode;
        $pending['otp_sent_at']  = now()->timestamp;
        $pending['otp_attempts'] = 0;
        unset($pending['cooldown_until']);
        Session::put('forgot_pending', $pending);

        try {
            Mail::to($pending['email'])->send(
                new \App\Mail\OtpMail($otpCode, 'forgot_password', null, $pending['email'], 60)
            );
        } catch (\Exception $e) {
            Log::warning('Gagal kirim ulang forgot OTP: ' . $e->getMessage());
        }

        return redirect()->route('citizen.forgot-password.verify')->with('resent', true);
    }

    // ==========================================================
    // LUPA PASSWORD — Step 4: Form set password baru
    // ==========================================================
    public function showResetPassword()
    {
        if (!Session::get('forgot_verified') || !Session::get('forgot_pending')) {
            return redirect()->route('citizen.forgot-password');
        }
        return view('citizen.reset-password');
    }

    public function processResetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed',
                function ($attr, $val, $fail) {
                    if (!preg_match('/[A-Z]/', $val)) {
                        $fail('Kata sandi harus memiliki minimal satu huruf besar (A-Z).');
                    }
                }],
        ], [
            'password.required'  => 'Kata sandi baru wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $pending = Session::get('forgot_pending');
        if (!$pending || !Session::get('forgot_verified')) {
            return redirect()->route('citizen.forgot-password')
                ->withErrors(['password' => 'Sesi tidak valid. Ulangi proses reset.']);
        }

        $citizen = Citizen::find($pending['citizen_id']);
        if (!$citizen) {
            return redirect()->route('citizen.forgot-password')
                ->withErrors(['password' => 'Akun tidak ditemukan.']);
        }

        $citizen->update(['password' => Hash::make($request->password)]);
        Session::forget(['forgot_pending', 'forgot_verified']);

        return redirect()->route('citizen.login')
            ->with('success', 'Password berhasil direset! Silakan login dengan kata sandi baru Anda.');
    }
}
