<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiEditLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'proposal_id',
        'file_path',
        'backup_path',
        'action',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function proposal()
    {
        return $this->belongsTo(AiEditProposal::class, 'proposal_id');
    }
}
