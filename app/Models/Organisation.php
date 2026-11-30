<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Organisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'rc_number',
        'tin',
        'org_type',
        'email',
        'phone',
        'registered_address',
        'lga',
        'state',
        'country',
        'status',
        'is_verified',
        'verified_at',
        'verified_by',
        'notes',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    /**
     * Human-readable KYC status derived from is_verified and document state.
     */
    public function getKycStatusAttribute(): string
    {
        if ($this->is_verified) return 'approved';
        if ($this->kycDocuments()->where('status', 'rejected')->exists()) return 'rejected';
        if ($this->kycDocuments()->exists()) return 'under_review';
        return 'pending';
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'organisation_users')
            ->withPivot('role', 'is_primary_contact')
            ->withTimestamps();
    }

    public function kycDocuments(): HasMany
    {
        return $this->hasMany(OrganisationKycDocument::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function permits(): HasMany
    {
        return $this->hasMany(Permit::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
