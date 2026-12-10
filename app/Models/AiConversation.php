<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;

class AiConversation extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'generated_page_id',
        'title',
        'mode',
        'context',
    ];

    protected $casts = [
        'context' => 'array',
    ];

    public function messages()
    {
        return $this->hasMany(AiMessage::class, 'conversation_id')->orderBy('id');
    }

    public function proposals()
    {
        return $this->hasMany(AiEditProposal::class, 'conversation_id')->orderByDesc('id');
    }

    public function runs()
    {
        return $this->hasMany(AiRun::class, 'conversation_id')->orderByDesc('id');
    }

    public function page()
    {
        return $this->belongsTo(GeneratedPage::class, 'generated_page_id');
    }
}
