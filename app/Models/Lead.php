<?php

namespace App\Models;

use App\Models\Traits\HasTenant;
use App\Services\LeadIntelligenceService;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasTenant;

    protected $fillable = [
        'tenant_id',
        'search_query',
        'place_id',
        'name',
        'email',
        'phone',
        'address',
        'website',
        'aqc',
        'profile_score',
        'awareness_level',
        'priority_tier',
        'score_breakdown',
        'normalized_phone',
        'normalized_domain',
        'rating',
        'reviews_count',
        'niche',
        'ddd',
        'website_type',
        'prospecting_status',
        'whatsapp_last_contact_at',
        'ticket_value',
        'contract_file',
        'contract_status',
        'contract_notes',
        'contract_started_at',
        'contract_duration_months',
        'operator_id',
        'batch_id',
        'scraped_markdown',
        'manual_page_required',
        'fbp',
        'fbc',
        'gclid',
        'fbclid',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_content',
        'utm_term',
        'source_url',
        'tracking_event_id',
        'sst_last_dispatched_at',
    ];

    protected $casts = [
        'whatsapp_last_contact_at' => 'datetime',
        'ticket_value' => 'decimal:2',
        'sst_last_dispatched_at' => 'datetime',
        'score_breakdown' => 'array',
        'contract_started_at' => 'date',
        'manual_page_required' => 'boolean',
    ];

    protected $appends = ['awareness_meta', 'tier_meta'];

    public function getAwarenessMetaAttribute(): array
    {
        return LeadIntelligenceService::getAwarenessMeta($this->awareness_level);
    }

    public function getTierMetaAttribute(): array
    {
        return LeadIntelligenceService::getTierMeta($this->priority_tier);
    }

    /**
     * Relationship to activity logs.
     */
    public function activities()
    {
        return $this->hasMany(LeadActivity::class)->orderBy('created_at', 'desc');
    }

    /**
     * Relationship to generated pages.
     */
    public function generatedPages()
    {
        return $this->hasMany(GeneratedPage::class)->orderBy('created_at', 'desc');
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }
}
