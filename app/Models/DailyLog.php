<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'log_date',
        'time_in',
        'time_out',
        'hours',
        'category_tags',
        'notes',
        'photo_url',
        'is_offline',
    ];

    protected $casts = [
        'log_date' => 'date',
        'time_in' => 'datetime',
        'time_out' => 'datetime',
        'hours' => 'decimal:2',
        'is_offline' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
