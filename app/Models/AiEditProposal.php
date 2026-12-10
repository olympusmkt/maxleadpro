<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;

class AiEditProposal extends Model
{
    use HasTenant;

    protected $fillable = [
        'conversation_id',
        'message_id',
        'run_id',
        'tenant_id',
        'kind',
        'status',
        'summary',
        'payload',
        'diff',
        'error',
        'applied_by',
        'applied_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'applied_at' => 'datetime',
    ];

    public function conversation()
    {
        return $this->belongsTo(AiConversation::class, 'conversation_id');
    }

    public function logs()
    {
        return $this->hasMany(AiEditLog::class, 'proposal_id');
    }

    public function run()
    {
        return $this->belongsTo(AiRun::class, 'run_id');
    }
}
