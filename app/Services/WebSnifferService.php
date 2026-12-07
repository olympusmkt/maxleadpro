<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\DomCrawler\Crawler;

class WebSnifferService
{
    protected LeadIntelligenceService $intelligence;

    public function __construct(?LeadIntelligenceService $intelligence = null)
    {
        $this->intelligence = $intelligence ?? app(LeadIntelligenceService::class);
    }

    private function getEmptyData(string $url): array
    {
        return [
            'url' => $url,
            'title' => '',
            'brand_name' => '',
            'meta_description' => '',
            'meta_keywords' => '',
            'h1' => [],
            'h2' => [],
            'h3' => [],
            'paragraphs' => [],
            'services' => [],
            'logo_url' => null,
            'hero_image' => null,
            'images' => [],
            'colors' => [],
            'primary_color' => '#2563EB',
            'secondary_color' => '#0F172A',
            'primary_contrast' => '#FFFFFF',
            'emails' => [],
            'phones' => [],
            'cnpjs' => [],
            'registrations' => [],
            'social_links' => [
                'instagram' => null,
                'facebook' => null,
                'linkedin' => null,
                'whatsapp' => null,
            ],
            'address' => null,
        ];
    }

    /**
     * Scrape website and return richly structured extracted data.
     */
    public function sniff(string $url): array
    {
        if (!preg_match('~^https?://~i', $url)) {
            $url = 'https://' . ltrim($url, '/');
        }

        $parsed = parse_url($url);
        $host = strtolower($parsed['host'] ?? '');
        $baseOrigin = ($parsed['scheme'] ?? 'https') . '://' . $host . (isset($parsed['port']) ? ':' . $parsed['port'] : '');

        foreach (LeadIntelligenceService::GENERIC_DOMAINS as $domain) {
            if ($host === $domain || str_ends_with($host, '.' . $domain)) {
                return $this->getEmptyData($url);
            }
        }

        try {
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
                    'Accept-Language' => 'pt-BR,pt;q=0.9,en;q=0.8',
                ])
                ->timeout(15)
                ->get($url);

            if (!$response->successful()) {
                throw new \Exception('HTTP status ' . $response->status());
            }

            $html = $response->body();
            $crawler = new Crawler($html, $url);
            $data = $this->getEmptyData($url);

            // Title & Brand Name
            if ($crawler->filter('title')->count() > 0) {
                $title = $this->cleanText($crawler->filter('title')->first()->text());
                $data['title'] = $title;
                $brandPart = trim(preg_split('/[\|\-–—•:]/u', $title)[0] ?? $title);
                $data['brand_name'] = mb_substr($brandPart, 0, 80);
            }
            if ($crawler->filter('meta[property="og:site_name"]')->count() > 0) {
                $ogSite = $this->cleanText((string) $crawler->filter('meta[property="og:site_name"]')->first()->attr('content'));
                if ($ogSite !== '') {
                    $data['brand_name'] = mb_substr($ogSite, 0, 80);
                }
            }

            // Meta description & keywords
            foreach (['meta[name="description"]', 'meta[property="og:description"]'] as $sel) {
                if ($data['meta_description'] === '' && $crawler->filter($sel)->count() > 0) {
                    $data['meta_description'] = $this->cleanText((string) $crawler->filter($sel)->first()->attr('content'));
                }
            }
            if ($crawler->filter('meta[name="keywords"]')->count() > 0) {
                $data['meta_keywords'] = $this->cleanText((string) $crawler->filter('meta[name="keywords"]')->first()->attr('content'));
            }

            // Headings H1 / H2 / H3
            foreach (['h1', 'h2', 'h3'] as $tag) {
                $seen = [];
                $crawler->filter($tag)->each(function (Crawler $node) use (&$data, $tag, &$seen) {
                    $text = $this->cleanText($node->text());
                    $key = mb_strtolower($text, 'UTF-8');
                    if (mb_strlen($text) >= 4 && mb_strlen($text) <= 180 && !isset($seen[$key])) {
                        $seen[$key] = true;
                        $data[$tag][] = $text;
                    }
                });
            }

            // Paragraphs (deduplicated, meaningful length)
            $seenP = [];
            $crawler->filter('p')->each(function (Crawler $node) use (&$data, &$seenP) {
                if (count($data['paragraphs']) >= 16) return;
                $text = $this->cleanText($node->text());
                $key = mb_strtolower(mb_substr($text, 0, 60), 'UTF-8');
                if (mb_strlen($text) >= 35 && mb_strlen($text) <= 600 && !isset($seenP[$key])) {
                    $seenP[$key] = true;
                    $data['paragraphs'][] = $text;
                }
            });

