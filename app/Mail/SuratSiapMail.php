<?php

namespace App\Mail;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SuratSiapMail extends Mailable
{
    use Queueable, SerializesModels;

    public Submission $submission;

    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }

    public function envelope(): Envelope
    {
        $jenisSurat = $this->submission->letter_type ?? 'Surat';
        $nomorSurat = $this->submission->nomor_surat ?? '-';

        return new Envelope(
            subject: "✅ Surat {$jenisSurat} Selesai — Siap Diunduh ({$nomorSurat})",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.surat-siap',
            with: [
                'submission' => $this->submission,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
