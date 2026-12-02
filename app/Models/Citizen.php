<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citizen extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'no_kk',
        'name',
        'email',
        'whatsapp',
        'rt',
        'rw',
        'password',
        'wa_verified_at',
        // Foto profil
        'photo',
        // Dokumen bawaan
        'doc_kk',
        'doc_kk_name',
        'doc_ktp',
        'doc_ktp_name',
        'doc_pengantar',
        'doc_pengantar_name',
        // Data kependudukan
        'address',
        'birth_place',
        'birth_date',
        'gender',
        'religion',
        'marital_status',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'wa_verified_at' => 'datetime',
        'birth_date'     => 'date',
    ];

    /**
     * Normalize WhatsApp number to local format (08xx)
     */
    public static function normalizeWa(string $wa): string
    {
        $wa = preg_replace('/[\s\-\+\(\)]/', '', $wa);
        // Convert 628xx → 08xx
        if (str_starts_with($wa, '628')) {
            $wa = '0' . substr($wa, 2);
        }
        return $wa;
    }
}
