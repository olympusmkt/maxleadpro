<?php
namespace App\Actions\CRM;
use App\Domain\CRM\DTOs\LeadDTO;
use App\Models\Lead;
use App\Services\DeduplicationService;
use App\Services\ScoreCalculatorService;
use App\Domain\CRM\Repositories\LeadRepositoryInterface;
use App\Models\LeadHistory;
use Illuminate\Support\Facades\DB;
class CreateLeadAction {
    public function __construct(
        private DeduplicationService $deduplicationService,
        private ScoreCalculatorService $scoreCalculatorService,
        private LeadRepositoryInterface $leadRepository
    ) {}
    public function execute(LeadDTO $dto, ?int $userId = null): Lead {
        return DB::transaction(function () use ($dto, $userId) {
            $duplicate = $this->deduplicationService->checkDuplicate($dto);
            
            if ($duplicate) {
                LeadHistory::create([
                    "lead_id" => $duplicate->id,
                    "user_id" => $userId,
                    "action" => "DUPLICATE_ATTEMPT",
                    "description" => "Tentativa de criar lead duplicado identificada pela deduplicação.",
                    "metadata" => (array) $dto
                ]);
                return $duplicate;
            }
            
            $dto->score = $this->scoreCalculatorService->calculateInitialScore($dto);
            $lead = $this->leadRepository->create($dto);
            
            LeadHistory::create([
                "lead_id" => $lead->id,
                "user_id" => $userId,
                "action" => "CREATED",
                "description" => "Lead criado e validado no sistema.",
                "metadata" => []
            ]);
            
            return $lead;
        });
    }
}
