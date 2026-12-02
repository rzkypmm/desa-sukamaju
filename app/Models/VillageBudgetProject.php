<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageBudgetProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'village_budget_id',
        'year',
        'project_name',
        'location',
        'budget_amount',
        'source_fund',
        'status',
        'progress_percentage',
    ];

    public function budget()
    {
        return $this->belongsTo(VillageBudget::class, 'village_budget_id');
    }
}
