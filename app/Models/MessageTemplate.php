<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    protected $fillable = [
        'scenario',
        'content',
        'usage_count',
        'is_active',
    ];
}
