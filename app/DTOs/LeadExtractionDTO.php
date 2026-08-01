<?php

namespace App\DTOs;

class LeadExtractionDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $website,
        public readonly ?string $phone,
        public readonly ?string $address,
        public readonly ?float $rating,
        public readonly ?int $userRatingsTotal,
        public readonly ?string $googlePlaceId,
        public readonly ?string $industry
    ) {}

    public static function fromGooglePlace(array $data): self
    {
        return new self(
            name: $data['name'] ?? 'Unknown',
            website: $data['website'] ?? null,
            phone: $data['formatted_phone_number'] ?? null,
            address: $data['formatted_address'] ?? null,
            rating: isset($data['rating']) ? (float) $data['rating'] : null,
            userRatingsTotal: $data['user_ratings_total'] ?? null,
            googlePlaceId: $data['place_id'] ?? null,
            industry: $data['types'][0] ?? null
        );
    }
}

