<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotFaq extends Model
{
    protected $fillable = [
        'question_label',
        'keywords',
        'reply',
        'is_quick_chip',
        'order_num',
        'is_active',
    ];

    protected $casts = [
        'is_quick_chip' => 'boolean',
        'is_active' => 'boolean',
        'order_num' => 'integer',
    ];

    /**
     * Get keywords as an array for client-side JS matching.
     */
    public function getKeywordsArrayAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $this->keywords))));
    }
}
