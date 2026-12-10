<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Support\Collection;

class LeadIntelligenceService
{
    public const AWARENESS_META = [
        'inconsciente' => [
            'level' => 1,
            'label' => 'Nível 1 · Inconsciente',
            'short' => 'Inconsciente',
            'color' => '#D86B5A',
            'bg' => 'rgba(216, 107, 90, 0.16)',
            'desc' => 'Sem presença digital estruturada (sem site ou perfil muito incompleto). Precisa ser educado sobre a perda de clientes.',
            'action' => 'Enviar abordagem educativa + demonstração visual gratuita.',
        ],
        'problema' => [
            'level' => 2,
            'label' => 'Nível 2 · Consciente do Problema',
            'short' => 'Consc. do Problema',
            'color' => '#E0A23E',
            'bg' => 'rgba(224, 162, 62, 0.16)',
            'desc' => 'Usa site genérico (Instagram/Linktree/Wix) ou possui reputação/conversão abaixo do potencial.',
            'action' => 'Gerar protótipo personalizado e mostrar ganho imediato de autoridade.',
        ],
        'solucao' => [
            'level' => 3,
            'label' => 'Nível 3 · Consciente da Solução',
            'short' => 'Consc. da Solução',
            'color' => '#8FAEBF',
            'bg' => 'rgba(143, 174, 191, 0.16)',
            'desc' => 'Já possui site próprio e dados estruturados. Sabe o valor do digital e busca modernização ou performance.',
            'action' => 'Clonar e redesenhar o site atual com copy/UI superior para comparação lado a lado.',
        ],
        'produto' => [
            'level' => 4,
            'label' => 'Nível 4 · Consciente do Produto',
            'short' => 'Consc. do Produto',
            'color' => '#D98E5F',
            'bg' => 'rgba(217, 142, 95, 0.18)',
            'desc' => 'Já interagiu (respondeu/interesse) ou já possui página modelo gerada para avaliação.',
            'action' => 'Apresentar preview responsivo ao vivo e enviar proposta comercial.',
        ],
        'pronto' => [
            'level' => 5,
            'label' => 'Nível 5 · Pronto para Compra',
            'short' => 'Pronto p/ Compra',
            'color' => '#86B08A',
            'bg' => 'rgba(134, 176, 138, 0.16)',
            'desc' => 'Proposta enviada, negociação avançada ou cliente fechado/contrato ativo.',
            'action' => 'Formalizar contrato, acompanhar faturamento e upsell recorrente.',
        ],
    ];

    public const TIER_META = [
        'S' => ['label' => 'Tier S · Top Oportunidade', 'color' => '#86B08A', 'bg' => 'rgba(134, 176, 138, 0.18)'],
        'A' => ['label' => 'Tier A · Alta Prioridade', 'color' => '#C8794A', 'bg' => 'rgba(200, 121, 74, 0.18)'],
        'B' => ['label' => 'Tier B · Potencial Médio', 'color' => '#8FAEBF', 'bg' => 'rgba(143, 174, 191, 0.16)'],
        'C' => ['label' => 'Tier C · Base Inicial', 'color' => '#9D8D7D', 'bg' => 'rgba(157, 141, 125, 0.16)'],
    ];

    public const GENERIC_DOMAINS = [
        'wixsite.com', 'wordpress.com', 'sites.google.com', 'linktr.ee',
        'fb.com', 'facebook.com', 'instagram.com', 'blogspot.com',
        'github.io', 'wa.me', 'api.whatsapp.com', 'tiktok.com', 'linkedin.com',
        'beacons.ai', 'bio.link', 'carrd.co',
    ];

