<?php
namespace App\Domain\CRM\DTOs;
class LeadDTO {
    public function __construct(
        public int $agency_id,
        public string $name,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $document = null,
        public ?string $domain = null,
        public ?float $latitude = null,
        public ?float $longitude = null,
        public ?int $funnel_id = null,
        public int $score = 0,
        public string $status = "new"
    ) {}
}
