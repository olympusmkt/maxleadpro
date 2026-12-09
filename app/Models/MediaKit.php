<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;

class MediaKit extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'slug',
        'sector_slug',
        'style_key',
        'name',
        'status',
        'slots',
        'source',
        'license',
        'model_image',
        'model_video',
        'cost_total',
        'created_by',
        'approved_at',
    ];

    protected $casts = [
        'slots' => 'array',
        'cost_total' => 'float',
        'approved_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
