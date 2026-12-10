<?php

namespace App\Services\Ai;

use App\Models\AiRun;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Process\Process;
use Throwable;

/**
 * Coleta a saúde do sistema e os erros recentes do Laravel para o
 * diagnóstico assistido do AI Studio.
 */
class AiDiagnosticsService
{
    public function __construct(
        protected AiSettings $settings,
        protected FileEditApplier $files,
        protected MediaGenerationService $media,
    ) {}

    /**
     * @return array<int, array{key:string,label:string,status:string,detail:string,meta:array}>
     */
    public function health(): array
    {
        $checks = [];

        try {
            DB::select('select 1');
            $checks[] = $this->check('database', 'Banco de dados', 'ok', 'Conexão ativa ('.config('database.default').').', [
                'driver' => config('database.default'),
            ]);
        } catch (Throwable $e) {
            $checks[] = $this->check('database', 'Banco de dados', 'error', $e->getMessage());
        }

        try {
            $key = 'ai_health_'.uniqid();
            Cache::put($key, 'ok', 10);
            $ok = Cache::get($key) === 'ok';
            Cache::forget($key);
            $checks[] = $this->check('cache', 'Cache', $ok ? 'ok' : 'warning', $ok ? 'Leitura e escrita funcionando ('.config('cache.default').').' : 'Não foi possível ler o valor gravado.', [
                'store' => config('cache.default'),
            ]);
        } catch (Throwable $e) {
            $checks[] = $this->check('cache', 'Cache', 'error', $e->getMessage());
        }

        $paths = [
            'storage' => storage_path(),
            'storage/logs' => storage_path('logs'),
            'storage/framework/views' => storage_path('framework/views'),
            'storage/app/ai' => storage_path('app/ai'),
            'public/images' => public_path('images'),
        ];
        $badPaths = [];
        foreach ($paths as $label => $path) {
            if (! is_dir($path) || ! is_writable($path)) {
                $badPaths[] = $label;
            }
        }
        $checks[] = $this->check(
            'storage',
            'Armazenamento',
            empty($badPaths) ? 'ok' : 'error',
            empty($badPaths) ? 'Pastas de storage e imagens graváveis.' : 'Sem permissão de escrita: '.implode(', ', $badPaths).'.',
            ['paths' => array_keys($paths), 'not_writable' => $badPaths]
        );

        $masked = $this->settings->masked();
        $checks[] = $this->check(
            'ai_key',
            'Chave do chat',
            $this->settings->isConfigured() ? 'ok' : 'error',
            $this->settings->isConfigured()
                ? 'DeepSeek configurado ('.($masked['preview'] ?? 'chave presente').').'
                : 'Nenhuma chave DeepSeek configurada. O chat não funciona sem ela.',
            ['configured' => $this->settings->isConfigured()]
        );

        $checks[] = $this->check(
            'media_key',
            'Chave de mídia',
            $this->settings->mediaConfigured() ? 'ok' : 'warning',
            $this->settings->mediaConfigured()
                ? 'OpenRouter configurado para imagens/vídeos.'
                : 'Sem OpenRouter: o chat funciona, mas a geração de mídia fica bloqueada.',
            ['configured' => $this->settings->mediaConfigured()]
        );

        $ffmpeg = (string) config('services.ai_media.ffmpeg', 'ffmpeg');
        try {
            $process = new Process([$ffmpeg, '-version'], base_path(), null, null, 10);
            $process->run();
            $checks[] = $this->check(
                'ffmpeg',
                'FFmpeg',
                $process->isSuccessful() ? 'ok' : 'warning',
                $process->isSuccessful() ? 'Disponível para vídeo local e frames.' : 'Não foi possível executar o ffmpeg.',
                ['binary' => $ffmpeg]
            );
        } catch (Throwable $e) {
            $checks[] = $this->check('ffmpeg', 'FFmpeg', 'warning', $e->getMessage(), ['binary' => $ffmpeg]);
        }

        $php = $this->files->diagnostics();
        $checks[] = $this->check(
            'php_cli',
            'PHP CLI / lint',
            $php['available'] ? 'ok' : 'warning',
            $php['available']
                ? 'PHP CLI disponível para validar sintaxe ('.$php['binary'].').'
                : 'Sem PHP CLI: o lint de sintaxe é limitado. Informe AI_PHP_BINARY ou use o container com CLI.',
            $php
        );

        $queue = (string) config('queue.default');
        $queued = 0;
        $failedJobs = 0;
        try {
            if (Schema::hasTable('jobs')) {
                $queued = (int) DB::table('jobs')->count();
            }
            if (Schema::hasTable('failed_jobs')) {
                $failedJobs = (int) DB::table('failed_jobs')->count();
            }
        } catch (Throwable $e) {
            // métricas opcionais
        }
        $activeRuns = Schema::hasTable('ai_runs')
            ? AiRun::whereIn('status', ['queued', 'running'])->count()
            : 0;
        $queueStatus = $queue === 'sync' ? 'warning' : (($queued > 10 || $failedJobs > 0) ? 'warning' : 'ok');
        $checks[] = $this->check(
            'queue',
            'Fila de execução',
            $queueStatus,
            "Driver {$queue} · {$queued} job(s) na fila · {$failedJobs} falha(s) · {$activeRuns} execução(ões) de IA ativa(s)."
                .($queue === 'sync' ? ' Em sync o chat bloqueia a requisição; use database + worker em produção.' : ''),
            ['driver' => $queue, 'jobs' => $queued, 'failed' => $failedJobs, 'active_runs' => $activeRuns]
        );

        try {
            Artisan::call('migrate:status');
            $output = Artisan::output();
            $pending = substr_count($output, 'Pending');
            $checks[] = $this->check(
                'migrations',
                'Migrations',
                $pending > 0 ? 'warning' : 'ok',
                $pending > 0 ? "{$pending} migration(s) pendente(s)." : 'Todas as migrations estão aplicadas.',
                ['pending' => $pending]
            );
        } catch (Throwable $e) {
            $checks[] = $this->check('migrations', 'Migrations', 'warning', 'Não foi possível consultar o status: '.$e->getMessage());
        }

        $errors = $this->recentErrors(40);
        $checks[] = $this->check(
            'log_errors',
            'Erros recentes',
            empty($errors) ? 'ok' : (count($errors) > 5 ? 'error' : 'warning'),
            empty($errors) ? 'Nenhum erro recente encontrado no log.' : count($errors).' erro(s) único(s) no log recente.',
            ['errors' => count($errors)]
        );

        return $checks;
    }

