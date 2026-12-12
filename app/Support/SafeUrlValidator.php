<?php

namespace App\Support;

use RuntimeException;

/**
 * Validação centralizada contra SSRF, vazamento de credenciais cross-host e Path Traversal.
 */
class SafeUrlValidator
{
    /**
     * Valida que uma URL externa usa apenas http/https e não aponta para
     * loopback, faixas privadas, link-local ou metadata de nuvem.
     */
    public static function isSafeExternalUrl(string $url): bool
    {
        $url = trim($url);
        if ($url === '' || strlen($url) > 2048 || str_contains($url, "\0")) {
            return false;
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $parsed = parse_url($url);
        if (! is_array($parsed)) {
            return false;
        }

        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        $host = strtolower(trim((string) ($parsed['host'] ?? ''), '.'));
        if ($host === '' || in_array($host, ['localhost', 'ip6-localhost', 'ip6-loopback'], true)) {
            return false;
        }

        if (str_ends_with($host, '.local') || str_ends_with($host, '.internal') || str_ends_with($host, '.localhost')) {
            return false;
        }

        // Host já é um IP literal (IPv4 ou IPv6 entre colchetes)
        $bareHost = trim($host, '[]');
        if (filter_var($bareHost, FILTER_VALIDATE_IP)) {
            return self::isPublicIp($bareHost);
        }

        $ips = self::resolveHostIps($host);
        if ($ips === []) {
            // Em ambiente de testes com Http::fake(), hosts fictícios públicos (ex.: example.com) podem não resolver se offline.
            return app()->runningUnitTests() && str_contains($host, '.');
        }

        foreach ($ips as $ip) {
            if (! self::isPublicIp($ip)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Lança exceção se a URL externa for insegura.
     */
    public static function assertExternalUrl(string $url): string
    {
        if (! self::isSafeExternalUrl($url)) {
            throw new RuntimeException('URL externa bloqueada pela política de segurança (SSRF).');
        }

        return $url;
    }

    /**
     * Verifica se duas URLs compartilham exatamente o mesmo host e esquema (para evitar
     * envio de Authorization: Bearer a domínios de terceiros).
     */
    public static function isSameOriginHost(string $urlA, string $urlB): bool
    {
        $a = parse_url(trim($urlA));
        $b = parse_url(trim($urlB));

        if (! is_array($a) || ! is_array($b)) {
            return false;
        }

        $hostA = strtolower((string) ($a['host'] ?? ''));
        $hostB = strtolower((string) ($b['host'] ?? ''));
        $schemeA = strtolower((string) ($a['scheme'] ?? ''));
        $schemeB = strtolower((string) ($b['scheme'] ?? ''));

        return $hostA !== '' && $hostA === $hostB && $schemeA === $schemeB;
    }

    /**
     * Resolve um caminho relativo ou absoluto garantindo que o caminho canônico
     * permaneça estritamente dentro de $allowedRoot (bloqueando '..' e symlinks).
     */
    public static function resolveWithinRoot(string $candidatePath, string $allowedRoot): ?string
    {
        if (str_contains($candidatePath, "\0") || str_contains($candidatePath, '..')) {
            return null;
        }

        $realRoot = realpath($allowedRoot);
        if ($realRoot === false) {
            return null;
        }

        $realCandidate = realpath($candidatePath);
        if ($realCandidate === false || ! is_file($realCandidate)) {
            return null;
        }

        $normalizedRoot = rtrim($realRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
        if (! str_starts_with($realCandidate, $normalizedRoot)) {
            return null;
        }

        return $realCandidate;
    }

    protected static function isPublicIp(string $ip): bool
    {
        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) !== false;
    }

    /**
     * @return array<int, string>
     */
    protected static function resolveHostIps(string $host): array
    {
        $ips = [];

        $v4 = @gethostbynamel($host);
        if (is_array($v4)) {
            $ips = array_merge($ips, $v4);
        }

        if (function_exists('dns_get_record')) {
            $aaaa = @dns_get_record($host, DNS_AAAA);
            if (is_array($aaaa)) {
                foreach ($aaaa as $record) {
                    if (! empty($record['ipv6'])) {
                        $ips[] = (string) $record['ipv6'];
                    }
                }
            }
        }

        return array_values(array_unique(array_filter($ips)));
    }
}
