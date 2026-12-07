<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleMapsService
{
    protected ?string $apiKey;
    protected bool $useNewApi;

    public function __construct()
    {
        $this->apiKey = config('services.google.maps_key') ?: env('GOOGLE_MAPS_API_KEY');
        $this->useNewApi = filter_var(env('GOOGLE_PLACES_USE_NEW_API', true), FILTER_VALIDATE_BOOL);
    }

    /**
     * Search for places based on query (full details).
     */
    public function searchPlaces(string $query): array
    {
        if (empty($this->apiKey) || $this->apiKey === 'your_key_here') {
            return $this->getMockPlaces($query);
        }

        $basic = $this->fetchBasicPlaces($query);
        $places = [];

        foreach ($basic['places'] ?? [] as $item) {
            if (!empty($item['phone']) || !empty($item['website']) || !empty($item['rating'])) {
                $places[] = $item;
                continue;
            }
            $placeId = $item['place_id'] ?? null;
            if ($placeId) {
                $details = $this->getPlaceDetails($placeId);
                $places[] = $details ?: [
                    'place_id' => $placeId,
                    'name' => $item['name'] ?? '',
                    'address' => $item['address'] ?? null,
                    'phone' => null,
                    'website' => null,
                    'rating' => 0.0,
                    'user_ratings_total' => 0,
                ];
            }
        }

        return $places;
    }

    /**
     * Fetch basic places via Places API (New) with automatic fallback to Legacy.
     */
    public function fetchBasicPlaces(string $query, ?string $pageToken = null, ?string $location = null, ?int $radius = null): array
    {
        if (empty($this->apiKey) || $this->apiKey === 'your_key_here') {
            return [
                'places' => $this->getMockPlaces($query),
                'next_page_token' => null,
            ];
        }

        if ($this->useNewApi) {
            try {
                return $this->fetchBasicPlacesNew($query, $pageToken, $location, $radius);
            } catch (\Exception $e) {
                // If Places API (New) is not enabled on an older project key, try legacy automatically
                if (str_contains($e->getMessage(), 'has not been used in project') || str_contains($e->getMessage(), 'is disabled')) {
                    Log::info('Places API (New) não habilitada, tentando fallback para Legacy.');
                    return $this->fetchBasicPlacesLegacy($query, $pageToken, $location, $radius);
                }
                throw $e;
            }
        }

        return $this->fetchBasicPlacesLegacy($query, $pageToken, $location, $radius);
    }

    /**
     * Places API (New): POST https://places.googleapis.com/v1/places:searchText
     */
    protected function fetchBasicPlacesNew(string $query, ?string $pageToken = null, ?string $location = null, ?int $radius = null): array
    {
        $payload = [
            'textQuery' => $query,
            'languageCode' => 'pt-BR',
            'pageSize' => 20,
        ];

        if ($pageToken) {
            $payload['pageToken'] = $pageToken;
        }

        if ($location && str_contains($location, ',')) {
            [$lat, $lng] = array_map('trim', explode(',', $location, 2));
            if (is_numeric($lat) && is_numeric($lng)) {
                $payload['locationBias'] = [
                    'circle' => [
                        'center' => [
                            'latitude' => (float) $lat,
                            'longitude' => (float) $lng,
                        ],
                        'radius' => (float) ($radius ?: 5000),
                    ],
                ];
            }
        }

        $response = Http::withoutVerifying()
            ->timeout(20)
            ->withHeaders([
                'X-Goog-Api-Key' => $this->apiKey,
                'X-Goog-FieldMask' => 'places.id,places.displayName,places.formattedAddress,places.nationalPhoneNumber,places.internationalPhoneNumber,places.websiteUri,places.rating,places.userRatingCount,nextPageToken',
            ])
            ->post('https://places.googleapis.com/v1/places:searchText', $payload);

        $data = $response->json();

        if (!$response->successful()) {
            $errMsg = $data['error']['message'] ?? ('Erro HTTP ' . $response->status() . ' na Places API (New).');
            $errStatus = $data['error']['status'] ?? $response->status();
            throw new \Exception("Google Places API (New) Error ({$errStatus}): {$errMsg}");
        }

        $places = [];
        foreach ($data['places'] ?? [] as $item) {
            $places[] = [
                'place_id' => $item['id'] ?? '',
                'name' => $item['displayName']['text'] ?? '',
                'address' => $item['formattedAddress'] ?? '',
                'phone' => $item['nationalPhoneNumber'] ?? ($item['internationalPhoneNumber'] ?? null),
                'website' => $item['websiteUri'] ?? null,
                'rating' => (float) ($item['rating'] ?? 0.0),
                'user_ratings_total' => (int) ($item['userRatingCount'] ?? 0),
            ];
        }

        return [
            'places' => $places,
            'next_page_token' => $data['nextPageToken'] ?? null,
        ];
    }

    /**
     * Places API (Legacy): GET textsearch/json
     */
    protected function fetchBasicPlacesLegacy(string $query, ?string $pageToken = null, ?string $location = null, ?int $radius = null): array
    {
        $params = [
            'query' => $query,
            'key' => $this->apiKey,
            'language' => 'pt-BR',
        ];
        if ($pageToken) $params['pagetoken'] = $pageToken;
        if ($location) $params['location'] = $location;
        if ($radius) $params['radius'] = $radius;

        $response = Http::withoutVerifying()->timeout(20)->get('https://maps.googleapis.com/maps/api/place/textsearch/json', $params);

        if (!$response->successful()) {
            throw new \Exception('Erro de conexão HTTP com a API do Google Places.');
        }

        $data = $response->json();
        $status = $data['status'] ?? '';

        if ($status !== 'OK' && $status !== 'ZERO_RESULTS') {
            $errorMessage = $data['error_message'] ?? 'Erro desconhecido na API do Google.';
            throw new \Exception("Google Maps API Error ({$status}): {$errorMessage}");
        }

        $places = [];
        foreach ($data['results'] ?? [] as $item) {
            $places[] = [
                'place_id' => $item['place_id'] ?? '',
                'name' => $item['name'] ?? '',
                'address' => $item['formatted_address'] ?? '',
            ];
        }

        return [
            'places' => $places,
            'next_page_token' => $data['next_page_token'] ?? null,
        ];
    }

    /**
     * Get Place Details (supports Places API New and Legacy fallback).
     */
    public function getPlaceDetails(string $placeId): ?array
    {
        if (empty($this->apiKey) || $this->apiKey === 'your_key_here') {
            return null;
        }

        if ($this->useNewApi) {
            try {
                $response = Http::withoutVerifying()
                    ->timeout(15)
                    ->withHeaders([
                        'X-Goog-Api-Key' => $this->apiKey,
                        'X-Goog-FieldMask' => 'id,displayName,formattedAddress,nationalPhoneNumber,internationalPhoneNumber,websiteUri,rating,userRatingCount',
                    ])
                    ->get('https://places.googleapis.com/v1/places/' . urlencode($placeId), [
                        'languageCode' => 'pt-BR',
                    ]);

                if ($response->successful()) {
                    $result = $response->json();
                    if (!empty($result['id'])) {
                        return [
                            'place_id' => $result['id'],
                            'name' => $result['displayName']['text'] ?? '',
                            'address' => $result['formattedAddress'] ?? null,
                            'phone' => $result['nationalPhoneNumber'] ?? ($result['internationalPhoneNumber'] ?? null),
                            'website' => $result['websiteUri'] ?? null,
                            'rating' => (float) ($result['rating'] ?? 0.0),
                            'user_ratings_total' => (int) ($result['userRatingCount'] ?? 0),
                        ];
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Google Places Details (New) fallback: ' . $e->getMessage());
            }
        }

        try {
            $response = Http::withoutVerifying()->timeout(15)->get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $placeId,
                'fields' => 'name,formatted_phone_number,formatted_address,website,place_id,rating,user_ratings_total',
                'language' => 'pt-BR',
                'key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $result = $data['result'] ?? null;
                if ($result) {
                    return [
                        'place_id' => $result['place_id'] ?? $placeId,
                        'name' => $result['name'] ?? '',
                        'address' => $result['formatted_address'] ?? null,
                        'phone' => $result['formatted_phone_number'] ?? null,
                        'website' => $result['website'] ?? null,
                        'rating' => (float) ($result['rating'] ?? 0.0),
                        'user_ratings_total' => (int) ($result['user_ratings_total'] ?? 0),
                    ];
                }
            }
        } catch (\Exception $e) {
            Log::error('Google Places Details Exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Generate realistic mock places if no API key is specified.
     */
    protected function getMockPlaces(string $query): array
    {
        $lowercaseQuery = strtolower($query);
        $sector = 'Negócios';
        if (str_contains($lowercaseQuery, 'dentist') || str_contains($lowercaseQuery, 'dentista')) {
            $sector = 'Dentista';
        } elseif (str_contains($lowercaseQuery, 'restaurant') || str_contains($lowercaseQuery, 'restaurante')) {
            $sector = 'Restaurante';
        } elseif (str_contains($lowercaseQuery, 'advog') || str_contains($lowercaseQuery, 'direito')) {
            $sector = 'Advocacia';
        } elseif (str_contains($lowercaseQuery, 'agency') || str_contains($lowercaseQuery, 'agência') || str_contains($lowercaseQuery, 'marketing')) {
            $sector = 'Agência de Marketing';
        }

        $names = [
            'Premium ' . $sector . ' Centenário',
            'Studio ' . $sector . ' Inovação',
            'Clínica ' . $sector . ' & Associados',
            'Âncora ' . $sector,
            'Vanguarda ' . $sector . ' Digital',
        ];

        $places = [];
        foreach ($names as $index => $name) {
            $placeId = 'mock_place_id_' . md5($query . $index);
            $websites = [
                'https://laravel.com',
                'https://php.net',
                'https://instagram.com/empresa' . $index,
                null,
                'https://linktr.ee/empresa' . $index,
            ];

            $places[] = [
                'place_id' => $placeId,
                'name' => $name,
                'address' => 'Avenida Paulista, ' . (1000 + $index * 150) . ' - Bela Vista, São Paulo - SP, 01311-000',
                'phone' => '+55 11 9' . rand(7000, 9999) . '-' . rand(1000, 9999),
                'website' => $websites[$index],
                'rating' => round(3.6 + ($index * 0.3), 1),
                'user_ratings_total' => [3, 12, 48, 2, 27][$index],
            ];
        }

        return $places;
    }
}
