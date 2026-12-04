<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DtrUpload extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'week_start',
        'week_end',
        'photo_url',
        'status',
        'verified_by',
        'verified_at',
        'notes',
    ];

    protected $casts = [
        'week_start' => 'date',
        'week_end' => 'date',
        'verified_at' => 'datetime',
        'status' => 'string',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
