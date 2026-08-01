<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTenant;

class LeadAudit extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'operator_id',
        'batch_id',
        'place_id',
        'name',
        'search_query',
        'status',
    ];

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }
}
