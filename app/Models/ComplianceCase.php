<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplianceCase extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_number',
        'permit_id',
        'organisation_id',
        'title',
        'infrastructure_type',
        'location_address',
        'lga',
        'violation_type',
        'status',
        'opened_by_user_id',
        'findings',
        'actions_taken',
        'penalty_amount',
    ];

    protected $casts = [
        'penalty_amount' => 'decimal:2',
    ];

    public function permit(): BelongsTo
    {
        return $this->belongsTo(Permit::class);
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function openedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'opened_by_user_id');
    }
}
