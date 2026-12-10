<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiRunStep extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'run_id',
        'sequence',
        'phase',
        'title',
        'detail',
        'status',
        'duration_ms',
        'meta',
        'created_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'created_at' => 'datetime',
    ];

    public function run()
    {
        return $this->belongsTo(AiRun::class, 'run_id');
    }
}
