<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebTraffic extends Model
{
    use HasFactory;

    protected $table = 'web_traffics';

    protected $fillable = [
        'date',
        'visitors_count',
        'nik_checks_count',
        'submissions_count',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Helper untuk mencatat trafik harian
     */
    public static function recordVisit(string $type = 'visit'): void
    {
        $today = now()->format('Y-m-d');
        $traffic = self::firstOrCreate(['date' => $today], [
            'visitors_count'    => 0,
            'nik_checks_count'  => 0,
            'submissions_count' => 0,
        ]);

        if ($type === 'visit') {
            $traffic->increment('visitors_count');
        } elseif ($type === 'nik_check') {
            $traffic->increment('nik_checks_count');
        } elseif ($type === 'submission') {
            $traffic->increment('submissions_count');
        }
    }
}
