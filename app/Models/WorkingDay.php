<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkingDay extends Model
{
    use HasFactory;

    protected $table = 'working_days_and_holidays';

    protected $fillable = [
        'date',
        'is_holiday',
        'holiday_name',
        'is_weekend',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'is_holiday' => 'boolean',
        'is_weekend' => 'boolean',
    ];
}