    /**
     * @return array<int, array{hash:string,timestamp:string,level:string,message:string,exception:?string,file:?string,line:?int,trace:string}>
     */
    public function recentErrors(int $limit = 30): array
    {
        $path = storage_path('logs/laravel.log');
        if (! is_file($path)) {
            return [];
        }

        $size = filesize($path) ?: 0;
        if ($size === 0) {
            return [];
        }

        $read = min($size, 2_500_000);
        $handle = fopen($path, 'rb');
        if (! $handle) {
            return [];
        }
        if ($read < $size) {
            fseek($handle, -$read, SEEK_END);
        }
        $content = (string) fread($handle, $read);
        fclose($handle);

        $lines = preg_split('/\r\n|\n|\r/', $content) ?: [];
        $entries = [];
        $current = null;
        $header = '/^\[(\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[+-]\d{2}:?\d{2})?)\]\s+([a-zA-Z0-9_]+)\.([A-Z]+):\s*(.*)$/';

        foreach ($lines as $line) {
            if (preg_match($header, $line, $m)) {
                if ($current) {
                    $entries[] = $current;
                }
                $current = [
                    'timestamp' => $m[1],
                    'environment' => $m[2],
                    'level' => strtoupper($m[3]),
                    'raw' => $m[4],
                    'trace' => [],
                ];
                continue;
            }

            if ($current) {
                $current['trace'][] = $line;
            }
        }
        if ($current) {
            $entries[] = $current;
        }

        $entries = array_values(array_filter($entries, fn ($entry) => in_array($entry['level'], ['ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY'], true)));
        $unique = [];

        foreach (array_slice($entries, -200) as $entry) {
            $raw = (string) $entry['raw'];
            $entryText = $raw."\n".implode("\n", $entry['trace']);
            $message = $raw;
            $exception = null;
            $file = null;
            $lineNo = null;

            $jsonStart = strpos($entryText, '{"');
            if ($jsonStart === false) {
                $jsonStart = strpos($entryText, ' {"');
            }

            if ($jsonStart !== false) {
                $jsonText = substr($entryText, $jsonStart + ($entryText[$jsonStart] === ' ' ? 1 : 0));
                $jsonText = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', ' ', $jsonText);
                $json = json_decode($jsonText, true);

                if (is_array($json) && is_string($json['exception'] ?? null)) {
                    $exception = $json['exception'];
                } elseif (preg_match('/"exception":"(.*)"\s*\}\s*$/s', $jsonText, $em)) {
                    // O log do Laravel pode conter quebras de linha cruas dentro
                    // da string "exception", o que invalida o json_decode.
                    $exception = stripcslashes($em[1]);
                }

                if (is_string($exception)) {
                    if (preg_match('/\[object\] \(([^()]+)\(code: \d+\): (.*?) at (.*?):(\d+)\)/s', $exception, $em)) {
                        $exceptionClass = $em[1];
                        $message = $em[2];
                        $file = $em[3];
                        $lineNo = (int) $em[4];
                        $exception = trim($exceptionClass.' :: '.$message);
                    }
                }

                $message = trim(substr($entryText, 0, $jsonStart));
            }

            if ($file && str_starts_with($file, base_path())) {
                $file = ltrim(str_replace('\\', '/', substr($file, strlen(base_path()))), '/');
            }

            $message = trim(preg_replace('/\s+/', ' ', $message) ?? $message);
            if ($message === '') {
                $message = 'Erro sem mensagem legível.';
            }

            $hash = substr(sha1($entry['level'].'|'.$message.'|'.$file.'|'.$lineNo), 0, 16);
            $trace = trim(implode("\n", array_slice($entry['trace'], 0, 16)));
            $unique[$hash] = [
                'hash' => $hash,
                'timestamp' => $entry['timestamp'],
                'level' => $entry['level'],
                'message' => mb_substr($message, 0, 1200),
                'exception' => $exception ? mb_substr($exception, 0, 1800) : null,
                'file' => $file,
                'line' => $lineNo,
                'trace' => mb_substr($trace, 0, 2500),
            ];
        }

        $unique = array_values($unique);
        usort($unique, fn ($a, $b) => strcmp($b['timestamp'], $a['timestamp']));

        return array_slice($unique, 0, max(1, min(100, $limit)));
    }

