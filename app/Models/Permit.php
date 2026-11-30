<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Permit extends Model
{
    use HasFactory;

    protected $fillable = [
        'permit_number',
        'application_id',
        'organisation_id',
        'service_id',
        'issue_date',
        'expiry_date',
        'status',
        'issued_by_user_id',
        'verification_token',
        'verification_url',
        'permit_pdf_path',
        'conditions',
        'assets_covered',
        'renewal_count',
        'last_renewed_at',
        'suspension_reason',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'last_renewed_at' => 'date',
        'conditions' => 'array',
        'assets_covered' => 'array',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_user_id');
    }

    public function isValid(): bool
    {
        return $this->status === 'active' && $this->expiry_date->isFuture();
    }
}
