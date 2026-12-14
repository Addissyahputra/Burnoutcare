<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Screening extends Model
{
    protected $fillable = [
        'respondent_id',
        'screening_date',
    ];

    protected function casts(): array
    {
        return [
            'screening_date' => 'datetime',
        ];
    }

    public function respondent(): BelongsTo
    {
        return $this->belongsTo(Respondent::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(ScreeningDetail::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(ScreeningResult::class);
    }
}