            // Structured Services (H2/H3 + next paragraph or card-like structure)
            $data['services'] = $this->extractServices($crawler, $data['h2'], $data['h3'], $data['paragraphs']);

            // Social links, mailto:, tel:
            $crawler->filter('a[href]')->each(function (Crawler $node) use (&$data) {
                $href = trim((string) $node->attr('href'));
                if ($href === '') return;

                if (stripos($href, 'mailto:') === 0) {
                    $rawMail = explode('?', substr($href, 7))[0];
                    $clean = $this->intelligence->sanitizeEmail($rawMail);
                    if ($clean) $data['emails'][] = $clean;
                } elseif (stripos($href, 'tel:') === 0) {
                    $rawTel = trim(urldecode(substr($href, 4)));
                    if (strlen(preg_replace('/\D/', '', $rawTel)) >= 10) {
                        $data['phones'][] = $rawTel;
                    }
                } elseif (preg_match('/(wa\.me|api\.whatsapp\.com)/i', $href)) {
                    $data['social_links']['whatsapp'] = $href;
                    if (preg_match('/(?:wa\.me\/|phone=)(\d{10,15})/i', $href, $m)) {
                        $data['phones'][] = '+' . $m[1];
                    }
                } elseif (stripos($href, 'instagram.com/') !== false && !$data['social_links']['instagram']) {
                    $data['social_links']['instagram'] = $href;
                } elseif (stripos($href, 'facebook.com/') !== false && !$data['social_links']['facebook']) {
                    $data['social_links']['facebook'] = $href;
                } elseif (stripos($href, 'linkedin.com/') !== false && !$data['social_links']['linkedin']) {
                    $data['social_links']['linkedin'] = $href;
                }
            });

            // Images (logo + hero + gallery) with smart resolution and pixel filtering
            $imageBundle = $this->extractImages($crawler, $baseOrigin, $url);
            $data['logo_url'] = $imageBundle['logo'];
            $data['hero_image'] = $imageBundle['hero'];
            $data['images'] = $imageBundle['all'];

            // Brand Colors (meta theme-color + inline styles + CSS vars + linked CSS)
            $colors = $this->extractColors($crawler, $html, $baseOrigin);
            $data['colors'] = $colors;
            if (!empty($colors[0])) {
                $data['primary_color'] = $colors[0];
                $data['primary_contrast'] = $this->getContrastColor($colors[0]);
            }
            if (!empty($colors[1])) {
                $data['secondary_color'] = $colors[1];
            }

