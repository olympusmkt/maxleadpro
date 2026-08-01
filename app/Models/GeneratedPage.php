<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTenant;

class GeneratedPage extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'lead_id',
        'operator_id',
        'template_name',
        'copy_data',
        'status',
    ];

    protected $casts = [
        'copy_data' => 'array',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }
}
