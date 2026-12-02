<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class LiveChatSession extends Model
{
    protected $fillable = [
        'session_code',
        'queue_number',
        'queue_code',
        'citizen_id',
        'citizen_name',
        'citizen_whatsapp',
        'citizen_nik',
        'purpose',
        'operator_id',
        'operator_name',
        'status',
        'queued_at',
        'started_at',
        'closed_at',
    ];

    protected $casts = [
        'queued_at'  => 'datetime',
        'started_at' => 'datetime',
        'closed_at'  => 'datetime',
        'queue_number' => 'integer',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(LiveChatMessage::class, 'session_id')->orderBy('id', 'asc');
    }

    /**
     * Generate the next ticket code for today (format: e.g. sep-16092026-01 / okt-12102026-01).
     */
    public static function nextQueue(): array
    {
        $today = Carbon::today();
        $latest = static::whereDate('created_at', $today)->max('queue_number') ?? 0;
        $nextNumber = $latest + 1;

        $monthNames = [
            1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR', 5 => 'MEI', 6 => 'JUN',
            7 => 'JUL', 8 => 'AGU', 9 => 'SEP', 10 => 'OKT', 11 => 'NOV', 12 => 'DES'
        ];
        $monthPrefix = $monthNames[$today->month] ?? strtoupper($today->format('M'));
        $ticketCode = $monthPrefix . '-' . $today->format('dmY') . '-' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
        $sessionCode = 'CS-' . $ticketCode;

        return [
            'queue_number' => $nextNumber,
            'queue_code'   => $ticketCode,
            'session_code' => $sessionCode,
        ];
    }

    /**
     * Calculate how many people are ahead in the queue.
     */
    public function getQueuePositionAttribute(): int
    {
        if ($this->status !== 'queued') {
            return 0;
        }

        return static::where('status', 'queued')
            ->where('id', '<', $this->id)
            ->count() + 1;
    }
}
