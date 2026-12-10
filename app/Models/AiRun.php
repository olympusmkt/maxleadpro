<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;

class AiRun extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'conversation_id',
        'generated_page_id',
        'kind',
        'mode',
        'status',
        'prompt',
        'reply',
        'provider',
        'model',
        'tokens_in',
        'tokens_out',
        'tokens_total',
        'cost_usd',
        'cost_brl',
        'duration_ms',
        'error',
        'result',
        'meta',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'result' => 'array',
        'meta' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'cost_usd' => 'float',
        'cost_brl' => 'float',
    ];

    public function conversation()
    {
        return $this->belongsTo(AiConversation::class, 'conversation_id');
    }

    public function page()
    {
        return $this->belongsTo(GeneratedPage::class, 'generated_page_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function steps()
    {
        return $this->hasMany(AiRunStep::class, 'run_id')->orderBy('sequence');
    }

    public function proposals()
    {
        return $this->hasMany(AiEditProposal::class, 'run_id');
    }
}
