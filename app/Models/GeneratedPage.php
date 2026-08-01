<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneratedPage extends Model
{
    protected $fillable = [
        'lead_id',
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
}
