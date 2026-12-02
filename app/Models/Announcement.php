<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'type',
        'event_date',
        'event_end_date',
        'location',
        'image',
        'is_active',
        'send_email',
    ];

    protected $casts = [
        'event_date'     => 'datetime',
        'event_end_date' => 'datetime',
        'is_active'      => 'boolean',
        'send_email'     => 'boolean',
    ];

    /**
     * Dapatkan daftar seluruh email unik warga & pengguna yang terdaftar di sistem.
     */
    public static function getRegisteredRecipients(): \Illuminate\Support\Collection
    {
        $citizenEmails = Citizen::whereNotNull('email')
            ->where('email', '!=', '')
            ->pluck('email');

        $userEmails = User::whereNotNull('email')
            ->where('email', '!=', '')
            ->pluck('email');

        return $citizenEmails->merge($userEmails)
            ->unique()
            ->filter(fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->values();
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function (Announcement $announcement) {
            if ($announcement->send_email) {
                try {
                    $prefix = match ($announcement->type) {
                        'event'    => '[Event Desa] ',
                        'posyandu' => '[Jadwal Posyandu] ',
                        default    => '[Pengumuman Resmi] ',
                    };
                    $subject = $prefix . $announcement->title;

                    $recipients = static::getRegisteredRecipients();

                    if ($recipients->isNotEmpty()) {
                        foreach ($recipients as $email) {
                            try {
                                Mail::to($email)->send(
                                    new \App\Mail\AnnouncementMail($announcement, $subject)
                                );
                            } catch (\Throwable $err) {
                                \Illuminate\Support\Facades\Log::warning("Gagal kirim email pengumuman ke {$email}: " . $err->getMessage());
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    Log::error('Announcement email failed: ' . $e->getMessage());
                }
            }
        });
    }
}
