<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmailScraperService
{
    /**
     * Crawl the website and extract first email address found.
     */
    public function scrapeEmail(string $url, string $leadName): ?string
    {
        if (empty($url)) {
            return null;
        }

        // Check if it's a mock url or standard dev mode
        $mapsKey = config('services.google.maps_key');
        if (str_contains($url, 'mock') || empty($mapsKey) || $mapsKey === 'your_key_here') {
            return $this->generateMockEmail($url, $leadName);
        }

        if (! \App\Support\SafeUrlValidator::isSafeExternalUrl($url)) {
            return null;
        }

        try {
            // Fetch HTML with a short timeout to prevent slow executions
            $response = Http::withOptions(['allow_redirects' => ['max' => 3]])->timeout(5)->connectTimeout(3)->get($url);

            if ($response->successful()) {
                $html = $response->body();
                
                // 1. Try finding mailto: links
                if (preg_match('/href=["\']mailto:([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6})["\']/i', $html, $matches)) {
                    return strtolower($matches[1]);
                }

                // 2. Try regex match in text
                if (preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}/i', $html, $matches)) {
                    // Filter out common image extensions or false positives
                    $email = strtolower($matches[0]);
                    if (!preg_match('/\.(png|jpg|jpeg|gif|webp|svg|css|js|woff|woff2)$/i', $email)) {
                        return $email;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to scrape email from ' . $url . ': ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Generate realistic email address based on URL and Lead Name.
     */
    protected function generateMockEmail(string $url, string $leadName): string
    {
        $domain = parse_url($url, PHP_URL_HOST);
        if (!$domain) {
            $domain = str_replace(' ', '', strtolower($leadName)) . '.com.br';
        }
        $domain = preg_replace('/^www\./i', '', $domain);

        $prefixes = ['contato', 'comercial', 'atendimento', 'info', 'suporte'];
        $prefix = $prefixes[array_rand($prefixes)];

        return $prefix . '@' . $domain;
    }
}
