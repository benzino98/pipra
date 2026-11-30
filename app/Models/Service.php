<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'code',
        'name',
        'slug',
        'summary',
        'description',
        'applicant_category',
        'target_sla_days',
        'validity_months',
        'legal_basis',
        'responsible_unit',
        'required_gates',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'required_gates' => 'array',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(ServiceRequirement::class)->orderBy('sort_order');
    }

    public function activeFormSchema(): HasOne
    {
        return $this->hasOne(ServiceFormSchema::class)->where('is_active', true)->latestOfMany();
    }

    public function formSchemas(): HasMany
    {
        return $this->hasMany(ServiceFormSchema::class);
    }

    public function feeVersions(): HasMany
    {
        return $this->hasMany(FeeVersion::class);
    }

    public function currentFeeVersion(): HasOne
    {
        return $this->hasOne(FeeVersion::class)->where('status', 'approved')->latestOfMany();
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
