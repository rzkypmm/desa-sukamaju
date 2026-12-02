<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $type;
    public ?string $name;
    public string $email;
    public int $validitySeconds;

    /**
     * Create a new message instance.
     *
     * @param string $otp Kode OTP 6 digit
     * @param string $type Jenis OTP ('registration' atau 'forgot_password')
     * @param string|null $name Nama lengkap warga (jika ada)
     * @param string|null $email Alamat email tujuan
     * @param int $validitySeconds Masa berlaku OTP dalam detik (default: 60 detik)
     */
    public function __construct(string $otp, string $type = 'registration', ?string $name = null, ?string $email = null, int $validitySeconds = 60)
    {
        $this->otp = $otp;
        $this->type = $type;
        $this->name = $name;
        $this->email = $email ?? '';
        $this->validitySeconds = $validitySeconds;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->type === 'forgot_password'
            ? '🔐 Kode OTP Reset Kata Sandi — Portal Desa Sukamaju'
            : '🔐 Kode OTP Verifikasi Pendaftaran — Portal Desa Sukamaju';

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.otp',
            with: [
                'otp'             => $this->otp,
                'type'            => $this->type,
                'name'            => $this->name,
                'email'           => $this->email,
                'validitySeconds' => $this->validitySeconds,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
