<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApplicationDeficiency extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'issued_by_user_id',
        'deficiency_type',
        'title',
        'description',
        'required_action',
        'due_date',
        'status',
        'applicant_response',
        'responded_at',
        'resolved_by_user_id',
        'resolved_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'responded_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_user_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by_user_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class, 'deficiency_id');
    }
}
