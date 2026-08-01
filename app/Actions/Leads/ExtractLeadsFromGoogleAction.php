<?php

namespace App\Actions\Leads;

use App\Models\Lead;
use App\Models\Agency;
use App\Services\GooglePlacesService;
use Illuminate\Support\Facades\Log;

class ExtractLeadsFromGoogleAction
{
    public function __construct(
        private GooglePlacesService $googlePlacesService
    ) {}

    public function execute(string $query, Agency $agency): array
    {
        try {
            $dtos = $this->googlePlacesService->search($query);
            $extractedLeads = [];

            foreach ($dtos as $dto) {
                // Deduplication check: Do not add if a lead with same name or phone exists for this agency
                $exists = Lead::where('agency_id', $agency->id)
                    ->where(function ($q) use ($dto) {
                        $q->where('company_name', $dto->name);
                        if ($dto->phone) {
                            $q->orWhere('phone', $dto->phone);
                        }
                    })->exists();

                if (!$exists) {
                    $lead = Lead::create([
                        'agency_id' => $agency->id,
                        'company_name' => $dto->name,
                        'website_url' => $dto->website,
                        'phone' => $dto->phone,
                        'address' => $dto->address,
                        // Defaults for a new lead
                        'pipeline_id' => $agency->pipelines()->first()?->id,
                        'funnel_id' => null, // Typically would go to first funnel stage
                        'status' => 'new',
                        'value' => 0.00
                    ]);

                    $extractedLeads[] = $lead;
                }
            }

            return $extractedLeads;
        } catch (\Exception $e) {
            Log::error('Error extracting leads from Google', ['message' => $e->getMessage()]);
            throw $e;
        }
    }
}

