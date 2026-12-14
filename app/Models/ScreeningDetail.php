<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScreeningDetail extends Model
{
    protected $fillable = [
        'screening_id',
        'indicator_id',
        'user_weight',
        'cf_value',
    ];

    protected function casts(): array
    {
        return [
            'user_weight' => 'decimal:2',
            'cf_value' => 'decimal:4',
        ];
    }

    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(Indicator::class);
    }
}
