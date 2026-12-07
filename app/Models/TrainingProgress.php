<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;

class TrainingProgress extends Model
{
    use HasTenant;

    protected $table = 'training_progress';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'module_slug',
        'step_slug',
        'status',
        'xp_earned',
        'assertiveness_score',
        'quiz_correct',
        'attempts',
        'backtracks_count',
        'difficulty_flagged',
        'difficulty_note',
        'time_spent_seconds',
        'completed_at',
    ];

    protected $casts = [
        'quiz_correct' => 'boolean',
        'difficulty_flagged' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
