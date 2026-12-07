<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;

class TrainingLog extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'module_slug',
        'step_slug',
        'event_type',
        'xp_delta',
        'description',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