            // Clean separated plain text (prevents glued emails/phones!)
            $cleanHtml = preg_replace('/<(script|style|noscript|svg|head)\b[^>]*>.*?<\/\1>/is', ' ', $html);
            $spacedText = html_entity_decode(strip_tags(preg_replace('/<[^>]+>/', ' ', (string) $cleanHtml)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $spacedText = preg_replace('/\s+/u', ' ', $spacedText);

            // Emails from clean text
            if (preg_match_all('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $spacedText, $matches)) {
                foreach ($matches[0] as $candidate) {
                    $clean = $this->intelligence->sanitizeEmail($candidate);
                    if ($clean && !str_contains($clean, 'example.com') && !str_contains($clean, 'sentry.io') && !str_contains($clean, 'wixpress')) {
                        $data['emails'][] = $clean;
                    }
                }
            }
            $data['emails'] = array_values(array_unique($data['emails']));

            // Phones from clean text
            if (preg_match_all('/(?:\+55\s?)?\(?\d{2}\)?\s?(?:9\s?)?\d{4}[-\s]?\d{4}/', $spacedText, $matches)) {
                foreach ($matches[0] as $p) {
                    $digits = preg_replace('/\D/', '', $p);
                    if (strlen($digits) >= 10 && strlen($digits) <= 13) {
                        $data['phones'][] = trim($p);
                    }
                }
            }
            $data['phones'] = array_values(array_unique($data['phones']));

            // CNPJs
            if (preg_match_all('/\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2}/', $spacedText, $matches)) {
                $data['cnpjs'] = array_values(array_unique($matches[0]));
            }

            // Professional Registrations (CRM, CRO, OAB, CRECI, etc.)
            if (preg_match_all('/\b(?:CRM|CRO|CRF|CFM|OAB|CRECI|CORE|CRMV|CRP|CREA|CAU|CRC)[-\s\/]?[A-Z]{0,2}[-\s:]?\d{3,8}\b/i', $spacedText, $matches)) {
                $data['registrations'] = array_values(array_unique($matches[0]));
            }

            // Address heuristic
            if ($crawler->filter('address')->count() > 0) {
                $addr = $this->cleanText($crawler->filter('address')->first()->text());
                if (mb_strlen($addr) >= 10 && mb_strlen($addr) <= 220) {
                    $data['address'] = $addr;
                }
            } elseif (preg_match('/((?:Rua|Av\.|Avenida|Alameda|Praça|Travessa|Rodovia)\s+[^,\n]{3,60},\s*\d{1,5}[^.\n]{0,80})/iu', $spacedText, $m)) {
                $data['address'] = trim($m[1]);
            }

            return $data;
        } catch (\Throwable $e) {
            Log::warning("Sniffer Error para {$url}: " . $e->getMessage());
            return $this->getEmptyData($url);
        }
    }

    private function cleanText(string $text): string
    {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }

    private function extractServices(Crawler $crawler, array $h2, array $h3, array $paragraphs): array
    {
        $services = [];
        $seen = [];

        $crawler->filter('h2, h3')->each(function (Crawler $node) use (&$services, &$seen) {
            if (count($services) >= 6) return;
            $title = $this->cleanText($node->text());
            if (mb_strlen($title) < 4 || mb_strlen($title) > 70) return;

            $lower = mb_strtolower($title, 'UTF-8');
            $skipWords = ['sobre', 'contato', 'fale conosco', 'depoimentos', 'dúvidas', 'faq', 'blog', 'menu', 'onde estamos', 'localização', 'política'];
            foreach ($skipWords as $sw) {
                if (str_contains($lower, $sw)) return;
            }
            if (isset($seen[$lower])) return;

            $desc = '';
            try {
                $nextP = $node->nextAll()->filter('p')->first();
                if ($nextP->count() > 0) {
                    $desc = $this->cleanText($nextP->text());
                }
            } catch (\Throwable $e) {
                // ignore
            }

            if ($desc === '') {
                try {
                    $parentP = $node->ancestors()->first()->filter('p')->first();
                    if ($parentP->count() > 0) {
                        $desc = $this->cleanText($parentP->text());
                    }
                } catch (\Throwable $e) {
                    // ignore
                }
            }

            if (mb_strlen($desc) >= 20) {
                $seen[$lower] = true;
                $services[] = [
                    'title' => $title,
                    'description' => Str::limit($desc, 160),
                ];
            }
        });

        // Fallback pairing from h2/h3 + paragraphs
        if (count($services) < 3) {
            $headings = array_values(array_unique(array_merge($h3, $h2)));
            foreach ($headings as $idx => $heading) {
                if (count($services) >= 6) break;
                $lower = mb_strtolower($heading, 'UTF-8');
                if (isset($seen[$lower]) || mb_strlen($heading) > 70) continue;
                $seen[$lower] = true;
                $services[] = [
                    'title' => $heading,
                    'description' => isset($paragraphs[$idx + 1]) ? Str::limit($paragraphs[$idx + 1], 150) : '',
                ];
            }
        }

        return $services;
    }

    private function extractImages(Crawler $crawler, string $baseOrigin, string $pageUrl): array
    {
        $logo = null;
        $hero = null;
        $all = [];
        $seen = [];

        $addImage = function (?string $raw, bool $isLogo = false, bool $isHero = false) use (&$logo, &$hero, &$all, &$seen, $baseOrigin, $pageUrl) {
            if (empty($raw)) return;
            $raw = trim($raw);
            if (str_starts_with($raw, 'data:') || str_starts_with($raw, 'blob:')) return;

            $lower = strtolower($raw);
            $ignorePatterns = ['1x1', 'pixel', 'spacer', 'blank.gif', 'gravatar', 'wp-emoji', 's.w.org', 'facebook.com/tr', 'doubleclick', 'analytics', '.ico', 'whatsapp-icon', 'spinner', 'loader'];
            foreach ($ignorePatterns as $pat) {
                if (str_contains($lower, $pat)) return;
            }

            $resolved = $this->resolveUrl($raw, $baseOrigin, $pageUrl);
            if (!$resolved || !filter_var($resolved, FILTER_VALIDATE_URL)) return;

            if ($isLogo && !$logo) {
                $logo = $resolved;
            } elseif ($isHero && !$hero && !$isLogo) {
                $hero = $resolved;
            }

            if (!isset($seen[$resolved])) {
                $seen[$resolved] = true;
                if (!$isLogo && count($all) < 8) {
                    $all[] = $resolved;
                }
            }
        };

        // 1. Open Graph / Twitter image (usually the best high-res hero/cover image)
        foreach (['meta[property="og:image"]', 'meta[name="twitter:image"]'] as $sel) {
            if ($crawler->filter($sel)->count() > 0) {
                $addImage($crawler->filter($sel)->first()->attr('content'), false, true);
            }
        }

        // 2. Scan DOM <img> tags
        $crawler->filter('img')->each(function (Crawler $node) use ($addImage) {
            $src = $node->attr('src') ?: $node->attr('data-src') ?: $node->attr('data-lazy-src');
            if (!$src && $node->attr('srcset')) {
                $parts = explode(',', $node->attr('srcset'));
                $src = trim(explode(' ', trim(end($parts)))[0]);
            }
            if (!$src) return;

            $alt = strtolower((string) $node->attr('alt'));
            $cls = strtolower((string) $node->attr('class'));
            $id = strtolower((string) $node->attr('id'));
            $srcLower = strtolower($src);

            // Skip tiny icons based on explicit HTML attributes
            $w = (int) $node->attr('width');
            $h = (int) $node->attr('height');
            $isLogo = str_contains($alt, 'logo') || str_contains($cls, 'logo') || str_contains($id, 'logo') || str_contains($srcLower, 'logo');

            if (!$isLogo && (($w > 0 && $w < 120) || ($h > 0 && $h < 80))) {
                return;
            }

            $isHero = str_contains($cls, 'hero') || str_contains($cls, 'banner') || str_contains($srcLower, 'hero') || str_contains($srcLower, 'banner');
            $addImage($src, $isLogo, $isHero);
        });

        // Prepend logo as index 0 only if needed for backwards compatibility, but keep hero/all clean
        if (!$hero && !empty($all[0])) {
            $hero = $all[0];
        }

        $ordered = array_values(array_unique(array_filter(array_merge(
            $logo ? [$logo] : [],
            $hero ? [$hero] : [],
            $all
        ))));

        return [
            'logo' => $logo,
            'hero' => $hero,
            'all' => array_slice($ordered, 0, 8),
        ];
    }

    private function resolveUrl(string $raw, string $baseOrigin, string $pageUrl): string
    {
        if (preg_match('~^https?://~i', $raw)) {
            return $raw;
        }
        if (str_starts_with($raw, '//')) {
            return 'https:' . $raw;
        }
        if (str_starts_with($raw, '/')) {
            return rtrim($baseOrigin, '/') . $raw;
        }
        $dir = dirname(parse_url($pageUrl, PHP_URL_PATH) ?: '/');
        $dir = $dir === '.' || $dir === '\\' ? '' : rtrim($dir, '/');
        return rtrim($baseOrigin, '/') . $dir . '/' . ltrim($raw, '/');
    }

    private function extractColors(Crawler $crawler, string $html, string $baseOrigin): array
    {
        $scores = [];

        $addColor = function (string $hex, int $weight = 1) use (&$scores) {
            $hex = $this->normalizeHex($hex);
            if (!$hex || $this->isNeutralColor($hex)) return;
            $scores[$hex] = ($scores[$hex] ?? 0) + $weight;
        };

        // 1. High-confidence meta theme-color
        if ($crawler->filter('meta[name="theme-color"]')->count() > 0) {
            $themeColor = trim((string) $crawler->filter('meta[name="theme-color"]')->first()->attr('content'));
            $addColor($themeColor, 20);
        }

        // 2. CSS custom properties hinting primary/brand colors
        $cssBlob = $html;

        // Fetch first 2 local stylesheets for accurate brand colors (fast 4s timeout)
        $fetched = 0;
        $crawler->filter('link[rel="stylesheet"][href]')->each(function (Crawler $node) use (&$cssBlob, &$fetched, $baseOrigin) {
            if ($fetched >= 2) return;
            $href = (string) $node->attr('href');
            if (str_contains($href, 'fonts.googleapis') || str_contains($href, 'font-awesome') || str_contains($href, 'cdnjs')) {
                return;
            }
            $cssUrl = $this->resolveUrl($href, $baseOrigin, $baseOrigin . '/');
            try {
                $res = Http::withoutVerifying()->timeout(4)->get($cssUrl);
                if ($res->successful() && strlen($res->body()) < 400000) {
                    $cssBlob .= "\n" . $res->body();
                    $fetched++;
                }
            } catch (\Throwable $e) {
                // ignore
            }
        });

        if (preg_match_all('/--[a-z0-9_-]*(?:primary|brand|main|accent|theme|gold|destaque)[a-z0-9_-]*\s*:\s*(#[a-f0-9]{3,6})\b/i', $cssBlob, $m)) {
            foreach ($m[1] as $hex) {
                $addColor($hex, 12);
            }
        }

        if (preg_match_all('/#([a-f0-9]{6}|[a-f0-9]{3})\b/i', $cssBlob, $m)) {
            foreach ($m[0] as $hex) {
                $addColor($hex, 1);
            }
        }

        if (preg_match_all('/rgb\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*\)/i', $cssBlob, $m, PREG_SET_ORDER)) {
            foreach ($m as $rgb) {
                $hex = sprintf('#%02x%02x%02x', min(255, (int) $rgb[1]), min(255, (int) $rgb[2]), min(255, (int) $rgb[3]));
                $addColor($hex, 1);
            }
        }

        arsort($scores);
        return array_slice(array_keys($scores), 0, 4);
    }

    private function normalizeHex(string $color): ?string
    {
        $color = strtolower(trim($color));
        if (!preg_match('/^#([a-f0-9]{3}|[a-f0-9]{6})$/', $color, $m)) {
            return null;
        }
        $h = $m[1];
        if (strlen($h) === 3) {
            $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
        }
        return '#' . strtoupper($h);
    }

    private function isNeutralColor(string $hex): bool
    {
        $r = hexdec(substr($hex, 1, 2)) / 255;
        $g = hexdec(substr($hex, 3, 2)) / 255;
        $b = hexdec(substr($hex, 5, 2)) / 255;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $lum = ($max + $min) / 2;
        $delta = $max - $min;
        $sat = $delta == 0 ? 0 : $delta / (1 - abs(2 * $lum - 1));

        return $lum > 0.88 || $lum < 0.08 || $sat < 0.14;
    }

    public function getContrastColor(string $hex): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        $yiq = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;
        return $yiq >= 145 ? '#0F172A' : '#FFFFFF';
    }

