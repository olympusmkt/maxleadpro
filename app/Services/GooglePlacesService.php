<?php

namespace App\Services;

use App\DTOs\LeadExtractionDTO;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GooglePlacesService
{
    private ?string $apiKey;

    public function __construct()
    {
        $this->apiKey = env('GOOGLE_MAPS_API_KEY');
    }

    /**
     * @return LeadExtractionDTO[]
     */
    public function search(string $query): array
    {
        if (empty($this->apiKey)) {
            return $this->getMockData($query);
        }

        try {
            // Step 1: Text Search to get place_ids
            $response = Http::get('https://maps.googleapis.com/maps/api/place/textsearch/json', [
                'query' => $query,
                'key' => $this->apiKey,
                'language' => 'pt-BR',
            ]);

            if (!$response->successful()) {
                Log::error('Google Places API TextSearch failed', ['response' => $response->body()]);
                return [];
            }

            $results = $response->json('results');
            $dtos = [];

            // Step 2: Get Place Details for each result to get website and phone
            foreach (array_slice($results, 0, 10) as $place) {
                $detailsResponse = Http::get('https://maps.googleapis.com/maps/api/place/details/json', [
                    'place_id' => $place['place_id'],
                    'fields' => 'name,formatted_phone_number,website,formatted_address,rating,user_ratings_total,types,place_id',
                    'key' => $this->apiKey,
                    'language' => 'pt-BR',
                ]);

                if ($detailsResponse->successful() && isset($detailsResponse->json()['result'])) {
                    $dtos[] = LeadExtractionDTO::fromGooglePlace($detailsResponse->json('result'));
                }
            }

            return $dtos;
        } catch (\Exception $e) {
            Log::error('Google Places API Exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Returns fake data when API key is not present.
     */
    private function getMockData(string $query): array
    {
        // Fake latency
        sleep(2);
        
        return [
            new LeadExtractionDTO(
                name: 'Clínica Sorriso Odontologia',
                website: 'http://clinicasorriso-desatualizado.com.br',
                phone: '+55 11 98765-4321',
                address: 'Av. Paulista, 1000 - São Paulo, SP',
                rating: 4.2,
                userRatingsTotal: 156,
                googlePlaceId: 'ChIJ_fake_place_1',
                industry: 'dentist'
            ),
            new LeadExtractionDTO(
                name: 'Odonto Premium Center',
                website: null,
                phone: '+55 11 3456-7890',
                address: 'Rua Augusta, 500 - São Paulo, SP',
                rating: 3.8,
                userRatingsTotal: 45,
                googlePlaceId: 'ChIJ_fake_place_2',
                industry: 'dentist'
            ),
            new LeadExtractionDTO(
                name: 'Implantes & Cia',
                website: 'https://implantecia-lento.com.br',
                phone: '+55 11 91234-5678',
                address: 'Rua Vergueiro, 200 - São Paulo, SP',
                rating: 4.8,
                userRatingsTotal: 342,
                googlePlaceId: 'ChIJ_fake_place_3',
                industry: 'dentist'
            ),
            new LeadExtractionDTO(
                name: 'Sorria Mais',
                website: null,
                phone: null,
                address: 'Av. Faria Lima, 100 - São Paulo, SP',
                rating: 4.0,
                userRatingsTotal: 12,
                googlePlaceId: 'ChIJ_fake_place_4',
                industry: 'dentist'
            )
        ];
    }
}

