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
        if (! preg_match('~^https?://~i', $url)) {
            $url = 'https://'.ltrim($url, '/');
        }

        $parsed = parse_url($url);
        $host = strtolower($parsed['host'] ?? '');
        $baseOrigin = ($parsed['scheme'] ?? 'https').'://'.$host.(isset($parsed['port']) ? ':'.$parsed['port'] : '');

        foreach (LeadIntelligenceService::GENERIC_DOMAINS as $domain) {
            if ($host === $domain || str_ends_with($host, '.'.$domain)) {
                return $this->getEmptyData($url);
            }
        }

        if (! \App\Support\SafeUrlValidator::isSafeExternalUrl($url)) {
            return $this->getEmptyData($url);
        }

        try {
            $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
                    'Accept-Language' => 'pt-BR,pt;q=0.9,en;q=0.8',
                ])
                ->withOptions(['allow_redirects' => ['max' => 3]])
                ->timeout(15)
                ->get($url);

            if (! $response->successful()) {
                throw new \Exception('HTTP status '.$response->status());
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
                    if (mb_strlen($text) >= 4 && mb_strlen($text) <= 180 && ! isset($seen[$key])) {
                        $seen[$key] = true;
                        $data[$tag][] = $text;
                    }
                });
            }

            // Paragraphs (deduplicated, meaningful length)
            $seenP = [];
            $crawler->filter('p')->each(function (Crawler $node) use (&$data, &$seenP) {
                if (count($data['paragraphs']) >= 16) {
                    return;
                }
                $text = $this->cleanText($node->text());
                $key = mb_strtolower(mb_substr($text, 0, 60), 'UTF-8');
                if (mb_strlen($text) >= 35 && mb_strlen($text) <= 600 && ! isset($seenP[$key])) {
                    $seenP[$key] = true;
                    $data['paragraphs'][] = $text;
                }
            });

            // Structured Services (H2/H3 + next paragraph or card-like structure)
            $data['services'] = $this->extractServices($crawler, $data['h2'], $data['h3'], $data['paragraphs']);

            // Social links, mailto:, tel:
            $crawler->filter('a[href]')->each(function (Crawler $node) use (&$data) {
                $href = trim((string) $node->attr('href'));
                if ($href === '') {
                    return;
                }

                if (stripos($href, 'mailto:') === 0) {
                    $rawMail = explode('?', substr($href, 7))[0];
                    $clean = $this->intelligence->sanitizeEmail($rawMail);
                    if ($clean) {
                        $data['emails'][] = $clean;
                    }
                } elseif (stripos($href, 'tel:') === 0) {
                    $rawTel = trim(urldecode(substr($href, 4)));
                    if (strlen(preg_replace('/\D/', '', $rawTel)) >= 10) {
                        $data['phones'][] = $rawTel;
                    }
                } elseif (preg_match('/(wa\.me|api\.whatsapp\.com)/i', $href)) {
                    $data['social_links']['whatsapp'] = $href;
                    if (preg_match('/(?:wa\.me\/|phone=)(\d{10,15})/i', $href, $m)) {
                        $data['phones'][] = '+'.$m[1];
                    }
                } elseif (stripos($href, 'instagram.com/') !== false && ! $data['social_links']['instagram']) {
                    $data['social_links']['instagram'] = $href;
                } elseif (stripos($href, 'facebook.com/') !== false && ! $data['social_links']['facebook']) {
                    $data['social_links']['facebook'] = $href;
                } elseif (stripos($href, 'linkedin.com/') !== false && ! $data['social_links']['linkedin']) {
                    $data['social_links']['linkedin'] = $href;
                }
            });

            // Images (logo + hero + gallery) with smart resolution and pixel filtering
            $imageBundle = $this->extractImages($crawler, $baseOrigin, $url, $html);
            $data['logo_url'] = $imageBundle['logo'];
            $data['hero_image'] = $imageBundle['hero'];
            $data['images'] = $imageBundle['all'];

            // Brand Colors (meta theme-color + inline styles + CSS vars + linked CSS)
            $colors = $this->extractColors($crawler, $html, $baseOrigin);
            $data['colors'] = $colors;
            if (! empty($colors[0])) {
                $data['primary_color'] = $colors[0];
                $data['primary_contrast'] = $this->getContrastColor($colors[0]);
            }
            if (! empty($colors[1])) {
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
                    if ($clean && ! str_contains($clean, 'example.com') && ! str_contains($clean, 'sentry.io') && ! str_contains($clean, 'wixpress')) {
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
            Log::warning("Sniffer Error para {$url}: ".$e->getMessage());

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
            if (count($services) >= 6) {
                return;
            }
            $title = $this->cleanText($node->text());
            if (mb_strlen($title) < 4 || mb_strlen($title) > 70) {
                return;
            }

            $lower = mb_strtolower($title, 'UTF-8');
            $skipWords = ['sobre', 'contato', 'fale conosco', 'depoimentos', 'dúvidas', 'faq', 'blog', 'menu', 'onde estamos', 'localização', 'política'];
            foreach ($skipWords as $sw) {
                if (str_contains($lower, $sw)) {
                    return;
                }
            }
            if (isset($seen[$lower])) {
                return;
            }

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
                if (count($services) >= 6) {
                    break;
                }
                $lower = mb_strtolower($heading, 'UTF-8');
                if (isset($seen[$lower]) || mb_strlen($heading) > 70) {
                    continue;
                }
                $seen[$lower] = true;
                $services[] = [
                    'title' => $heading,
                    'description' => isset($paragraphs[$idx + 1]) ? Str::limit($paragraphs[$idx + 1], 150) : '',
                ];
            }
        }

        return $services;
    }

    private function extractImages(Crawler $crawler, string $baseOrigin, string $pageUrl, string $html = ''): array
    {
        $logo = null;
        $candidates = [];
        $seen = [];
        $order = 0;

        $consider = function (?string $raw, array $meta = []) use (&$logo, &$candidates, &$seen, &$order, $baseOrigin, $pageUrl) {
            $raw = trim((string) $raw);
            if ($raw === '' || str_starts_with($raw, 'data:') || str_starts_with($raw, 'blob:')) {
                return;
            }

            $resolved = $this->resolveUrl($raw, $baseOrigin, $pageUrl);
            if (! $resolved || ! filter_var($resolved, FILTER_VALIDATE_URL)) {
                return;
            }

            $lower = strtolower($resolved);
            $hay = strtolower($lower.' '.($meta['alt'] ?? '').' '.($meta['class'] ?? '').' '.($meta['id'] ?? ''));

            $isLogo = str_contains($hay, 'logo') || str_contains($hay, 'logotipo') || str_contains($hay, 'favicon') || str_contains($hay, 'brand');
            if ($isLogo) {
                if (! $logo) {
                    $logo = $resolved;
                }

                return;
            }

            $ignorePatterns = [
                '1x1', 'pixel', 'spacer', 'blank.gif', 'gravatar', 'wp-emoji', 's.w.org',
                'facebook.com/tr', 'doubleclick', 'analytics', '.ico', 'whatsapp', 'whats',
                'icon', 'sprite', 'avatar', 'loader', 'spinner', 'placeholder', 'transparent', 'blur_',
                '.woff', '.woff2', '.ttf', '.otf', '.eot', '.css', '.js',
            ];
            foreach ($ignorePatterns as $pattern) {
                if (str_contains($hay, $pattern)) {
                    return;
                }
            }

            $dimensions = $this->parseImageDimensions($resolved);
            $width = $dimensions[0] ?: (int) ($meta['width'] ?? 0);
            $height = $dimensions[1] ?: (int) ($meta['height'] ?? 0);

            // Descarta miniaturas, thumbnails de logo e placeholders de Wix/CDN.
            if ($width > 0 && $height > 0 && ($width < 300 || $height < 200)) {
                return;
            }
            if ($width > 0 && $height === 0 && $width < 300) {
                return;
            }
            if ($height > 0 && $width === 0 && $height < 200) {
                return;
            }

            $path = strtolower((string) parse_url($resolved, PHP_URL_PATH));
            if (str_ends_with($path, '.svg')) {
                return;
            }

            if (isset($seen[$resolved])) {
                return;
            }
            $seen[$resolved] = true;
            $order++;

            $heroHint = ! empty($meta['hero']) || ! empty($meta['og']);
            $score = max($width, $height)
                + ($heroHint ? 1200 : 0)
                + (! empty($meta['og']) ? 800 : 0)
                - ($order * 0.1);

            $candidates[] = ['url' => $resolved, 'score' => $score, 'hero' => $heroHint];
        };

        // 1. Open Graph / Twitter image (normalmente a melhor imagem de capa)
        foreach (['meta[property="og:image"]', 'meta[name="twitter:image"]'] as $selector) {
            if ($crawler->filter($selector)->count() > 0) {
                $consider($crawler->filter($selector)->first()->attr('content'), ['og' => true, 'hero' => true]);
            }
        }

        // 2. <picture><source srcset> — escolhe a maior variante
        $crawler->filter('picture source[srcset], picture source[data-srcset]')->each(function (Crawler $node) use ($consider) {
            $srcset = (string) ($node->attr('srcset') ?: $node->attr('data-srcset'));
            $best = $this->bestFromSrcset($srcset);
            if ($best) {
                $consider($best, ['class' => $node->attr('class')]);
            }
        });

        // 3. <img> com suporte a lazy-load, data-src, srcset e placeholders
        $crawler->filter('img')->each(function (Crawler $node) use ($consider) {
            $src = (string) $node->attr('src');
            $srcLower = strtolower($src);
            $lazy = $node->attr('data-src') ?: $node->attr('data-lazy-src') ?: $node->attr('data-original');

            // Se a imagem está diretamente dentro de um <picture>, usa a maior
            // variante do <source>. O Crawler::ancestors() é impreciso aqui,
            // então usamos o DOMNode pai.
            $pictureBest = null;
            $domNode = $node->getNode(0);
            $parentNode = $domNode?->parentNode;
            if ($parentNode && strtolower($parentNode->nodeName) === 'picture') {
                foreach ($parentNode->getElementsByTagName('source') as $sourceNode) {
                    $srcset = $sourceNode->getAttribute('srcset') ?: $sourceNode->getAttribute('data-srcset');
                    if ($srcset !== '') {
                        $candidate = $this->bestFromSrcset($srcset);
                        if ($candidate) {
                            $pictureBest = $candidate;
                            break;
                        }
                    }
                }
            }

            if ($lazy && (
                $src === ''
                || str_starts_with($srcLower, 'data:')
                || str_contains($srcLower, 'placeholder')
                || str_contains($srcLower, 'loader')
                || str_contains($srcLower, 'blank')
                || str_contains($srcLower, 'spinner')
            )) {
                $src = (string) $lazy;
            }

            $srcset = $node->attr('srcset') ?: $node->attr('data-srcset');
            if ($srcset && ($best = $this->bestFromSrcset((string) $srcset))) {
                $src = $best;
            }
            if ($pictureBest) {
                $src = $pictureBest;
            }

            if (trim($src) === '') {
                return;
            }

            $class = strtolower((string) $node->attr('class'));
            $alt = strtolower((string) $node->attr('alt'));
            $isHero = str_contains($class, 'hero')
                || str_contains($class, 'banner')
                || str_contains($alt, 'hero')
                || str_contains($alt, 'banner')
                || str_contains(strtolower($src), 'hero')
                || str_contains(strtolower($src), 'banner');

            $consider($src, [
                'alt' => $alt,
                'class' => $class,
                'id' => $node->attr('id'),
                'width' => $node->attr('width'),
                'height' => $node->attr('height'),
                'hero' => $isHero,
            ]);
        });

        // 4. Backgrounds inline (hero de muitos sites modernos)
        $crawler->filter('[style*="url("]')->each(function (Crawler $node) use ($consider) {
            if (preg_match_all('/url\(\s*([\'"]?)(.*?)\1\s*\)/i', (string) $node->attr('style'), $matches)) {
                foreach ($matches[2] as $url) {
                    $consider($url, ['class' => $node->attr('class'), 'id' => $node->attr('id')]);
                }
            }
        });

        // 5. Backgrounds declarados em blocos <style> (hero via CSS)
        if ($html !== '' && preg_match_all('/background(?:-image)?\s*:\s*url\(\s*([\'"]?)(.*?)\1\s*\)/i', $html, $matches)) {
            foreach ($matches[2] as $url) {
                $consider($url);
            }
        }

        usort($candidates, fn ($a, $b) => $b['score'] <=> $a['score']);

        $all = [];
        foreach ($candidates as $candidate) {
            if (! in_array($candidate['url'], $all, true)) {
                $all[] = $candidate['url'];
            }
        }

        $hero = null;
        foreach ($candidates as $candidate) {
            if ($candidate['hero']) {
                $hero = $candidate['url'];
                break;
            }
        }
        if (! $hero && ! empty($all[0])) {
            $hero = $all[0];
        }

        return [
            'logo' => $logo,
            'hero' => $hero,
            'all' => array_slice($all, 0, 12),
        ];
    }

    /**
     * Escolhe a maior variante de um atributo srcset.
     */
    private function bestFromSrcset(?string $srcset): ?string
    {
        $srcset = trim((string) $srcset);
        if ($srcset === '') {
            return null;
        }

        $best = null;
        $bestWidth = -1;

        foreach (explode(',', $srcset) as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }

            $bits = preg_split('/\s+/', $part) ?: [];
            $url = trim((string) ($bits[0] ?? ''));
            if ($url === '') {
                continue;
            }

            $width = 0;
            if (isset($bits[1]) && preg_match('/^(\d+)w$/i', $bits[1], $matches)) {
                $width = (int) $matches[1];
            }
            if ($width === 0) {
                $dimensions = $this->parseImageDimensions($url);
                $width = $dimensions[0];
            }

            if ($width >= $bestWidth) {
                $bestWidth = $width;
                $best = $url;
            }
        }

        return $best;
    }

    /**
     * Extrai largura/altura de padrões comuns de URL:
     * ?w=1200, /w_2500,h_1330/, 768x823, etc.
     *
     * @return array{0:int,1:int}
     */
    private function parseImageDimensions(string $url): array
    {
        $width = 0;
        $height = 0;

        if (preg_match_all('/(?:[?&](?:w|width)=|[\/_,]w_)(\d{2,5})/i', $url, $matches)) {
            $width = max(array_map('intval', $matches[1]));
        }
        if (preg_match_all('/(?:[?&](?:h|height)=|[\/_,]h_)(\d{2,5})/i', $url, $matches)) {
            $height = max(array_map('intval', $matches[1]));
        }
        if (preg_match('/(?:[-_])(\d{2,5})x(\d{2,5})(?:[.\-_]|$)/i', $url, $matches)) {
            $width = max($width, (int) $matches[1]);
            $height = max($height, (int) $matches[2]);
        }

        return [$width, $height];
    }

    private function resolveUrl(string $raw, string $baseOrigin, string $pageUrl): string
    {
        if (preg_match('~^https?://~i', $raw)) {
            return $raw;
        }
        if (str_starts_with($raw, '//')) {
            return 'https:'.$raw;
        }
        if (str_starts_with($raw, '/')) {
            return rtrim($baseOrigin, '/').$raw;
        }
        $dir = dirname(parse_url($pageUrl, PHP_URL_PATH) ?: '/');
        $dir = $dir === '.' || $dir === '\\' ? '' : rtrim($dir, '/');

        return rtrim($baseOrigin, '/').$dir.'/'.ltrim($raw, '/');
    }

    private function extractColors(Crawler $crawler, string $html, string $baseOrigin): array
    {
        $scores = [];

        $addColor = function (string $hex, int $weight = 1) use (&$scores) {
            $hex = $this->normalizeHex($hex);
            if (! $hex || $this->isNeutralColor($hex)) {
                return;
            }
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
            if ($fetched >= 2) {
                return;
            }
            $href = (string) $node->attr('href');
            if (str_contains($href, 'fonts.googleapis') || str_contains($href, 'font-awesome') || str_contains($href, 'cdnjs')) {
                return;
            }
            $cssUrl = $this->resolveUrl($href, $baseOrigin, $baseOrigin.'/');
            if (! \App\Support\SafeUrlValidator::isSafeExternalUrl($cssUrl)) {
                return;
            }
            try {
                $res = Http::withOptions(['allow_redirects' => ['max' => 2]])->timeout(4)->get($cssUrl);
                if ($res->successful() && strlen($res->body()) < 400000) {
                    $cssBlob .= "\n".$res->body();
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
        if (! preg_match('/^#([a-f0-9]{3}|[a-f0-9]{6})$/', $color, $m)) {
            return null;
        }
        $h = $m[1];
        if (strlen($h) === 3) {
            $h = $h[0].$h[0].$h[1].$h[1].$h[2].$h[2];
        }

        return '#'.strtoupper($h);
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
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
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
        $content .= '- **Nicho:** '.($lead->niche ?: 'Não definido')."\n";
        $content .= '- **Telefone:** '.($lead->phone ?: ($data['phones'][0] ?? 'N/A'))."\n";
        $content .= '- **E-mail:** '.($lead->email ?: ($data['emails'][0] ?? 'N/A'))."\n";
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
        if (! empty($data['logo_url'])) {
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
        $content .= '- **CNPJs:** '.(! empty($data['cnpjs']) ? implode(', ', $data['cnpjs']) : 'Nenhum')."\n";
        $content .= '- **Registros:** '.(! empty($data['registrations']) ? implode(', ', $data['registrations']) : 'Nenhum')."\n";
        $content .= '- **E-mails:** '.(! empty($data['emails']) ? implode(', ', $data['emails']) : 'Nenhum')."\n";
        $content .= '- **Telefones:** '.(! empty($data['phones']) ? implode(', ', $data['phones']) : 'Nenhum')."\n";

        return $content;
    }
}