    /**
     * Clean a possibly corrupted email string (e.g. concatenated phone/text from DOM).
     */
    public function sanitizeEmail(?string $raw): ?string
    {
        if (empty($raw)) {
            return null;
        }

        $raw = trim($raw);

        // Strip leading phone/number artifacts glued to email local-part (e.g. "99730-7689administrativo@...")
        $raw = preg_replace('/^[\d\s\-\(\)\+]+(?=[a-zA-Z])/', '', $raw);

        // Extract clean email stopping at recognized TLDs (handles trailing glued words like ".com.brSpirlaTech")
        if (preg_match('/([a-zA-Z][a-zA-Z0-9._%+-]*@[a-zA-Z0-9.-]+\.(?:com\.br|org\.br|net\.br|gov\.br|edu\.br|adv\.br|med\.br|arq\.br|eng\.br|odo\.br|ind\.br|inf\.br|com|net|org|io|co|br|online|site|tech|app|dev|store|digital|agency|studio|clinic|health|pro))/i', $raw, $m)) {
            $candidate = strtolower($m[1]);
            if (filter_var($candidate, FILTER_VALIDATE_EMAIL)) {
                return $candidate;
            }
        }

        if (filter_var($raw, FILTER_VALIDATE_EMAIL) && !preg_match('/\.[a-z]{12,}$/i', $raw)) {
            return strtolower($raw);
        }

        return null;
    }

    /**
     * Normalize phone number to digits only (with Brazil country code normalization).
     */
    public function normalizePhone(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $phone);
        if (strlen($digits) < 8) {
            return null;
        }

        // Normalize 10 or 11 digit BR phone by prefixing 55
        if (strlen($digits) === 10 || strlen($digits) === 11) {
            $digits = '55' . $digits;
        }

