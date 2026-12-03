<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Placement extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'site_id',
        'batch_id',
        'schedule',
        'required_hours',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'required_hours' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function logs()
    {
        return $this->hasMany(DailyLog::class, 'student_id');
    }
}
