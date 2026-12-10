<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;

class CustomTemplate extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'slug',
        'name',
        'category',
        'badge',
        'description',
        'accent',
        'surface',
        'icon',
        'base_template',
        'skill_id',
        'blade_path',
        'default_copy',
        'custom_variables',
        'created_by',
    ];

    protected $casts = [
        'default_copy' => 'array',
        'custom_variables' => 'array',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
