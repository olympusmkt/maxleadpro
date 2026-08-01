<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadActivity extends Model
{
    protected $fillable = [
        'lead_id',
        'description',
        'old_status',
        'new_status',
    ];

    /**
     * Relationship to the Lead.
     */
    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
