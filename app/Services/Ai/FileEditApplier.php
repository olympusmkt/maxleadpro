<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\Process;

/**
 * Aplica edições de arquivo propostas pela IA com validação rígida de
 * caminhos, backup automático, lint de PHP e rollback.
 */
class FileEditApplier
{
    protected bool $phpCliResolved = false;

    protected ?string $phpCliBinary = null;

    /** Somente estas pastas podem ser editadas pela IA. */
    public const ALLOWED_PREFIXES = [
        'app/',
        'resources/views/',
        'resources/css/',
        'resources/js/',
        'resources/skills/',
        'routes/',
        'config/',
        'database/migrations/',
        'public/css/',
        'public/js/',
        'storage/app/templates/',
    ];

    /** Nunca acessíveis, mesmo que estejam sob um prefixo permitido. */
    public const DENIED_PATTERNS = [
        '..',
        "\0",
        '.env',
        '.git/',
        'vendor/',
        'node_modules/',
        'storage/',
        'bootstrap/cache/',
        'public/build/',
        'public/geradas/',
        'composer.json',
        'composer.lock',
        'package.json',
        'package-lock.json',
    ];

    public const MAX_FILE_BYTES = 500_000;

    /**
     * Normaliza e valida o caminho relativo ao projeto.
     */
    public function normalizePath(string $path): string
    {
        $path = trim(str_replace('\\', '/', $path));
        $path = preg_replace('#^\./#', '', $path) ?? $path;
        $path = ltrim($path, '/');

        if ($path === '' || str_starts_with($path, '/') || preg_match('#^[A-Za-z]:#', $path)) {
            throw new RuntimeException("Caminho inválido: {$path}");
        }

        $segments = [];
        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                throw new RuntimeException("Caminho com '..' não é permitido: {$path}");
            }
            $segments[] = $segment;
        }

        $normalized = implode('/', $segments);
        if ($normalized === '') {
            throw new RuntimeException('Caminho vazio.');
        }

        return $normalized;
    }

    /**
     * Indica se a edição de arquivos de código está liberada no ambiente atual.
     */
    public function isCodeEditingEnabled(): bool
    {
        return (bool) config('services.ai_studio.allow_code_edit', false);
    }

    public function isAllowed(string $path): bool
    {
        if (str_contains($path, "\0")) {
            return false;
        }

        try {
            $path = $this->normalizePath($path);
        } catch (\Throwable $e) {
            return false;
        }

        $lower = strtolower($path);

        // Sempre bloqueia padrões negados ANTES de qualquer exceção (exceto o prefixo 'storage/' quando for storage/app/templates/*.blade.php)
        foreach (self::DENIED_PATTERNS as $denied) {
            if ($denied === 'storage/' && str_starts_with($lower, 'storage/app/templates/') && str_ends_with($lower, '.blade.php')) {
                continue;
            }
            if ($denied === '..' || $denied === "\0") {
                if (str_contains($path, $denied)) {
                    return false;
                }

                continue;
            }
            if (str_contains($lower, strtolower($denied))) {
                return false;
            }
        }

        // Templates salvos pelo operador ficam em storage/app/templates e
        // podem ser editados (apenas arquivos .blade.php).
        if (str_starts_with($lower, 'storage/app/templates/')) {
            return str_ends_with($lower, '.blade.php');
        }

        if (! $this->isCodeEditingEnabled()) {
            return false;
        }

        foreach (self::ALLOWED_PREFIXES as $prefix) {
            if (str_starts_with($lower, $prefix)) {
                return true;
            }
        }

        return false;
    }

    public function absolutePath(string $relative): string
    {
        $normalized = $this->normalizePath($relative);
        $candidate = base_path($normalized);

        $realBase = realpath(base_path());
        if ($realBase === false) {
            throw new RuntimeException('Base path inválido.');
        }

        // Verifica o ancestral existente mais próximo para bloquear travessia por symlink.
        $probe = $candidate;
        while (! file_exists($probe)) {
            $parent = dirname($probe);
            if ($parent === $probe) {
                break;
            }
            $probe = $parent;
        }

        $realProbe = realpath($probe);
        $basePrefix = rtrim($realBase, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
        if ($realProbe === false || ($realProbe !== $realBase && ! str_starts_with($realProbe, $basePrefix))) {
            throw new RuntimeException("Caminho fora do diretório permitido (symlink bloqueado): {$relative}");
        }

        return $candidate;
    }

    public function read(string $relative, int $maxBytes = 90_000): ?string
    {
        $relative = $this->normalizePath($relative);
        if (! $this->isAllowed($relative)) {
            return null;
        }

        $absolute = $this->absolutePath($relative);
        if (! File::exists($absolute) || ! File::isFile($absolute)) {
            return null;
        }

        if (File::size($absolute) > self::MAX_FILE_BYTES) {
            return null;
        }

        $content = File::get($absolute);
        if (strlen($content) > $maxBytes) {
            return substr($content, 0, $maxBytes)."\n\n[... arquivo truncado ...]";
        }

        return $content;
    }

    /**
     * Simula as operações e devolve um preview com diff.
     *
     * @param  array<int, array<string, mixed>>  $ops
     * @return array<int, array{path:string,action:string,ok:bool,error:?string,diff:string}>
     */
    public function preview(array $ops): array
    {
        $results = [];

        foreach ($ops as $op) {
            $path = is_string($op['path'] ?? null) ? $op['path'] : '';
            $action = $this->normalizeAction($op['action'] ?? 'replace');
            $entry = ['path' => $path, 'action' => $action, 'ok' => false, 'error' => null, 'diff' => ''];

            try {
                $relative = $this->normalizePath($path);
                if (! $this->isAllowed($relative)) {
                    throw new RuntimeException('Arquivo fora das pastas permitidas para edição automática.');
                }

                $absolute = $this->absolutePath($relative);
                $current = File::exists($absolute) ? File::get($absolute) : '';
                $new = $this->applyOperation($current, $op);

                if (strlen($new) > self::MAX_FILE_BYTES) {
                    throw new RuntimeException('Arquivo resultante excede o limite de 500 KB.');
                }

                $entry['ok'] = true;
                $entry['diff'] = $this->lineDiff($current, $new);
            } catch (\Throwable $e) {
                $entry['error'] = $e->getMessage();
            }

            $results[] = $entry;
        }

        return $results;
    }

    /**
     * Executa uma operação sobre o conteúdo e devolve o novo conteúdo.
     *
     * Ações suportadas:
     *  - replace:       troca o bloco "search" por "replace"
     *  - write:         substitui o arquivo inteiro por "content"
     *  - insert_before: insere o conteúdo antes da âncora "search"
     *  - insert_after:  insere o conteúdo depois da âncora "search"
     */
    public function applyOperation(string $current, array $op): string
    {
        $action = $this->normalizeAction($op['action'] ?? 'replace');

        if ($action === 'write') {
            $new = (string) ($op['content'] ?? '');
            if ($new === '') {
                throw new RuntimeException('Conteúdo vazio para escrita do arquivo.');
            }

            return $new;
        }

        $search = (string) ($op['search'] ?? '');
        if (trim($search) === '') {
            throw new RuntimeException('Bloco "search" (âncora) vazio.');
        }

        [$start, $length] = $this->locateBlock($current, $search);

        if ($action === 'replace') {
            return substr_replace($current, (string) ($op['replace'] ?? ''), $start, $length);
        }

        $insert = (string) ($op['replace'] ?? $op['content'] ?? '');
        if ($insert === '') {
            throw new RuntimeException('Conteúdo vazio para inserção.');
        }

        // Garante quebra de linha no bloco inserido para não colar na âncora.
        if (! str_ends_with($insert, "\n")) {
            $insert .= "\n";
        }

        if ($action === 'insert_before') {
            return substr_replace($current, $insert, $start, 0);
        }

        // insert_after
        if (! str_starts_with($insert, "\n")) {
            $insert = "\n".$insert;
        }

        return substr_replace($current, $insert, $start + $length, 0);
    }

    /**
     * Localiza um bloco de forma exata e, se necessário, tolerante a
     * indentação/espaços em branco e diferenças de CRLF/LF.
     *
     * @return array{0:int,1:int} [offset, length]
     */
    public function locateBlock(string $content, string $search): array
    {
        $occurrences = substr_count($content, $search);
        if ($occurrences === 1) {
            return [strpos($content, $search), strlen($search)];
        }
        if ($occurrences > 1) {
            throw new RuntimeException('Trecho "search" aparece mais de uma vez; inclua mais contexto para torná-lo único.');
        }

        $searchLines = array_values(array_filter(
            array_map(fn ($line) => trim($line), preg_split('/\R/', $search) ?: []),
            fn ($line) => $line !== ''
        ));

        if (empty($searchLines)) {
            throw new RuntimeException('Trecho "search" não encontrado no arquivo (pode ter sido alterado).');
        }

        $pattern = '/^[ \t]*'.implode('[ \t]*\R[ \t]*', array_map(
            fn ($line) => preg_quote($line, '/'),
            $searchLines
        )).'[ \t]*/m';

        if (preg_match_all($pattern, $content, $matches, PREG_OFFSET_CAPTURE)) {
            $found = $matches[0];
            if (count($found) === 1) {
                return [$found[0][1], strlen($found[0][0])];
            }

            throw new RuntimeException('Trecho "search" aparece mais de uma vez (mesmo ignorando espaços); inclua mais contexto para torná-lo único.');
        }

        throw new RuntimeException('Trecho "search" não encontrado no arquivo. Use um trecho exato do arquivo ou uma âncora <!-- AI-SECTION:...:start --> com insert_before/insert_after.');
    }

    protected function normalizeAction(mixed $action): string
    {
        return in_array($action, ['replace', 'write', 'insert_before', 'insert_after'], true)
            ? $action
            : 'replace';
    }

    /**
     * Aplica todas as operações. Ou tudo passa, ou nada é alterado.
     *
     * @param  array<int, array<string, mixed>>  $ops
     * @return array{files: array<int, array{path:string,action:string,backup:?string}>, backup_dir: string}
     */
    public function apply(array $ops, int $proposalId): array
    {
        if (empty($ops)) {
            throw new RuntimeException('Nenhuma operação de arquivo para aplicar.');
        }
        if (count($ops) > 12) {
            throw new RuntimeException('Muitas operações em uma única proposta (máximo 12).');
        }

        $preview = $this->preview($ops);
        foreach ($preview as $item) {
            if (! $item['ok']) {
                throw new RuntimeException("Operação inválida em {$item['path']}: {$item['error']}");
            }
        }

        $backupDir = storage_path('app/ai/backups/'.date('Ymd-His')."-p{$proposalId}");
        File::ensureDirectoryExists($backupDir);

        $changed = [];
        $applied = [];

        try {
            foreach ($ops as $op) {
                $relative = $this->normalizePath($op['path']);
                $absolute = $this->absolutePath($relative);
                $action = $this->normalizeAction($op['action'] ?? 'replace');
                $current = File::exists($absolute) ? File::get($absolute) : null;

                $backupRelative = null;
                if ($current !== null) {
                    $backupRelative = $relative;
                    File::ensureDirectoryExists(dirname($backupDir.'/'.$backupRelative));
                    File::put($backupDir.'/'.$backupRelative, $current);
                }

                $new = $this->applyOperation((string) $current, $op);

                File::ensureDirectoryExists(dirname($absolute));
                File::put($absolute, $new);

                $changed[] = $absolute;
                $applied[] = ['path' => $relative, 'action' => $action, 'backup' => $backupRelative];
            }

            $this->lintPhpFiles($changed);
        } catch (\Throwable $e) {
            // Restaura tudo que já foi aplicado e apaga arquivos novos.
            foreach (array_reverse($applied) as $item) {
                $absolute = $this->absolutePath($item['path']);
                if ($item['backup'] !== null && File::exists($backupDir.'/'.$item['backup'])) {
                    File::put($absolute, File::get($backupDir.'/'.$item['backup']));
                } elseif ($item['backup'] === null && File::exists($absolute)) {
                    File::delete($absolute);
                }
            }

            throw new RuntimeException('Edição revertida automaticamente: '.$e->getMessage());
        }

        try {
            Artisan::call('view:clear');
        } catch (\Throwable $e) {
            // Cache de views indisponível não deve invalidar a edição.
        }

        return ['files' => $applied, 'backup_dir' => $backupDir];
    }

    /**
     * Restaura os backups de uma aplicação anterior.
     *
     * @param  array<int, array{path:string,backup:?string}>  $files
     */
    public function rollback(array $files, string $backupDir): void
    {
        foreach (array_reverse($files) as $item) {
            $relative = $this->normalizePath($item['path']);
            if (! $this->isAllowed($relative)) {
                continue;
            }

            $absolute = $this->absolutePath($relative);
            $backup = $item['backup'] ? $backupDir.'/'.$item['backup'] : null;

            if ($backup && File::exists($backup)) {
                File::ensureDirectoryExists(dirname($absolute));
                File::put($absolute, File::get($backup));
            } elseif (! $backup && File::exists($absolute)) {
                File::delete($absolute);
            }
        }

        try {
            Artisan::call('view:clear');
        } catch (\Throwable $e) {
        }
    }

    /**
     * Valida PHP/Blade dos arquivos alterados.
     *
     * Em container com php-fpm, PHP_BINARY aponta para o binário FPM, que não
     * aceita -l. Nesse caso procuramos o PHP CLI (mesma versão) e, se não
     * houver, validamos apenas a sintaxe Blade e seguimos sem reverter.
     *
     * @param  array<int, string>  $absoluteFiles
     */
    protected function lintPhpFiles(array $absoluteFiles): void
    {
        $binary = $this->phpCliBinary();

        foreach ($absoluteFiles as $file) {
            if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'php') {
                continue;
            }

            if (str_ends_with(strtolower($file), '.blade.php')) {
                $this->lintBladeFile($file);
            }

            if ($binary === null) {
                continue;
            }

            $process = new Process([$binary, '-l', $file], base_path(), null, null, 30);
            $process->run();

            if (! $process->isSuccessful()) {
                $message = trim($process->getErrorOutput() ?: $process->getOutput());

                // Alguns builds só têm o binário FPM; ele imprime o usage.
                if (preg_match('/Usage:\s+php-(fpm|cgi)/i', $message)) {
                    continue;
                }

                throw new RuntimeException('Erro de sintaxe em '.basename($file).': '.$message);
            }
        }
    }

    protected function lintBladeFile(string $file): void
    {
        try {
            app('blade.compiler')->compileString(File::get($file));
        } catch (\Throwable $e) {
            throw new RuntimeException('Erro de sintaxe Blade em '.basename($file).': '.$e->getMessage());
        }
    }

    /**
     * Diagnóstico do lint de PHP/Blade para o painel de saúde do AI Studio.
     *
     * @return array{available:bool,binary:?string,php_binary:string,sapi:string}
     */
    public function diagnostics(): array
    {
        $binary = $this->phpCliBinary();

        return [
            'available' => $binary !== null,
            'binary' => $binary,
            'php_binary' => PHP_BINARY,
            'sapi' => PHP_SAPI,
        ];
    }

    /**
     * Localiza um PHP CLI utilizável (cache por request).
     */
    protected function phpCliBinary(): ?string
    {
        if ($this->phpCliResolved) {
            return $this->phpCliBinary;
        }

        $this->phpCliResolved = true;

        $candidates = array_filter([
            config('services.ai.php_binary'),
            $this->isFpmBinary(PHP_BINARY) ? null : PHP_BINARY,
            PHP_BINDIR.'/php',
            PHP_BINDIR.'/php'.PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION,
            '/usr/local/bin/php',
            '/usr/bin/php',
            'php',
        ]);

        foreach (array_unique($candidates) as $candidate) {
            if ($this->canLintWith($candidate)) {
                return $this->phpCliBinary = $candidate;
            }
        }

        \Illuminate\Support\Facades\Log::warning(
            'AI Studio: nenhum binário PHP CLI encontrado ('.PHP_BINARY.'). O lint de PHP foi ignorado nesta edição.'
        );

        return null;
    }

    protected function isFpmBinary(string $binary): bool
    {
        $name = strtolower(basename($binary));

        return str_contains($name, 'php-fpm') || str_contains($name, 'php-cgi');
    }

    protected function canLintWith(string $binary): bool
    {
        try {
            $process = new Process([$binary, '-r', 'echo PHP_SAPI;'], base_path(), null, null, 10);
            $process->run();

            if (! $process->isSuccessful()) {
                return false;
            }

            return in_array(strtolower(trim($process->getOutput())), ['cli', 'phpdbg'], true);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Diff de linhas simples (LCS) para revisão humana.
     */
    public function lineDiff(string $old, string $new, int $maxLines = 400): string
    {
        $oldLines = preg_split("/\r\n|\n|\r/", $old) ?: [];
        $newLines = preg_split("/\r\n|\n|\r/", $new) ?: [];

        if (count($oldLines) > $maxLines || count($newLines) > $maxLines) {
            return $this->simpleHunkDiff($oldLines, $newLines);
        }

        $n = count($oldLines);
        $m = count($newLines);
        $lcs = array_fill(0, $n + 1, array_fill(0, $m + 1, 0));

        for ($i = $n - 1; $i >= 0; $i--) {
            for ($j = $m - 1; $j >= 0; $j--) {
                $lcs[$i][$j] = $oldLines[$i] === $newLines[$j]
                    ? $lcs[$i + 1][$j + 1] + 1
                    : max($lcs[$i + 1][$j], $lcs[$i][$j + 1]);
            }
        }

        $out = [];
        $i = 0;
        $j = 0;
        $context = 2;
        $lastShown = -10;

        while ($i < $n || $j < $m) {
            if ($i < $n && $j < $m && $oldLines[$i] === $newLines[$j]) {
                if ($i - $lastShown <= $context) {
                    $out[] = '  '.$oldLines[$i];
                    $lastShown = $i;
                }
                $i++;
                $j++;

                continue;
            }

            if ($j < $m && ($i >= $n || $lcs[$i][$j + 1] >= $lcs[$i + 1][$j])) {
                $out[] = '+ '.$newLines[$j];
                $lastShown = $i;
                $j++;
            } else {
                $out[] = '- '.($oldLines[$i] ?? '');
                $lastShown = $i;
                $i++;
            }
        }

        return implode("\n", $out) ?: '(sem diferenças)';
    }

    /**
     * Diff simplificado para arquivos grandes: mostra apenas o trecho que
     * mudou entre o prefixo e o sufixo comuns.
     *
     * @param  array<int, string>  $oldLines
     * @param  array<int, string>  $newLines
     */
    protected function simpleHunkDiff(array $oldLines, array $newLines): string
    {
        $n = count($oldLines);
        $m = count($newLines);

        $prefix = 0;
        while ($prefix < $n && $prefix < $m && $oldLines[$prefix] === $newLines[$prefix]) {
            $prefix++;
        }

        $suffix = 0;
        while (
            $suffix < $n - $prefix
            && $suffix < $m - $prefix
            && $oldLines[$n - 1 - $suffix] === $newLines[$m - 1 - $suffix]
        ) {
            $suffix++;
        }

        $oldMiddle = array_slice($oldLines, $prefix, $n - $prefix - $suffix);
        $newMiddle = array_slice($newLines, $prefix, $m - $prefix - $suffix);

        $out = ['@@ linhas '.($prefix + 1).'–'.($prefix + count($oldMiddle)).' @@'];

        foreach (array_slice($oldMiddle, 0, 60) as $line) {
            $out[] = '- '.$line;
        }
        if (count($oldMiddle) > 60) {
            $out[] = '- ... ('.(count($oldMiddle) - 60).' linhas removidas)';
        }

        foreach (array_slice($newMiddle, 0, 80) as $line) {
            $out[] = '+ '.$line;
        }
        if (count($newMiddle) > 80) {
            $out[] = '+ ... ('.(count($newMiddle) - 80).' linhas adicionadas)';
        }

        return implode("\n", $out);
    }
}
