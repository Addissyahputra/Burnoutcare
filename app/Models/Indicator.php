<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Indicator extends Model
{
    protected $fillable = [
        'dimension_id',
        'code',
        'name',
    ];

    public function dimension(): BelongsTo
    {
        return $this->belongsTo(Dimension::class);
    }

    public function expertWeight(): HasOne
    {
        return $this->hasOne(ExpertWeight::class);
    }

    public function screeningDetails(): HasMany
    {
        return $this->hasMany(ScreeningDetail::class);
    }
}
