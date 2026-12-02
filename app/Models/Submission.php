<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    use HasFactory;

    #[Hidden(['kk_file', 'ktp_file', 'pengantar_file', 'foto_usaha'])]
    protected $fillable = [
        'user_id',
        'letter_type',
        'ktp_type',
        'nik',
        'no_kk',
        'name',
        'gender',
        'birth_place_date',
        'warga_negara',
        'whatsapp',
        'email',
        'rt_rw',
        'alamat',
        'purpose',
        'kk_file',
        'ktp_file',
        'pengantar_file',
        'registration_id',
        'status',
        'note',
        // Tindak Lanjut (diisi admin saat verifikasi)
        'tgl_mulai_berlaku',
        'tgl_akhir_berlaku',
        'nomor_surat',
        'tanggal_surat',
        'penandatangan',
        'warga_negara',
        'catatan',
        // Kelengkapan SKU (Surat Keterangan Usaha)
        'jenis_usaha',
        'berdiri_sejak',
        'lokasi_usaha',
        'foto_usaha',
        // Kelengkapan Domisili & Identitas
        'agama',
        'alamat_ktp',
        'alamat_domisili',
    ];


    protected $appends = ['kk_file_url', 'ktp_file_url', 'pengantar_file_url', 'foto_usaha_url'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class, 'nik', 'nik');
    }

    public function getKkFileUrlAttribute(): ?string
    {
        return $this->kk_file ? asset('storage/' . $this->kk_file) : null;
    }

    public function getKtpFileUrlAttribute(): ?string
    {
        return $this->ktp_file ? asset('storage/' . $this->ktp_file) : null;
    }

    public function getPengantarFileUrlAttribute(): ?string
    {
        return $this->pengantar_file ? asset('storage/' . $this->pengantar_file) : null;
    }

    public function getFotoUsahaUrlAttribute(): ?string
    {
        return $this->foto_usaha ? asset('storage/' . $this->foto_usaha) : null;
    }

    /**
     * Dapatkan kode klasifikasi surat berdasarkan jenis surat
     */
    public static function getPrefixForLetterType(?string $letterType): string
    {
        $lower = strtolower($letterType ?? '');

        if (str_contains($lower, 'tidak mampu') || 
            str_contains($lower, 'sktm') || 
            str_contains($lower, 'keluarga miskin') ||
            str_contains($lower, 'miskin')) {
            return '400.7.24';
        }

        if (str_contains($lower, 'usaha') || str_contains($lower, 'sku')) {
            return '400.10.5';
        }

        // Default untuk Surat Keterangan Domisili dan surat umum lainnya
        return '400.12.2.1';
    }

    /**
     * Dapatkan nomor urut surat keluar berikutnya (urutan keberapa surat keluar)
     */
    public static function getNextNomorUrut(): int
    {
        $submissions = self::whereNotNull('nomor_surat')->pluck('nomor_surat');
        $max = 0;
        foreach ($submissions as $no) {
            if (preg_match('/\/(\d+)\//', $no, $matches)) {
                $val = (int) $matches[1];
                if ($val > $max) {
                    $max = $val;
                }
            }
        }

        $verifiedCount = self::where('status', 'verified')->whereNotNull('nomor_surat')->count();
        return max($max, $verifiedCount) + 1;
    }

    /**
     * Generate format nomor surat resmi otomatis:
     * Format: {prefix}/{urutan_surat}/-Umum
     * Contoh: 400.12.2.1/03/-Umum
     */
    public static function generateNextNomorSurat(?string $letterType = null): string
    {
        $prefix = self::getPrefixForLetterType($letterType);
        $nextNum = self::getNextNomorUrut();
        $paddedNum = sprintf('%02d', $nextNum);

        return "{$prefix}/{$paddedNum}/-Umum";
    }
}

