<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageBudgetItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'village_budget_id',
        'name',
        'amount',
        'description',
        'percentage',
        'order_num',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'percentage' => 'float',
    ];

    public function budget()
    {
        return $this->belongsTo(VillageBudget::class, 'village_budget_id');
    }

    /**
     * Helper to format amount as Rupiah (e.g. Rp 1.144.000.000)
     */
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    /**
     * Helper to format as short readable amount (e.g. Rp 1,14 Miliar, Rp 701 Juta)
     */
    public function getShortAmountAttribute()
    {
        $amt = (float) $this->amount;
        if ($amt >= 1000000000) {
            $val = round($amt / 1000000000, 2);
            return 'Rp ' . str_replace('.', ',', (string)$val) . ' Miliar';
        } elseif ($amt >= 1000000) {
            $val = round($amt / 1000000, 1);
            return 'Rp ' . str_replace('.', ',', (string)$val) . ' Juta';
        } elseif ($amt >= 1000) {
            $val = round($amt / 1000, 1);
            return 'Rp ' . str_replace('.', ',', (string)$val) . ' Ribu';
        }
        return 'Rp ' . number_format($amt, 0, ',', '.');
    }
}
