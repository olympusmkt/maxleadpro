<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;

class MediaAsset extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'category',
        'path',
        'url',
        'mime',
        'size',
        'width',
        'height',
        'uploaded_by',
        'source',
        'ai_media_job_id',
        'media_kit_id',
        'reusable',
        'license',
        'prompt_hash',
        'model',
        'cost',
        'meta',
    ];

    protected $casts = [
        'size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
        'reusable' => 'boolean',
        'cost' => 'float',
        'meta' => 'array',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function aiJob()
    {
        return $this->belongsTo(AiMediaJob::class, 'ai_media_job_id');
    }
}
