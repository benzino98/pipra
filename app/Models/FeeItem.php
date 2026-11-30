<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'fee_version_id',
        'name',
        'code',
        'fee_type',
        'base_amount',
        'unit_label',
        'collecting_agency',
        'conditions',
        'is_mandatory',
    ];

    protected $casts = [
        'base_amount' => 'decimal:2',
        'is_mandatory' => 'boolean',
    ];

    public function feeVersion(): BelongsTo
    {
        return $this->belongsTo(FeeVersion::class);
    }
}
