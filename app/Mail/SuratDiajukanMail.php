<?php

namespace App\Mail;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SuratDiajukanMail extends Mailable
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
        $regId = $this->submission->registration_id ?? '-';

        return new Envelope(
            subject: "📩 Permohonan {$jenisSurat} Diterima — ID: {$regId}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.surat-diajukan',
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
