<?php

namespace App\Mail;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SuratDitolakMail extends Mailable
{
    use Queueable, SerializesModels;

    public Submission $submission;
    public string $note;

    public function __construct(Submission $submission, ?string $note = null)
    {
        $this->submission = $submission;
        $this->note = $note ?? $submission->note ?? 'Berkas permohonan belum memenuhi syarat administrasi.';
    }

    public function envelope(): Envelope
    {
        $jenisSurat = $this->submission->letter_type ?? 'Surat';
        $regId = $this->submission->registration_id ?? '';

        return new Envelope(
            subject: "⚠️ Perbaikan Berkas Permohonan {$jenisSurat} — {$regId}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.surat-ditolak',
            with: [
                'submission' => $this->submission,
                'note'       => $this->note,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

