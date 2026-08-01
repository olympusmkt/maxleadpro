<?php
namespace App\Services;
use App\Domain\CRM\DTOs\LeadDTO;
class ScoreCalculatorService {
    /**
     * Calcula o score baseado nos dados iniciais do Lead.
     */
    public function calculateInitialScore(LeadDTO $dto): int {
        $score = $dto->score; // Score base caso venha preenchido
        
        if (!empty($dto->email)) $score += 10;
        if (!empty($dto->phone)) $score += 10;
        if (!empty($dto->document)) $score += 20;
        if (!empty($dto->domain)) $score += 15;
        if (!empty($dto->latitude) && !empty($dto->longitude)) $score += 10;
        
        return $score;
    }
}
