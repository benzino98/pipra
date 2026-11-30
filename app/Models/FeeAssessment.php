<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'assessment_number',
        'subtotal',
        'penalties',
        'waivers',
        'total_amount',
        'status',
        'due_date',
        'assessed_by_user_id',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'penalties' => 'decimal:2',
        'waivers' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(FeeAssessmentItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by_user_id');
    }
}
