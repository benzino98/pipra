<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvestorEnquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'ppp_project_id',
        'organisation_name',
        'contact_person',
        'email',
        'phone',
        'country',
        'sector_of_interest',
        'enquiry_type',
        'message',
        'status',
        'assigned_to_user_id',
        'internal_notes',
        'replied_at',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(PppProject::class, 'ppp_project_id');
    }

    public function assignedOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }
}
