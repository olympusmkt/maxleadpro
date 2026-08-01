<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTenant;

class MessageTemplate extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'scenario',
        'content',
        'usage_count',
        'is_active',
    ];
}
