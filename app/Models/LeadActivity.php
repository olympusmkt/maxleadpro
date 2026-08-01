<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTenant;

class LeadActivity extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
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
