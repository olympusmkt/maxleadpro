<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleMapsService
{
    protected string|null $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.google.maps_key') ?: env('GOOGLE_MAPS_API_KEY');
    }

    /**
     * Search for places based on query.
     */
    public function searchPlaces(string $query): array
    {
        // Fallback to mock data if API key is not configured
        if (empty($this->apiKey) || $this->apiKey === 'your_key_here') {
            return $this->getMockPlaces($query);
        }

        try {
            $response = Http::withoutVerifying()->get('https://maps.googleapis.com/maps/api/place/textsearch/json', [
                'query' => $query,
                'key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $status = $data['status'] ?? '';

                if ($status !== 'OK' && $status !== 'ZERO_RESULTS') {
                    $errorMessage = $data['error_message'] ?? 'Erro desconhecido na API do Google.';
                    throw new \Exception("Google Maps API Error ({$status}): {$errorMessage}");
                }

                $results = $data['results'] ?? [];
                
                $places = [];
                foreach ($results as $item) {
                    $placeId = $item['place_id'] ?? null;
                    if ($placeId) {
                        $details = $this->getPlaceDetails($placeId);
                        if ($details) {
                            $places[] = $details;
                        } else {
                            // Fallback to basic search data if details call fails
                            $places[] = [
                                'place_id' => $placeId,
                                'name' => $item['name'] ?? '',
                                'address' => $item['formatted_address'] ?? null,
                                'phone' => null,
                                'website' => null,
                            ];
                        }
                    }
                }
                return $places;
            }
            
            throw new \Exception('Erro de conexão HTTP com a API do Google Places.');
        } catch (\Exception $e) {
            Log::error('Google Places Text Search Exception: ' . $e->getMessage());
            throw $e;
        }

        return $this->getMockPlaces($query);
    }

    public function fetchBasicPlaces(string $query, ?string $pageToken = null, ?string $location = null, ?int $radius = null): array
    {
        if (empty($this->apiKey) || $this->apiKey === 'your_key_here') {
            return [
                'places' => $this->getMockPlaces($query),
                'next_page_token' => null
            ];
        }

        try {
            $params = [
                'query' => $query,
                'key' => $this->apiKey,
            ];
            if ($pageToken) {
                $params['pagetoken'] = $pageToken;
            }
            if ($location) {
                $params['location'] = $location;
            }
            if ($radius) {
                $params['radius'] = $radius;
            }

            $response = Http::withoutVerifying()->get('https://maps.googleapis.com/maps/api/place/textsearch/json', $params);

            if ($response->successful()) {
                $data = $response->json();
                $status = $data['status'] ?? '';

                if ($status !== 'OK' && $status !== 'ZERO_RESULTS') {
                    $errorMessage = $data['error_message'] ?? 'Erro desconhecido na API do Google.';
                    throw new \Exception("Google Maps API Error ({$status}): {$errorMessage}");
                }

                $results = $data['results'] ?? [];
                $places = [];
                
                foreach ($results as $item) {
                    $places[] = [
                        'place_id' => $item['place_id'] ?? '',
                        'name' => $item['name'] ?? '',
                        'address' => $item['formatted_address'] ?? '',
                    ];
                }
                
                return [
                    'places' => $places,
                    'next_page_token' => $data['next_page_token'] ?? null
                ];
            }
            
            throw new \Exception('Erro de conexão HTTP com a API do Google Places.');
        } catch (\Exception $e) {
            Log::error('Google Places Basic Search Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get Place Details.
     */
    public function getPlaceDetails(string $placeId): ?array
    {
        if (empty($this->apiKey) || $this->apiKey === 'your_key_here') {
            return null;
        }

        try {
            $response = Http::withoutVerifying()->get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $placeId,
                'fields' => 'name,formatted_phone_number,formatted_address,website,place_id,rating,user_ratings_total',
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
                        'rating' => $result['rating'] ?? 0.0,
                        'user_ratings_total' => $result['user_ratings_total'] ?? 0,
                    ];
                }
            }
        } catch (\Exception $e) {
            Log::error('Google Places Details Exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Generate realistic mock places if no API key is specified (for demo/development purposes).
     */
    protected function getMockPlaces(string $query): array
    {
        $lowercaseQuery = strtolower($query);
        $sector = 'Business';
        if (str_contains($lowercaseQuery, 'dentist') || str_contains($lowercaseQuery, 'dentista')) {
            $sector = 'Dentista';
        } elseif (str_contains($lowercaseQuery, 'restaurant') || str_contains($lowercaseQuery, 'restaurante')) {
            $sector = 'Restaurante';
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
            // We use simple web urls to demonstrate email scraping
            $websites = [
                'https://laravel.com',
                'https://php.net',
                'https://github.com',
                null,
                'https://wikipedia.org'
            ];
            
            $places[] = [
                'place_id' => $placeId,
                'name' => $name,
                'address' => 'Avenida Paulista, ' . (1000 + $index * 150) . ' - Bela Vista, São Paulo - SP, 01311-000',
                'phone' => '+55 11 9' . rand(7000, 9999) . '-' . rand(1000, 9999),
                'website' => $websites[$index],
            ];
        }

        return $places;
    }
}
