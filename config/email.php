<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Email & OTP Portal Desa Sukamaju
    |--------------------------------------------------------------------------
    */

    'otp_validity_seconds'    => 60,
    'resend_cooldown_seconds' => 60,
    'max_attempts'            => 3,
    'lockout_minutes'         => 5,
    'lockout_seconds'         => 300,

    'registration_subject'    => '🔐 Kode OTP Verifikasi Pendaftaran — Portal Desa Sukamaju',
    'forgot_password_subject' => '🔐 Kode OTP Reset Kata Sandi — Portal Desa Sukamaju',
];
