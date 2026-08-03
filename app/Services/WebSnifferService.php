<?php

namespace App\Services;

use App\Models\Lead;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WebSnifferService
{
    /**
     * Scrape website and return extracted data.
     */
    public function sniff(string $url): ?array
    {
        try {
            // Add http:// if missing
            if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
                $url = "http://" . $url;
            }

            // Ignorar domínios genéricos de redes sociais e Linktree
            $genericDomains = ['instagram.com', 'facebook.com', 'linkedin.com', 'wa.me', 'api.whatsapp.com', 'linktr.ee', 'tiktok.com'];
            $parsedHost = parse_url($url, PHP_URL_HOST);
            $host = (string) ($parsedHost ?: '');
            
            foreach ($genericDomains as $domain) {
                if (str_contains($host, $domain)) {
                    // Retorna dados vazios para que o gerador preencha com o nicho (fallback)
                    return [
                        'url' => $url,
                        'title' => '',
                        'meta_description' => '',
                        'h1' => [],
                        'h2' => [],
                        'paragraphs' => [],
                        'images' => [],
                        'colors' => [],
                    ];
                }
            }

            $response = Http::withoutVerifying()->timeout(15)->get($url);

            if (!$response->successful()) {
                throw new \Exception("A requisição HTTP falhou com o status: " . $response->status());
            }

            $html = $response->body();
            $crawler = new Crawler($html);

            $data = [
                'url' => $url,
                'title' => '',
                'meta_description' => '',
                'h1' => [],
                'h2' => [],
                'paragraphs' => [],
                'images' => [],
                'colors' => [],
                'emails' => [],
                'phones' => [],
                'cnpjs' => [],
                'registrations' => [],
            ];

            // Title
            if ($crawler->filter('title')->count() > 0) {
                $data['title'] = trim($crawler->filter('title')->text());
            }

            // Meta description
            if ($crawler->filter('meta[name="description"]')->count() > 0) {
                $data['meta_description'] = trim($crawler->filter('meta[name="description"]')->attr('content'));
            }

            // H1
            $crawler->filter('h1')->each(function (Crawler $node) use (&$data) {
                $text = trim($node->text());
                if (!empty($text)) $data['h1'][] = $text;
            });

            // H2
            $crawler->filter('h2')->each(function (Crawler $node) use (&$data) {
                $text = trim($node->text());
                if (!empty($text)) $data['h2'][] = $text;
            });

            // Paragraphs (first 10 meaningful ones)
            $crawler->filter('p')->each(function (Crawler $node) use (&$data) {
                if (count($data['paragraphs']) >= 10) return;
                $text = trim($node->text());
                if (strlen($text) > 30) {
                    $data['paragraphs'][] = $text;
                }
            });

            // Images (src)
            $crawler->filter('img')->each(function (Crawler $node) use (&$data) {
                if (count($data['images']) >= 5) return;
                $src = $node->attr('src');
                if (!empty($src) && !Str::startsWith($src, 'data:image')) {
                    // Make absolute URL if relative
                    if (!preg_match("~^(?:f|ht)tps?://~i", $src)) {
                        $src = rtrim($data['url'], '/') . '/' . ltrim($src, '/');
                    }
                    $data['images'][] = $src;
                }
            });

            // Extract Colors
            $colors = [];
            if (preg_match_all('/#([a-fA-F0-9]{6}|[a-fA-F0-9]{3})\b/', $html, $matches)) {
                foreach ($matches[0] as $color) {
                    $color = strtolower($color);
                    $colors[$color] = ($colors[$color] ?? 0) + 1;
                }
            }
            if (preg_match_all('/rgba?\(\s*\d+\s*,\s*\d+\s*,\s*\d+(?:\s*,\s*[\d.]+)?\s*\)/i', $html, $matches)) {
                foreach ($matches[0] as $color) {
                    $color = strtolower(str_replace(' ', '', $color));
                    $colors[$color] = ($colors[$color] ?? 0) + 1;
                }
            }
            $boringColors = ['#fff', '#ffffff', '#000', '#000000', '#111', '#111111', '#222', '#222222', '#eee', '#eeeeee', '#f5f5f5', 'rgb(255,255,255)', 'rgb(0,0,0)'];
            foreach ($boringColors as $bc) {
                unset($colors[$bc]);
            }
            arsort($colors);
            $data['colors'] = array_slice(array_keys($colors), 0, 3);

            // Extract raw text for regex mining
            $rawText = $crawler->text();

            if (preg_match_all('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $rawText, $matches)) {
                $data['emails'] = array_values(array_unique($matches[0]));
            }
            if (preg_match_all('/(?:\+55\s?)?(?:\(?\d{2}\)?\s?)?\d{4,5}[-\s]?\d{4}/', $rawText, $matches)) {
                // Filter out fake phones like CNPJ parts, basic cleanup
                $validPhones = array_filter($matches[0], function($p) { return strlen(preg_replace('/\D/', '', $p)) >= 10; });
                $data['phones'] = array_values(array_unique($validPhones));
            }
            if (preg_match_all('/\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2}/', $rawText, $matches)) {
                $data['cnpjs'] = array_values(array_unique($matches[0]));
            }
            if (preg_match_all('/(?:CRM|CRO|CFM|OAB|CRECI|CORE|CRMV)[-\s]?[A-Z]{0,2}[-\s]?\d+/i', $rawText, $matches)) {
                $data['registrations'] = array_values(array_unique($matches[0]));
            }

            return $data;

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            \Log::error("Sniffer Connection Error: " . $e->getMessage());
            throw new \Exception("Erro de conexão (timeout ou site fora do ar). Detalhe: " . $e->getMessage());
        } catch (\Exception $e) {
            \Log::error("Sniffer Error: " . $e->getMessage());
            throw new \Exception("Erro inesperado na varredura: " . $e->getMessage());
        }
    }

    /**
     * Generate the sniffed data into Markdown content.
     */
    public function generateMarkdown(Lead $lead, array $data): string
    {
        $content = "# {$lead->name}\n\n";
        $content .= "## Informações Básicas\n";
        $content .= "- **Nicho:** {$lead->niche}\n";
        $content .= "- **Telefone:** {$lead->phone}\n";
        $content .= "- **E-mail:** {$lead->email}\n";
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

        $content .= "\n## Imagens de Destaque\n";
        foreach ($data['images'] as $img) {
            $content .= "- {$img}\n";
        }

        $content .= "\n## Paleta de Cores Extraída\n";
        foreach ($data['colors'] as $color) {
            $content .= "- {$color}\n";
        }

        $content .= "\n## Dados Encontrados no Site\n";
        
        $content .= "### CNPJs\n";
        if (!empty($data['cnpjs'])) {
            foreach ($data['cnpjs'] as $cnpj) {
                $content .= "- {$cnpj}\n";
            }
        } else {
            $content .= "- *Nenhum CNPJ encontrado*\n";
        }
        
        $content .= "\n### Registros Profissionais (CRM/CRO/OAB/etc)\n";
        if (!empty($data['registrations'])) {
            foreach ($data['registrations'] as $reg) {
                $content .= "- {$reg}\n";
            }
        } else {
            $content .= "- *Nenhum registro encontrado*\n";
        }
        
        $content .= "\n### E-mails no Site\n";
        if (!empty($data['emails'])) {
            foreach ($data['emails'] as $em) {
                $content .= "- {$em}\n";
            }
        } else {
            $content .= "- *Nenhum e-mail encontrado*\n";
        }

        $content .= "\n### Telefones no Site\n";
        if (!empty($data['phones'])) {
            foreach ($data['phones'] as $ph) {
                $content .= "- {$ph}\n";
            }
        } else {
            $content .= "- *Nenhum telefone válido encontrado*\n";
        }

        return $content;
    }
}