        return $digits;
    }

    /**
     * Extract 2-digit Brazilian DDD from phone.
     */
    public function extractDdd(?string $phone): ?string
    {
        $digits = $this->normalizePhone($phone);
        if (!$digits) {
            return null;
        }

        if (str_starts_with($digits, '55') && strlen($digits) >= 12) {
            $ddd = substr($digits, 2, 2);
            if ((int) $ddd >= 11 && (int) $ddd <= 99) {
                return $ddd;
            }
        }

        if (preg_match('/(?:\+55\s?)?\(?([1-9][0-9])\)?/', (string) $phone, $m)) {
            return $m[1];
        }

        return null;
    }

    /**
     * Normalize website domain (lowercase, no scheme/www/path).
     */
    public function normalizeDomain(?string $website): ?string
    {
        if (empty($website)) {
            return null;
        }

        $url = trim($website);
        if (!preg_match('~^https?://~i', $url)) {
            $url = 'https://' . $url;
        }

        $host = parse_url($url, PHP_URL_HOST);
        if (!$host) {
            return null;
        }

        $host = strtolower(preg_replace('/^www\./i', '', $host));

        // Do not treat social/generic domains as unique business domains for duplicate matching
        foreach (self::GENERIC_DOMAINS as $generic) {
            if ($host === $generic || str_ends_with($host, '.' . $generic)) {
                return null;
            }
        }

        return $host;
    }

    /**
     * Classify website type: none | generic | custom.
     */
    public function classifyWebsite(?string $website): string
    {
        if (empty(trim((string) $website))) {
            return 'none';
        }

        $lower = strtolower(trim($website));
        foreach (self::GENERIC_DOMAINS as $domain) {
            if (str_contains($lower, $domain)) {
                return 'generic';
            }
        }

        return 'custom';
    }

    /**
     * Extract niche from search query cleanly.
     */
    public function extractNiche(?string $searchQuery, ?string $existingNiche = null): string
    {
        if (!empty(trim((string) $existingNiche)) && strtolower(trim((string) $existingNiche)) !== 'outros') {
            return trim($existingNiche);
        }

        if (empty(trim((string) $searchQuery)) || in_array(strtolower($searchQuery), ['sniffer_manual', 'manual', 'webhook'])) {
            return 'Serviços Especializados';
        }

        $candidate = trim(preg_split('/\s+(?:em|no|na|nos|nas|perto de)\s+/i', $searchQuery)[0] ?? $searchQuery);
        return mb_convert_case(trim($candidate), MB_CASE_TITLE, 'UTF-8') ?: 'Outros';
    }

    /**
     * Evaluate full intelligence metrics for a lead dataset or model.
     */
    public function evaluate(array $data, int $generatedPagesCount = 0): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        $email = $this->sanitizeEmail($data['email'] ?? null);
        $phone = trim((string) ($data['phone'] ?? ''));
        $address = trim((string) ($data['address'] ?? ''));
        $website = trim((string) ($data['website'] ?? ''));
        $rating = (float) ($data['rating'] ?? 0.0);
        $reviews = (int) ($data['reviews_count'] ?? ($data['user_ratings_total'] ?? 0));
        $status = (string) ($data['prospecting_status'] ?? 'sem_contato');
        $contractStatus = (string) ($data['contract_status'] ?? 'sem_contrato');

        $websiteType = $this->classifyWebsite($website);
        $normalizedPhone = $this->normalizePhone($phone);
        $normalizedDomain = $this->normalizeDomain($website);
        $ddd = !empty($data['ddd']) ? $data['ddd'] : $this->extractDdd($phone);

        // 1. Contactability & Data Completeness (max 45 pts)
        $completeness = 0;
        if ($name !== '') $completeness += 5;
        if ($normalizedPhone !== null) $completeness += 15;
        if ($email !== null) $completeness += 10;
        if ($address !== '') $completeness += 5;
        if ($website !== '') $completeness += 10;

        // 2. Digital Opportunity Score (max 30 pts)
        // Agencies make the highest ROI on businesses with custom outdated sites ready to redesign,
        // generic sites, or no site at all with reachable phone.
        $digitalOpportunity = match ($websiteType) {
            'custom' => 26,  // Ready for automated Sniffer redesign & direct visual comparison
            'generic' => 30, // Maximum urgency: relies on Linktree/Instagram
            default => $normalizedPhone ? 22 : 10, // No site yet
        };

        // 3. Reputation & Market Signal (max 15 pts)
        $reputation = 6;
        if ($reviews >= 20 && $rating >= 4.2) {
            $reputation = 15; // Proven active business with budget
        } elseif ($reviews >= 5 && $rating >= 3.8) {
            $reputation = 12;
        } elseif ($reviews > 0) {
            $reputation = 10; // Needs reputation + digital boost
        }

        // 4. Engagement & Funnel Momentum (max 10 pts)
        $engagement = match ($status) {
            'fechado' => 10,
            'proposta_enviada' => 9,
            'interesse' => 8,
            'processando', 'respondeu' => 6,
            'contato_inicial' => 4,
            default => $generatedPagesCount > 0 ? 5 : 2,
        };

        $profileScore = min(100, $completeness + $digitalOpportunity + $reputation + $engagement);

        // AQC (0-100) aligned with profile completeness + digital readiness
        $aqc = min(100, (int) round(
            ($name !== '' ? 10 : 0) +
            ($normalizedPhone ? 25 : 0) +
            ($email ? 20 : 0) +
            ($address !== '' ? 15 : 0) +
            ($website !== '' ? 20 : 0) +
            ($reviews > 0 || $rating > 0 ? 10 : 0)
        ));

        // 5. Awareness Level (5 stages)
        if ($contractStatus === 'ativo' || in_array($status, ['proposta_enviada', 'fechado'], true)) {
            $awareness = 'pronto';
        } elseif (in_array($status, ['respondeu', 'processando', 'interesse'], true) || $generatedPagesCount > 0) {
            $awareness = 'produto';
        } elseif ($websiteType === 'custom' && ($email !== null || $reviews >= 10)) {
            $awareness = 'solucao';
        } elseif ($websiteType === 'generic' || $websiteType === 'custom' || $status === 'contato_inicial') {
            $awareness = 'problema';
        } else {
            $awareness = 'inconsciente';
        }

        // 6. Priority Tier (Ranking S / A / B / C)
        $priorityTier = match (true) {
            $profileScore >= 80 => 'S',
            $profileScore >= 65 => 'A',
            $profileScore >= 45 => 'B',
            default => 'C',
        };

        return [
            'email' => $email,
            'ddd' => $ddd,
            'website_type' => $websiteType,
            'normalized_phone' => $normalizedPhone,
            'normalized_domain' => $normalizedDomain,
            'aqc' => $aqc,
            'profile_score' => $profileScore,
            'awareness_level' => $awareness,
            'priority_tier' => $priorityTier,
            'score_breakdown' => [
                'completeness' => $completeness,
                'completeness_max' => 45,
                'digital_opportunity' => $digitalOpportunity,
                'digital_opportunity_max' => 30,
                'reputation' => $reputation,
                'reputation_max' => 15,
                'engagement' => $engagement,
                'engagement_max' => 10,
            ],
        ];
    }

    /**
     * Multi-key duplicate detector: checks place_id, normalized_phone, normalized_domain, email, or normalized name+ddd.
     * Returns ['lead' => Lead, 'reason' => string] or null.
     */
    public function findDuplicate(array $attrs, ?int $ignoreLeadId = null): ?array
    {
        $baseQuery = fn () => Lead::query()->when($ignoreLeadId, fn ($q) => $q->where('id', '!=', $ignoreLeadId));

        if (!empty($attrs['place_id'])) {
            $match = $baseQuery()->where('place_id', $attrs['place_id'])->first();
            if ($match) {
                return ['lead' => $match, 'reason' => 'Place ID idêntico'];
            }
        }

        $normPhone = $this->normalizePhone($attrs['phone'] ?? null);
        if ($normPhone) {
            $match = $baseQuery()->where('normalized_phone', $normPhone)->first();
            if ($match) {
                return ['lead' => $match, 'reason' => 'Telefone duplicado'];
            }
        }

        $normDomain = $this->normalizeDomain($attrs['website'] ?? null);
        if ($normDomain) {
            $match = $baseQuery()->where('normalized_domain', $normDomain)->first();
            if ($match) {
                return ['lead' => $match, 'reason' => 'Domínio/Website duplicado (' . $normDomain . ')'];
            }
        }

        $cleanEmail = $this->sanitizeEmail($attrs['email'] ?? null);
        if ($cleanEmail) {
            $match = $baseQuery()->whereRaw('LOWER(email) = ?', [$cleanEmail])->first();
            if ($match) {
                return ['lead' => $match, 'reason' => 'E-mail duplicado'];
            }
        }

        $name = mb_strtolower(trim((string) ($attrs['name'] ?? '')), 'UTF-8');
        $ddd = $attrs['ddd'] ?? $this->extractDdd($attrs['phone'] ?? null);
        if ($name !== '' && strlen($name) >= 4) {
            $q = $baseQuery()->whereRaw('LOWER(TRIM(name)) = ?', [$name]);
            if ($ddd) {
                $q->where('ddd', $ddd);
            }
            $match = $q->first();
            if ($match) {
                return ['lead' => $match, 'reason' => 'Mesmo nome' . ($ddd ? " e DDD ({$ddd})" : '')];
            }
        }

        return null;
    }

    /**
     * Find all duplicate groups across the current tenant database.
     */
    public function findAllDuplicateGroups(): array
    {
        $leads = Lead::withCount('generatedPages')->orderByDesc('profile_score')->orderBy('id')->get();
        $groups = [];
        $groupedIds = [];

        $buckets = [
            'Telefone' => [],
            'Domínio' => [],
            'E-mail' => [],
            'Nome + DDD' => [],
        ];

        foreach ($leads as $lead) {
            if ($lead->normalized_phone) {
                $buckets['Telefone'][$lead->normalized_phone][] = $lead;
            }
            if ($lead->normalized_domain) {
                $buckets['Domínio'][$lead->normalized_domain][] = $lead;
            }
            if ($lead->email) {
                $buckets['E-mail'][strtolower($lead->email)][] = $lead;
            }
            $nameKey = mb_strtolower(trim($lead->name), 'UTF-8') . '|' . ($lead->ddd ?: '');
            if (mb_strlen(trim($lead->name)) >= 4) {
                $buckets['Nome + DDD'][$nameKey][] = $lead;
            }
        }

        foreach ($buckets as $criterion => $map) {
            foreach ($map as $key => $items) {
                if (count($items) > 1) {
                    $ids = array_map(fn ($l) => $l->id, $items);
                    sort($ids);
                    $sig = implode('-', $ids);
                    if (isset($groupedIds[$sig])) {
                        continue;
                    }
                    $groupedIds[$sig] = true;
                    $groups[] = [
                        'criterion' => $criterion,
                        'key' => $key,
                        'primary' => $items[0],
                        'duplicates' => array_slice($items, 1),
                        'leads' => $items,
                    ];
                }
            }
        }

        return $groups;
    }

    /**
     * Recalculate intelligence, clean corrupted emails/phones/domains for all leads.
     */
    public function recalculateAll(): int
    {
        $count = 0;
        $leads = Lead::withCount('generatedPages')->get();

        foreach ($leads as $lead) {
            $eval = $this->evaluate($lead->toArray(), (int) $lead->generated_pages_count);
            $niche = $this->extractNiche($lead->search_query, $lead->niche);

            $lead->fill([
                'niche' => $niche,
                'email' => $eval['email'],
                'ddd' => $eval['ddd'],
                'website_type' => $eval['website_type'],
                'normalized_phone' => $eval['normalized_phone'],
                'normalized_domain' => $eval['normalized_domain'],
                'aqc' => $eval['aqc'],
                'profile_score' => $eval['profile_score'],
                'awareness_level' => $eval['awareness_level'],
                'priority_tier' => $eval['priority_tier'],
                'score_breakdown' => $eval['score_breakdown'],
            ]);
            $lead->save();
            $count++;
        }

        return $count;
    }

    /**
     * Merge a duplicate lead into a primary lead, preserving best fields, activities, and generated pages.
     */
    public function mergeLeads(Lead $primary, Lead $duplicate): Lead
    {
        $fieldsToFill = ['email', 'phone', 'address', 'website', 'ddd', 'scraped_markdown'];
        foreach ($fieldsToFill as $field) {
            if (empty($primary->{$field}) && !empty($duplicate->{$field})) {
                $primary->{$field} = $duplicate->{$field};
            }
        }

        if ($duplicate->ticket_value > $primary->ticket_value) {
            $primary->ticket_value = $duplicate->ticket_value;
        }
        if ($primary->contract_status === 'sem_contrato' && $duplicate->contract_status !== 'sem_contrato') {
            $primary->contract_status = $duplicate->contract_status;
        }
        if (!$primary->contract_file && $duplicate->contract_file) {
            $primary->contract_file = $duplicate->contract_file;
        }

        // Reassign activities & non-conflicting generated pages
        $duplicate->activities()->update(['lead_id' => $primary->id]);
        foreach ($duplicate->generatedPages as $page) {
            $exists = $primary->generatedPages()->where('template_name', $page->template_name)->exists();
            if (!$exists) {
                $page->update(['lead_id' => $primary->id]);
            }
        }

        $duplicate->delete();

        $eval = $this->evaluate($primary->toArray(), $primary->generatedPages()->count());
        $primary->fill($eval)->save();

        return $primary->fresh();
    }

    public static function getAwarenessMeta(?string $level): array
    {
        return self::AWARENESS_META[$level ?? 'inconsciente'] ?? self::AWARENESS_META['inconsciente'];
    }

    public static function getTierMeta(?string $tier): array
    {
        return self::TIER_META[$tier ?? 'C'] ?? self::TIER_META['C'];
    }
}
