<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;

class TrainingQuestion extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'module_slug',
        'step_slug',
        'screen_context',
        'category',
        'priority',
        'question',
        'status',
        'answer',
        'answered_by',
        'answered_at',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answerer()
    {
        return $this->belongsTo(User::class, 'answered_by');
    }
}
