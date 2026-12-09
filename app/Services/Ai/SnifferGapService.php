<?php

namespace App\Services\Ai;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Services\WebSnifferService;

/**
 * Detecta o que o sniffer não conseguiu extrair de um lead/página e
 * normaliza as respostas do operador (ou da IA) em patches aplicáveis.
 *
 * Formato de uma lacuna:
 * [
 *   key, target (lead|copy), field, label, priority (critical|recommended),
 *   question, type, value, source (sniffer|operator|missing)
 * ]
 */
class SnifferGapService
{
    public const LEAD_FIELDS = [
        'name' => ['label' => 'Nome da empresa', 'type' => 'text', 'priority' => 'critical', 'question' => 'Qual é o nome da empresa?'],
        'phone' => ['label' => 'WhatsApp / telefone', 'type' => 'phone', 'priority' => 'critical', 'question' => 'Qual é o WhatsApp com DDD?'],
        'email' => ['label' => 'E-mail de contato', 'type' => 'email', 'priority' => 'recommended', 'question' => 'Qual e-mail deve receber os contatos?'],
        'address' => ['label' => 'Endereço', 'type' => 'text', 'priority' => 'recommended', 'question' => 'Qual é o endereço (rua, número, bairro e cidade)?'],
        'niche' => ['label' => 'Nicho / segmento', 'type' => 'text', 'priority' => 'critical', 'question' => 'Qual é o nicho da empresa em poucas palavras?'],
        'website' => ['label' => 'Site atual', 'type' => 'url', 'priority' => 'optional', 'question' => 'A empresa tem site? Qual o endereço?'],
    ];

    public const COPY_FIELDS = [
        'HERO_TITULO' => ['label' => 'Título do hero', 'type' => 'text', 'priority' => 'critical', 'question' => 'Qual a frase principal do hero?'],
        'HERO_PARAGRAFO' => ['label' => 'Descrição do hero', 'type' => 'textarea', 'priority' => 'critical', 'question' => 'Como você descreveria o serviço em 2 frases?'],
        'SOBRE_PARAGRAFO' => ['label' => 'Texto sobre a empresa', 'type' => 'textarea', 'priority' => 'recommended', 'question' => 'Conte a história da empresa em um parágrafo.'],
        'SERVICO_CARD_1_TITULO' => ['label' => 'Serviço 1', 'type' => 'text', 'priority' => 'recommended', 'question' => 'Qual o principal serviço oferecido?'],
        'SERVICO_CARD_1_TEXTO' => ['label' => 'Descrição do serviço 1', 'type' => 'textarea', 'priority' => 'recommended', 'question' => 'O que está incluso no principal serviço?'],
        'SERVICO_CARD_2_TITULO' => ['label' => 'Serviço 2', 'type' => 'text', 'priority' => 'optional', 'question' => 'Qual o segundo serviço?'],
        'SERVICO_CARD_3_TITULO' => ['label' => 'Serviço 3', 'type' => 'text', 'priority' => 'optional', 'question' => 'Qual o terceiro serviço?'],
        'PRIMARY_COLOR' => ['label' => 'Cor principal', 'type' => 'color', 'priority' => 'optional', 'question' => 'Qual a cor principal da marca em hexadecimal?'],
        'LOGO_URL' => ['label' => 'Logo', 'type' => 'url', 'priority' => 'optional', 'question' => 'Tem o arquivo da logo? Informe a URL ou envie na biblioteca.'],
        'HERO_IMAGE' => ['label' => 'Imagem do hero', 'type' => 'url', 'priority' => 'recommended', 'question' => 'Tem uma foto para o hero? Ou quer que eu gere uma?'],
        'ABOUT_IMAGE' => ['label' => 'Imagem da seção Sobre', 'type' => 'url', 'priority' => 'optional', 'question' => 'Tem uma foto da equipe/ambiente para a seção Sobre?'],
        'SERVICES_IMAGE' => ['label' => 'Imagem dos serviços', 'type' => 'url', 'priority' => 'optional', 'question' => 'Tem uma foto para a seção de serviços?'],
        'GALLERY_IMAGES' => ['label' => 'Galeria', 'type' => 'images', 'priority' => 'optional', 'question' => 'Quais fotos reais podem entrar na galeria?'],
    ];

