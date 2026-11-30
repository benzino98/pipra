<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PppProjectMilestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'ppp_project_id',
        'title',
        'stage_number',
        'target_date',
        'actual_date',
        'status',
        'remarks',
        'is_public',
    ];

    protected $casts = [
        'target_date' => 'date',
        'actual_date' => 'date',
        'is_public' => 'boolean',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(PppProject::class, 'ppp_project_id');
    }
}
