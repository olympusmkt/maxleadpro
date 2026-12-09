<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;

class AiMediaJob extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'conversation_id',
        'proposal_id',
        'generated_page_id',
        'kind',
        'status',
        'provider',
        'profile',
        'model',
        'prompt',
        'params',
        'target_key',
        'label',
        'remote_id',
        'polling_url',
        'result_media_id',
        'reused_asset_id',
        'media_kit_id',
        'cache_key',
        'estimated_cost',
        'budget_cap',
        'url',
        'error',
        'usage',
        'cost',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'params' => 'array',
        'usage' => 'array',
        'cost' => 'float',
        'estimated_cost' => 'float',
        'budget_cap' => 'float',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function conversation()
    {
        return $this->belongsTo(AiConversation::class, 'conversation_id');
    }

    public function proposal()
    {
        return $this->belongsTo(AiEditProposal::class, 'proposal_id');
    }

    public function page()
    {
        return $this->belongsTo(GeneratedPage::class, 'generated_page_id');
    }

    public function asset()
    {
        return $this->belongsTo(MediaAsset::class, 'result_media_id');
    }

    public function isFinished(): bool
    {
        return in_array($this->status, ['completed', 'failed', 'cancelled'], true);
    }
}
