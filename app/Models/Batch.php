<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = ['term', 'start_date', 'end_date', 'status'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function siteSlots()
    {
        return $this->hasMany(SiteSlot::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
