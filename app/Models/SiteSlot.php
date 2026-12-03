<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSlot extends Model
{
    use HasFactory;

    protected $fillable = ['site_id', 'batch_id', 'total_slots', 'filled_slots', 'status'];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
