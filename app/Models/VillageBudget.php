<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageBudget extends Model
{
    use HasFactory;

    protected $fillable = [
        'year',
        'title',
        'total_revenue',
        'revenue_source',
        'development_budget',
        'development_details',
        'development_percentage',
        'empowerment_budget',
        'empowerment_details',
        'empowerment_percentage',
        'description',
        'is_active',
    ];

    public function projects()
    {
        return $this->hasMany(VillageBudgetProject::class, 'village_budget_id');
    }

    public function items()
    {
        return $this->hasMany(VillageBudgetItem::class, 'village_budget_id')->orderBy('order_num')->orderBy('id');
    }

    /**
     * Recalculates the percentage for each budget item based on total amount
     */
    public function recalculatePercentages()
    {
        $items = $this->items()->get();
        $total = $items->sum('amount');

        if ($total > 0) {
            foreach ($items as $item) {
                $pct = round(($item->amount / $total) * 100, 1);
                $item->update(['percentage' => $pct]);
            }
            $this->update([
                'total_revenue' => 'Rp ' . number_format($total, 0, ',', '.')
            ]);
        } else {
            foreach ($items as $item) {
                $item->update(['percentage' => 0]);
            }
            $this->update([
                'total_revenue' => 'Rp 0'
            ]);
        }
    }

    public static function getActiveBudget()
    {
        $budget = static::where('is_active', true)->latest('year')->first();

        if (!$budget) {
            $budget = static::create([
                'year' => (int)date('Y'),
                'title' => 'Transparansi APBDes ' . date('Y'),
                'total_revenue' => 'Rp 0',
                'revenue_source' => 'Dana Desa',
                'description' => 'Laporan Anggaran Pendapatan dan Belanja Desa Sukamaju sebagai bentuk transparansi dan akuntabilitas publik kepada seluruh warga.',
                'is_active' => true,
            ]);
        }

        return $budget;
    }
}
