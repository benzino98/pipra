<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PppDisclosure extends Model
{
    use HasFactory;

    protected $fillable = [
        'ppp_project_id',
        'version',
        'disclosure_data',
        'status',
        'reviewed_by_user_id',
        'approved_at',
        'published_at',
        'redaction_notes',
    ];

    protected $casts = [
        'disclosure_data' => 'array',
        'approved_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(PppProject::class, 'ppp_project_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_user_id');
    }
}
