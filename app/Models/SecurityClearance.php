<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityClearance extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'clearance_reference',
        'external_agency',
        'agency_tracking_reference',
        'liaison_user_id',
        'requested_at',
        'status',
        'outcome_date',
        'notes',
        'clearance_doc_path',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'outcome_date' => 'date',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function liaison(): BelongsTo
    {
        return $this->belongsTo(User::class, 'liaison_user_id');
    }
}