    public function buildPrompt(array $errors, array $health): string
    {
        $errorBlocks = [];
        foreach ($errors as $error) {
            $errorBlocks[] = "[{$error['hash']}] {$error['timestamp']} {$error['level']}\n"
                ."Mensagem: {$error['message']}\n"
                .($error['exception'] ? "Exceção: {$error['exception']}\n" : '')
                .($error['file'] ? "Arquivo: {$error['file']}:{$error['line']}\n" : '')
                .($error['trace'] ? "Trace (início):\n{$error['trace']}\n" : '');
        }

        $healthBlocks = [];
        foreach ($health as $check) {
            if (($check['status'] ?? 'ok') !== 'ok') {
                $healthBlocks[] = "- {$check['label']} ({$check['status']}): {$check['detail']}";
            }
        }

        return "DIAGNÓSTICO DE ERROS DO MAXLEADPRO\n\n"
            ."Analise os erros abaixo com rigor. Não invente causa raiz: cite a evidência, o arquivo e a linha. "
            ."Se faltar contexto, peça needs_files com caminhos exatos.\n\n"
            ."ERROS DETECTADOS:\n".implode("\n", array_slice($errorBlocks, 0, 12))."\n\n"
            ."SAÚDE DO SISTEMA (somente alertas):\n".($healthBlocks ? implode("\n", $healthBlocks) : '(nenhum alerta)')."\n\n"
            ."O que devolver no JSON:\n"
            ."- reply: resumo curto em pt-BR.\n"
            ."- diagnosis: causa raiz objetiva e evidência.\n"
            ."- plan: array de passos verificáveis (o que será alterado e por quê).\n"
            ."- file_ops: correção mínima, com path/action/search/replace/content/reason.\n\n"
            ."REGRAS DE CORREÇÃO:\n"
            ."- Prefira a menor alteração segura. Preserve o comportamento existente.\n"
            ."- Para seções novas grandes, crie um partial em resources/views/gerador-template/partials/ai-{slug}.blade.php com action=write e insira @include(...) no template.\n"
            ."- Use action=write para arquivo pequeno (<120 KB) quando a mudança for ampla; use replace/insert com âncoras AI-SECTION quando possível.\n"
            ."- Nunca altere .env, vendor, storage (exceto storage/app/templates), composer.lock, node_modules, public/geradas ou build.\n"
            ."- Se o erro for de dados/ambiente e não de código, explique no diagnosis e devolva file_ops vazio.\n";
    }

