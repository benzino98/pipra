<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PppProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_code',
        'slug',
        'title',
        'sector',
        'subsector',
        'lga',
        'location_description',
        'sponsoring_mda',
        'description',
        'public_rationale',
        'asset_description',
        'expected_outcomes',
        'current_stage',
        'stage_name',
        'status',
        'estimated_capital_value',
        'currency',
        'ppp_model',
        'is_featured',
        'is_open_for_investment',
        'published_at',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    protected $casts = [
        'current_stage' => 'integer',
        'estimated_capital_value' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_open_for_investment' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function milestones(): HasMany
    {
        return $this->hasMany(PppProjectMilestone::class)->orderBy('stage_number');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PppProjectDocument::class);
    }

    public function publicDocuments(): HasMany
    {
        return $this->hasMany(PppProjectDocument::class)->where('classification', 'public')->where('disclosure_approved', true);
    }

    public function disclosures(): HasMany
    {
        return $this->hasMany(PppDisclosure::class);
    }

    public function currentDisclosure(): HasOne
    {
        return $this->hasOne(PppDisclosure::class)->where('status', 'published')->latestOfMany();
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(InvestorEnquiry::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }
}