    /** Valores placeholder gerados quando o dado não existia. */
    protected const PLACEHOLDERS = [
        'telefone' => ['', 'solicitar via whatsapp', 'atendimento via whatsapp'],
        'email' => ['', 'atendimento digital', 'atendimento via whatsapp', 'contato@exemplo.com'],
    ];

    /**
     * Relatório de lacunas para a página selecionada.
     */
    public function report(GeneratedPage $page): array
    {
        $page->loadMissing('lead');
        $lead = $page->lead;
        $copy = is_array($page->copy_data) ? $page->copy_data : [];

        $gaps = [];

        foreach (self::LEAD_FIELDS as $field => $meta) {
            $value = $lead?->{$field};
            if ($this->isFilled($value)) {
                continue;
            }
            $gaps[] = $this->gap('lead.'.$field, 'lead', $field, $meta, $value);
        }

        foreach (self::COPY_FIELDS as $field => $meta) {
            $value = $copy[$field] ?? null;
            if ($field === 'TELEFONE' || $field === 'EMAIL') {
                continue;
            }
            if ($this->isFilled($value)) {
                continue;
            }

            $gaps[] = $this->gap('copy.'.$field, 'copy', $field, $meta, $value);
        }

        $total = count(self::LEAD_FIELDS) + count(self::COPY_FIELDS);
        $filled = $total - count($gaps);

        return [
            'page_id' => $page->id,
            'lead_id' => $page->lead_id,
            'lead_name' => $lead?->name ?? 'Lead #'.$page->lead_id,
            'total' => $total,
            'filled' => max(0, $filled),
            'completion' => $total > 0 ? (int) round(($filled / $total) * 100) : 0,
            'missing' => $gaps,
            'critical' => array_values(array_filter($gaps, fn ($gap) => $gap['priority'] === 'critical')),
            'questions' => array_values(array_map(fn ($gap) => $gap['question'], $gaps)),
        ];
    }

    /**
     * Prompt curto para o operador responder no chat do AI Studio.
     */
    public function promptFor(GeneratedPage $page): string
    {
        $report = $this->report($page);
        if (empty($report['missing'])) {
            return 'Todos os dados principais já foram preenchidos.';
        }

        $lines = ["Complete os dados de {$report['lead_name']} que o sniffer não encontrou:"];
        foreach ($report['missing'] as $index => $gap) {
            $lines[] = ($index + 1).'. '.$gap['label'].' — '.$gap['question'];
        }

        return implode("\n", $lines);
    }

