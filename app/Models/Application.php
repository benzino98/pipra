<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_number',
        'organisation_id',
        'user_id',
        'service_id',
        'fee_version_id',
        'form_schema_version',
        'status',
        'current_stage',
        'tracking_code',
        'project_title',
        'lga',
        'location_address',
        'coordinates_lat',
        'coordinates_lng',
        'route_length_meters',
        'pole_count',
        'mast_count',
        'form_data',
        'total_assessed_fee',
        'total_paid_fee',
        'payment_status',
        'assigned_to_user_id',
        'assigned_department',
        'submitted_at',
        'screening_started_at',
        'completeness_confirmed_at',
        'technical_review_started_at',
        'inspection_pending_at',
        'security_clearance_pending_at',
        'waiting_for_applicant_at',
        'waiting_for_external_at',
        'fee_assessed_at',
        'paid_at',
        'decision_at',
        'permit_issued_at',
        'rejected_at',
        'withdrawn_at',
        'closed_at',
        'is_clock_paused',
        'clock_paused_reason',
        'clock_paused_at',
        'elapsed_working_hours',
        'decision_notes',
        'decided_by_user_id',
    ];

    protected $casts = [
        'form_data' => 'array',
        'total_assessed_fee' => 'decimal:2',
        'total_paid_fee' => 'decimal:2',
        'submitted_at' => 'datetime',
        'screening_started_at' => 'datetime',
        'completeness_confirmed_at' => 'datetime',
        'technical_review_started_at' => 'datetime',
        'inspection_pending_at' => 'datetime',
        'security_clearance_pending_at' => 'datetime',
        'waiting_for_applicant_at' => 'datetime',
        'waiting_for_external_at' => 'datetime',
        'fee_assessed_at' => 'datetime',
        'paid_at' => 'datetime',
        'decision_at' => 'datetime',
        'permit_issued_at' => 'datetime',
        'rejected_at' => 'datetime',
        'withdrawn_at' => 'datetime',
        'closed_at' => 'datetime',
        'clock_paused_at' => 'datetime',
        'is_clock_paused' => 'boolean',
    ];

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function feeVersion(): BelongsTo
    {
        return $this->belongsTo(FeeVersion::class);
    }

    public function assignedOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by_user_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class)->latest();
    }

    public function deficiencies(): HasMany
    {
        return $this->hasMany(ApplicationDeficiency::class)->latest();
    }

    public function activeDeficiency(): HasOne
    {
        return $this->hasOne(ApplicationDeficiency::class)->where('status', 'open')->latestOfMany();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ApplicationComment::class)->oldest();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class)->latest();
    }

    public function securityClearances(): HasMany
    {
        return $this->hasMany(SecurityClearance::class)->latest();
    }

    public function feeAssessments(): HasMany
    {
        return $this->hasMany(FeeAssessment::class)->latest();
    }

    public function latestFeeAssessment(): HasOne
    {
        return $this->hasOne(FeeAssessment::class)->latestOfMany();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function permit(): HasOne
    {
        return $this->hasOne(Permit::class);
    }
}
