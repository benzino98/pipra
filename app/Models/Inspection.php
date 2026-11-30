<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'inspection_number',
        'inspection_type',
        'scheduled_at',
        'inspector_user_id',
        'status',
        'location_address',
        'site_contact_name',
        'site_contact_phone',
        'actual_latitude',
        'actual_longitude',
        'findings_summary',
        'recommendation',
        'checklist_results',
        'evidence_photos',
        'report_file_path',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
        'checklist_results' => 'array',
        'evidence_photos' => 'array',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_user_id');
    }
}