    /**
     * Aplica respostas do operador (formulário) ou da IA (lead_patch).
     *
     * @param  array<string, mixed>  $answers  Chaves aceitas: lead.phone, phone, TELEFONE, copy.HERO_TITULO, HERO_TITULO...
     * @return array{changes:array<int,array<string,mixed>>,page:GeneratedPage,lead:?Lead}
     */
    public function apply(GeneratedPage $page, array $answers): array
    {
        $page->loadMissing('lead');
        $lead = $page->lead;
        $copy = is_array($page->copy_data) ? $page->copy_data : [];

        $changes = [];
        $rejected = [];
        $leadDirty = false;
        $copyDirty = false;

        foreach ($answers as $rawKey => $rawValue) {
            [$target, $field] = $this->splitKey((string) $rawKey);

            if ($target === 'lead') {
                if (! $lead || ! array_key_exists($field, self::LEAD_FIELDS)) {
                    continue;
                }
                $value = $this->normalizeLeadValue($field, $rawValue);
                if ($value === false) {
                    $rejected[] = (string) $rawKey;

                    continue;
                }
                $before = $lead->{$field};
                if ($before === $value) {
                    continue;
                }
                $lead->{$field} = $value;
                $leadDirty = true;
                $changes[] = ['target' => 'lead', 'key' => 'lead.'.$field, 'before' => $before, 'after' => $value];

                // Mantém a copy em sincronia com os dados básicos do lead.
                $mirror = [
                    'name' => 'NOME_EMPRESA',
                    'niche' => 'NICHO_EMPRESA',
                    'phone' => 'TELEFONE',
                    'email' => 'EMAIL',
                    'address' => 'ENDERECO',
                ][$field] ?? null;

                if ($mirror && $value !== null && $value !== '') {
                    $copyBefore = $copy[$mirror] ?? null;
                    if ($copyBefore !== $value) {
                        $copy[$mirror] = $value;
                        $copyDirty = true;
                        $changes[] = ['target' => 'copy', 'key' => 'copy.'.$mirror, 'before' => $copyBefore, 'after' => $value];
                    }
                }

                if ($field === 'phone' && $value) {
                    $link = 'https://wa.me/'.preg_replace('/\D/', '', (string) $value);
                    if (($copy['WHATSAPP_LINK'] ?? null) !== $link) {
                        $changes[] = ['target' => 'copy', 'key' => 'copy.WHATSAPP_LINK', 'before' => $copy['WHATSAPP_LINK'] ?? null, 'after' => $link];
                        $copy['WHATSAPP_LINK'] = $link;
                        $copyDirty = true;
                    }
                }

                continue;
            }

            // target = copy
            if (! array_key_exists($field, self::COPY_FIELDS)) {
                continue;
            }

            $value = $this->normalizeCopyValue($field, $rawValue);
            if ($value === false) {
                $rejected[] = (string) $rawKey;

                continue;
            }

            $before = $copy[$field] ?? null;
            if ($before === $value) {
                continue;
            }

            $copy[$field] = $value;
            $copyDirty = true;
            $changes[] = ['target' => 'copy', 'key' => 'copy.'.$field, 'before' => $before, 'after' => $value];

            if ($field === 'PRIMARY_COLOR' && is_string($value) && $value !== '') {
                $contrast = app(WebSnifferService::class)->getContrastColor($value);
                $copy['PRIMARY_CONTRAST'] = $contrast;
                $changes[] = ['target' => 'copy', 'key' => 'copy.PRIMARY_CONTRAST', 'before' => $copy['PRIMARY_CONTRAST'] ?? null, 'after' => $contrast];
                $copyDirty = true;
            }
        }

        if ($leadDirty && $lead) {
            $lead->save();
        }

        if ($copyDirty) {
            $page->copy_data = $copy;
            $page->save();
        }

        return ['changes' => $changes, 'rejected' => $rejected, 'page' => $page, 'lead' => $lead];
    }

    /**
     * Normaliza o campo para comparar na interface e no prompt.
     */
    public function isFilled(mixed $value): bool
    {
        if (is_array($value)) {
            return count(array_filter($value, fn ($item) => is_scalar($item) && trim((string) $item) !== '')) > 0;
        }

        if (! is_scalar($value)) {
            return false;
        }

        $text = mb_strtolower(trim((string) $value));

        return $text !== '' && ! in_array($text, array_merge(
            self::PLACEHOLDERS['telefone'],
            self::PLACEHOLDERS['email'],
            ['#', 'n/a', 'na', '—', '-']
        ), true);
    }

    protected function gap(string $key, string $target, string $field, array $meta, mixed $value): array
    {
        return [
            'key' => $key,
            'target' => $target,
            'field' => $field,
            'label' => $meta['label'] ?? $field,
            'priority' => $meta['priority'] ?? 'optional',
            'question' => $meta['question'] ?? ('Informe '.($meta['label'] ?? $field)),
            'type' => $meta['type'] ?? 'text',
            'value' => $this->stringify($value),
            'source' => 'missing',
        ];
    }

