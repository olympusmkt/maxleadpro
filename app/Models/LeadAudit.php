<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadAudit extends Model
{
    protected $fillable = [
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
