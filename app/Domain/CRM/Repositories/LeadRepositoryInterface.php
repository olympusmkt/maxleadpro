<?php
namespace App\Domain\CRM\Repositories;
use App\Models\Lead;
use App\Domain\CRM\DTOs\LeadDTO;
interface LeadRepositoryInterface {
    public function create(LeadDTO $dto): Lead;
    public function findByEmailOrPhoneOrDocument(int $agencyId, ?string $email, ?string $phone, ?string $document): ?Lead;
    public function updateScore(int $leadId, int $score): bool;
}