    /**
     * @return array{0:string,1:string}
     */
    protected function splitKey(string $key): array
    {
        $key = trim($key);

        if (str_contains($key, '.')) {
            [$prefix, $field] = explode('.', $key, 2);
            $prefix = strtolower($prefix);
            $field = strtoupper($field);

            return match ($prefix) {
                'lead' => ['lead', strtolower($field)],
                'copy' => ['copy', $field],
                default => ['copy', $this->matchCopyKey($field)],
            };
        }

        $upper = strtoupper($key);
        if (array_key_exists($upper, self::COPY_FIELDS)) {
            return ['copy', $upper];
        }
        if (array_key_exists(strtolower($key), self::LEAD_FIELDS)) {
            return ['lead', strtolower($key)];
        }

        return ['copy', $this->matchCopyKey($upper)];
    }

    protected function matchCopyKey(string $field): string
    {
        $aliases = [
            'TELEFONE' => 'TELEFONE',
            'PHONE' => 'TELEFONE',
            'WHATSAPP' => 'TELEFONE',
            'EMAIL' => 'EMAIL',
            'ENDERECO' => 'ENDERECO',
            'ADDRESS' => 'ENDERECO',
            'NOME_EMPRESA' => 'HERO_TITULO',
            'NICHO_EMPRESA' => 'HERO_TITULO',
        ];

        return $aliases[$field] ?? $field;
    }

    protected function normalizeLeadValue(string $field, mixed $value): string|false|null
    {
        $value = is_scalar($value) ? trim((string) $value) : '';

        if ($value === '') {
            return null;
        }

        return match ($field) {
            'email' => filter_var($value, FILTER_VALIDATE_EMAIL) ? $value : false,
            'phone' => strlen(preg_replace('/\D/', '', $value)) >= 10 ? $value : false,
            'website' => preg_match('~^https?://~i', $value) ? $value : 'https://'.ltrim($value, '/'),
            'name', 'niche' => mb_strlen($value) <= 140 ? $value : mb_substr($value, 0, 140),
            'address' => mb_strlen($value) <= 240 ? $value : mb_substr($value, 0, 240),
            default => $value,
        };
    }

    /**
     * @return string|array<int,string>|false|null
     */
    protected function normalizeCopyValue(string $field, mixed $value): string|array|false|null
    {
        if ($field === 'GALLERY_IMAGES') {
            if (is_string($value)) {
                $value = preg_split('/[\r\n,]+/', $value) ?: [];
            }
            if (! is_array($value)) {
                return false;
            }
            $urls = [];
            foreach ($value as $url) {
                if (! is_scalar($url)) {
                    continue;
                }
                $url = trim((string) $url);
                if ($url !== '' && (filter_var($url, FILTER_VALIDATE_URL) || str_starts_with($url, '/'))) {
                    $urls[] = $url;
                }
            }

            return array_values(array_unique($urls));
        }

        $value = is_scalar($value) ? trim((string) $value) : '';

        if ($field === 'PRIMARY_COLOR') {
            if (preg_match('/^#?([a-f0-9]{3}|[a-f0-9]{6})$/i', $value, $m)) {
                $hex = strtoupper($m[1]);
                if (strlen($hex) === 3) {
                    $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
                }

                return '#'.$hex;
            }

            return false;
        }

        if ($field === 'LOGO_URL' || str_ends_with($field, '_IMAGE')) {
            if ($value === '') {
                return null;
            }

            return (filter_var($value, FILTER_VALIDATE_URL) || str_starts_with($value, '/')) ? $value : false;
        }

        return $value;
    }

    protected function stringify(mixed $value): string
    {
        if (is_array($value)) {
            return implode(', ', array_map(fn ($v) => is_scalar($v) ? (string) $v : '', $value));
        }

        return is_scalar($value) ? (string) $value : '';
    }
}