    /**
     * Generate rich Markdown summary of sniffed data.
     */
    public function generateMarkdown(Lead $lead, array $data): string
    {
        $content = "# {$lead->name}\n\n";
        $content .= "## Informações Básicas\n";
        $content .= "- **Nicho:** " . ($lead->niche ?: 'Não definido') . "\n";
        $content .= "- **Telefone:** " . ($lead->phone ?: ($data['phones'][0] ?? 'N/A')) . "\n";
        $content .= "- **E-mail:** " . ($lead->email ?: ($data['emails'][0] ?? 'N/A')) . "\n";
        $content .= "- **URL Raspada:** {$data['url']}\n\n";

        $content .= "## Meta Dados\n";
        $content .= "- **Title:** {$data['title']}\n";
        $content .= "- **Description:** {$data['meta_description']}\n\n";

        $content .= "## Títulos Principais (H1)\n";
        foreach ($data['h1'] as $h1) {
            $content .= "- {$h1}\n";
        }

        $content .= "\n## Subtítulos (H2)\n";
        foreach ($data['h2'] as $h2) {
            $content .= "- {$h2}\n";
        }

        $content .= "\n## Textos e Conteúdos (Parágrafos)\n";
        foreach ($data['paragraphs'] as $p) {
            $content .= "- {$p}\n";
        }

        $content .= "\n## Imagens Extraídas\n";
        if (!empty($data['logo_url'])) {
            $content .= "- **Logo:** {$data['logo_url']}\n";
        }
        foreach ($data['images'] as $img) {
            $content .= "- {$img}\n";
        }

        $content .= "\n## Paleta de Cores Extraída\n";
        foreach ($data['colors'] as $color) {
            $content .= "- {$color}\n";
        }

        $content .= "\n## Contatos & Registros\n";
        $content .= "- **CNPJs:** " . (!empty($data['cnpjs']) ? implode(', ', $data['cnpjs']) : 'Nenhum') . "\n";
        $content .= "- **Registros:** " . (!empty($data['registrations']) ? implode(', ', $data['registrations']) : 'Nenhum') . "\n";
        $content .= "- **E-mails:** " . (!empty($data['emails']) ? implode(', ', $data['emails']) : 'Nenhum') . "\n";
        $content .= "- **Telefones:** " . (!empty($data['phones']) ? implode(', ', $data['phones']) : 'Nenhum') . "\n";

        return $content;
    }
}
