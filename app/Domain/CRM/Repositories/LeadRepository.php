<?php
namespace App\Domain\CRM\Repositories;
use App\Models\Lead;
use App\Domain\CRM\DTOs\LeadDTO;
class LeadRepository implements LeadRepositoryInterface {
    public function create(LeadDTO $dto): Lead {
        return Lead::create((array) $dto);
    }
    public function findByEmailOrPhoneOrDocument(int $agencyId, ?string $email, ?string $phone, ?string $document): ?Lead {
        return Lead::where("agency_id", $agencyId)
            ->where(function ($query) use ($email, $phone, $document) {
                if ($email) $query->orWhere("email", $email);
                if ($phone) $query->orWhere("phone", $phone);
                if ($document) $query->orWhere("document", $document);
            })->first();
    }
    public function updateScore(int $leadId, int $score): bool {
        return Lead::where("id", $leadId)->update(["score" => $score]) > 0;
    }
}