    /**
     * @param  array<int, array<string, mixed>>  $errors
     * @return array<int, string>
     */
    public function filesForErrors(array $errors, array $defaultFiles = []): array
    {
        $found = [];
        $base = str_replace('\\', '/', base_path());

        foreach ($errors as $error) {
            $file = (string) ($error['file'] ?? '');
            if ($file !== '' && $this->files->isAllowed($file)) {
                $found[] = $file;
            }

            $haystack = ($error['message'] ?? '').' '.($error['exception'] ?? '').' '.($error['trace'] ?? '');

            // Caminhos absolutos citados na mensagem/trace (ex.: "View: D:\...\x.blade.php").
            if (preg_match_all('~([A-Za-z]:[\\\\/][^()\n\r]+?\.(?:blade\.php|php))~', $haystack, $matches)) {
                foreach ($matches[1] as $path) {
                    $path = str_replace('\\', '/', $path);
                    if (str_starts_with($path, $base.'/')) {
                        $path = substr($path, strlen($base) + 1);
                    }
                    if ($this->files->isAllowed($path)) {
                        $found[] = $path;
                    }
                }
            }

            if (preg_match_all('~(/(?:var|home|srv|opt|usr)/[^()\n\r]+?\.(?:blade\.php|php))~', $haystack, $matches)) {
                foreach ($matches[1] as $path) {
                    if (str_starts_with($path, $base.'/')) {
                        $path = substr($path, strlen($base) + 1);
                    }
                    if ($this->files->isAllowed($path)) {
                        $found[] = $path;
                    }
                }
            }

            if ($haystack !== '' && preg_match_all('~((?:app|resources|routes|config|database|public|storage/app/templates)/[A-Za-z0-9_\-/\.]+?\.(?:php|css|js|json|md))~', $haystack, $matches)) {
                foreach ($matches[1] as $path) {
                    $path = str_replace('\\', '/', $path);
                    if ($this->files->isAllowed($path)) {
                        $found[] = $path;
                    }
                }
            }
        }

        $found = array_values(array_unique(array_merge($found, $defaultFiles)));

        return array_slice($found, 0, 8);
    }

    /**
     * @return array{key:string,label:string,status:string,detail:string,meta:array}
     */
    protected function check(string $key, string $label, string $status, string $detail, array $meta = []): array
    {
        return [
            'key' => $key,
            'label' => $label,
            'status' => $status,
            'detail' => $detail,
            'meta' => $meta,
        ];
    }
}
