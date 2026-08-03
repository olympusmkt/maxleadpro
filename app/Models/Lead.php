<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTenant;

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
        'operator_id',
        'batch_id',
    ];

    protected $casts = [
        'whatsapp_last_contact_at' => 'datetime',
        'ticket_value' => 'decimal:2',
    ];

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
}
