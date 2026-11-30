<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PppProjectDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'ppp_project_id',
        'title',
        'document_category',
        'file_path',
        'file_size',
        'mime_type',
        'classification',
        'disclosure_approved',
        'approved_by_user_id',
        'published_at',
    ];

    protected $casts = [
        'disclosure_approved' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(PppProject::class, 'ppp_project_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }
}
