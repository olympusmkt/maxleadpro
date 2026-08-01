<?php
namespace App\Services;
use App\Domain\CRM\DTOs\LeadDTO;
use App\Domain\CRM\Repositories\LeadRepositoryInterface;
use App\Models\Lead;
class DeduplicationService {
    public function __construct(private LeadRepositoryInterface $leadRepository) {}
    
    /**
     * Tenta encontrar um Lead duplicado usando os dados do DTO.
     * Retorna o Lead existente se encontrar duplicidade.
     */
    public function checkDuplicate(LeadDTO $dto): ?Lead {
        return $this->leadRepository->findByEmailOrPhoneOrDocument(
            $dto->agency_id,
            $dto->email,
            $dto->phone,
            $dto->document
        );
    }
}
