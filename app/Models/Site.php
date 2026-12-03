<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'contact_person',
        'contact_email',
        'contact_phone',
        'address',
        'schedule',
        'allowance',
        'allowance_amount',
        'moa_status',
        'moa_validity_date',
        'notes_from_past_batches',
        'created_by',
        'is_archived',
    ];

    protected $casts = [
        'allowance' => 'boolean',
        'allowance_amount' => 'decimal:2',
        'is_archived' => 'boolean',
        'moa_validity_date' => 'date',
    ];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'site_courses');
    }

    public function slots()
    {
        return $this->hasMany(SiteSlot::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
