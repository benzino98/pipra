<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeAssessmentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'fee_assessment_id',
        'fee_item_id',
        'name',
        'fee_type',
        'unit_rate',
        'quantity',
        'total_amount',
        'beneficiary_agency',
    ];

    protected $casts = [
        'unit_rate' => 'decimal:2',
        'quantity' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function feeAssessment(): BelongsTo
    {
        return $this->belongsTo(FeeAssessment::class);
    }

    public function feeItem(): BelongsTo
    {
        return $this->belongsTo(FeeItem::class);
    }
}
