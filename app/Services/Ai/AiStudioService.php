<?php

namespace App\Services\Ai;

use App\Models\AiConversation;
use App\Models\AiEditLog;
use App\Models\AiEditProposal;
use App\Models\AiMessage;
use App\Models\GeneratedPage;
use App\Services\SectorLibraryService;
use App\Services\TemplateGeneratorService;
use App\Services\TemplateLibraryService;
use App\Services\WebSnifferService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Orquestra o MaxLead AI Studio: monta contexto do projeto/página, conversa
 * com o provedor de IA e transforma a resposta em propostas aplicáveis.
 */
class AiStudioService
{
    public function __construct(
        protected AiClient $client,
        protected FileEditApplier $files,
        protected TemplateGeneratorService $templates,
        protected WebSnifferService $sniffer,
    ) {}

    public function systemPrompt(): string
    {
        return <<<'PROMPT'
Você é o engenheiro sênior, designer e copywriter do MaxLeadPro — um SaaS Laravel que capta leads locais e gera landing pages de alta conversão por nicho.

Sua tarefa é executar pedidos do operador com precisão, em português do Brasil, preservando o padrão visual e a arquitetura existente do sistema.

FORMATO DE RESPOSTA (obrigatório):
Responda SOMENTE com um único objeto JSON válido, sem markdown, sem comentários.

No MODO PÁGINA (conteúdo de uma landing page gerada):
{
  "reply": "explicação curta do que foi feito",
  "copy_patch": { "CHAVE_DO_COPY": "novo valor" },
  "file_ops": [ ... opcional, quando o pedido também mudar o layout ... ]
}

No MODO APLICAÇÃO (código-fonte):
{
  "reply": "explicação curta",
  "file_ops": [
    {
      "path": "resources/views/gerador-template/template-base.blade.php",
      "action": "replace | insert_before | insert_after | write",
      "search": "trecho EXATO e ÚNICO (ou âncora <!-- AI-SECTION:nome:start -->)",
      "replace": "novo trecho / conteúdo a inserir",
      "reason": "por que esta alteração é necessária"
    }
  ]
}
Se precisar ler mais arquivos antes de editar, responda:
{ "reply": "vou verificar os arquivos", "needs_files": ["caminho/relativo.php"] }

REGRAS CRÍTICAS:
- Em "replace", o campo "search" deve ser copiado literalmente do arquivo fornecido e aparecer UMA única vez. Inclua contexto suficiente.
- Para ADICIONAR uma nova seção, use action=insert_before ou insert_after com "search" igual a uma âncora existente, por exemplo <!-- AI-SECTION:diferenciais:start -->. NÃO tente adivinhar o trecho final da seção anterior.
- Para substituir um bloco grande, prefira "replace" com início e fim exatos do bloco atual, copiados do arquivo fornecido.
- Nunca invente caminhos. Só edite arquivos listados no mapa do projeto ou fornecidos no contexto.
- Nunca altere .env, vendor, storage (exceto storage/app/templates), composer.lock, node_modules, public/geradas ou arquivos de build.
- Preserve acentuação, indentação, classes CSS e o estilo de código existente.
- Para imagens por setor use SEMPRE /images/setores/{slug}-hero.jpg, -sobre.jpg, -servicos.jpg ou -cta.jpg.
- Não use placeholders genéricos do Unsplash quando houver imagem do setor disponível.
- Se o pedido for ambíguo, faça a interpretação mais útil e explique em "reply".
- Em copy_patch use apenas chaves existentes no schema (ex.: HERO_TITULO, SOBRE_PARAGRAFO, SERVICO_CARD_1_TITULO, PRIMARY_COLOR...).
- Mantenha textos públicos naturais, específicos do setor e sem promessas falsas.
- Pedidos de LAYOUT/ESTRUTURA (novas seções, ordem, espaçamento, CSS, responsividade) podem ser devolvidos como file_ops no próprio modo Página, usando o Blade do template informado. Se o operador estiver no modo Código, use file_ops.
- Quando gerar file_ops no template, preserve as variáveis Blade existentes e o contrato $copyData/$lead.
- Não tente criar ou salvar templates por conta própria: o operador aprova o resultado e usa o botão "Salvar como novo template".

CONTEXTO DO PRODUTO:
- Templates Blade em resources/views/gerador-template (template-base, template-corporate, template-conversion, phantom-x9, lf-resolve).
- Geração de copy/imagens em app/Services/TemplateGeneratorService.php.
- Setores e acervo de imagens em app/Services/SectorLibraryService.php + public/images/setores.
- Editor de variáveis em resources/views/admin/generated-pages.blade.php.
PROMPT;
    }

    /**
     * Mapa enxuto de arquivos editáveis.
     *
     * @return array<string, array<int, string>>
     */
    public function projectMap(): array
    {
        $map = [];
        $extensions = ['php', 'css', 'js', 'json', 'md'];

        foreach (FileEditApplier::ALLOWED_PREFIXES as $prefix) {
            $prefix = rtrim($prefix, '/');
            $absolute = base_path($prefix);
            if (! is_dir($absolute)) {
                continue;
            }

            $files = [];
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($absolute, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }
                $relative = str_replace('\\', '/', substr($file->getPathname(), strlen(base_path()) + 1));
                if (! $this->files->isAllowed($relative)) {
                    continue;
                }
                $extension = strtolower($file->getExtension());
                if (! in_array($extension, $extensions, true)) {
                    continue;
                }
                $files[] = $relative;
            }

            sort($files);
            $map[$prefix] = array_slice($files, 0, 300);
        }

        return $map;
    }

    public function defaultContextFiles(): array
    {
        return array_values(array_filter([
            'app/Services/TemplateGeneratorService.php',
            'app/Services/SectorLibraryService.php',
            'resources/views/gerador-template/template-base.blade.php',
            'resources/views/admin/generated-pages.blade.php',
        ], fn ($path) => File::exists(base_path($path))));
    }

    /**
     * @param  array<int, string>  $filePaths
     */
    public function chat(AiConversation $conversation, string $prompt, array $filePaths = []): array
    {
        $prompt = trim($prompt);
        if ($prompt === '') {
            throw new RuntimeException('Escreva o que você quer alterar.');
        }

        $userMessage = AiMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $prompt,
        ]);

        $messages = [['role' => 'system', 'content' => $this->systemPrompt()]];

        // Histórico curto para dar continuidade ao raciocínio.
        $history = $conversation->messages()
            ->whereIn('role', ['user', 'assistant'])
            ->orderByDesc('id')
            ->limit(8)
            ->get()
            ->reverse();

        foreach ($history as $message) {
            if ($message->id === $userMessage->id) {
                continue;
            }
            $messages[] = [
                'role' => $message->role,
                'content' => Str::limit($message->content, 4000, '…'),
            ];
        }

        $contextBlock = $this->buildContext($conversation, $filePaths);
        $messages[] = [
            'role' => 'user',
            'content' => "PEDIDO DO OPERADOR:\n{$prompt}\n\nCONTEXTO ATUAL:\n{$contextBlock}",
        ];

        $raw = $this->client->complete($messages);
        $data = $this->client->decodeJson($raw);

        if (! is_array($data)) {
            $data = ['reply' => trim($raw)];
        }

        // Segunda rodada quando o modelo pede arquivos adicionais.
        $needed = $data['needs_files'] ?? [];
        if (is_array($needed) && ! empty($needed)) {
            $extra = $this->readContextFiles(array_slice($needed, 0, 8), 120_000);
            if (! empty($extra)) {
                $messages[] = [
                    'role' => 'assistant',
                    'content' => json_encode($data, JSON_UNESCAPED_UNICODE),
                ];
                $messages[] = [
                    'role' => 'user',
                    'content' => "CONTEÚDO DOS ARQUIVOS SOLICITADOS:\n\n{$extra}\n\nAgora responda com o JSON final contendo file_ops (ou copy_patch se for o caso).",
                ];
                $raw = $this->client->complete($messages);
                $decoded = $this->client->decodeJson($raw);
                $data = is_array($decoded) ? $decoded : ['reply' => trim($raw)];
            }
        }

        $reply = trim((string) ($data['reply'] ?? ''));
        if ($reply === '') {
            $reply = 'Pedido processado.';
        }

        $copyProposal = null;
        $fileProposal = null;
        $applied = false;
        $changes = [];
        $pageUrl = null;

        $copyPatch = $data['copy_patch'] ?? null;
        $fileOps = $data['file_ops'] ?? null;

        if ($conversation->mode === 'page' && is_array($copyPatch) && ! empty($copyPatch)) {
            $result = $this->createCopyProposal($conversation, $userMessage, $copyPatch);
            $copyProposal = $result['proposal'];
            $applied = $result['applied'];
            $changes = $result['changes'];
            $pageUrl = $result['page_url'];
        }

        // file_ops podem vir no modo código ou junto de um copy_patch no modo
        // página (ex.: “mude o texto e adicione uma seção no template”).
        if (is_array($fileOps) && ! empty($fileOps)) {
            $fileProposal = $this->createFileProposal($conversation, $userMessage, $fileOps, $reply);
        }

        $proposals = array_values(array_filter([$copyProposal, $fileProposal]));
        $primaryProposal = $fileProposal ?: $copyProposal;

        $assistant = AiMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $reply,
            'meta' => [
                'proposal_id' => $primaryProposal?->id,
                'proposal_ids' => array_map(fn ($proposal) => $proposal->id, $proposals),
                'applied' => $applied,
            ],
        ]);

        if ($conversation->title === null || $conversation->title === '') {
            $conversation->title = Str::limit($prompt, 60);
        }
        $conversation->save();

        return [
            'reply' => $reply,
            'proposal' => $primaryProposal ? $this->serializeProposal($primaryProposal) : null,
            'proposals' => array_map(fn ($proposal) => $this->serializeProposal($proposal), $proposals),
            'applied' => $applied,
            'changes' => $changes,
            'page_url' => $pageUrl,
            'message' => $this->serializeMessage($assistant),
        ];
    }

    protected function buildContext(AiConversation $conversation, array $filePaths): string
    {
        $blocks = [];

        if ($conversation->mode === 'page') {
            $page = $conversation->page;
            if (! $page) {
                throw new RuntimeException('Selecione a página que deseja editar.');
            }

            $copy = $page->copy_data ?? [];
            $sector = SectorLibraryService::resolve($page->lead?->niche);
            $images = SectorLibraryService::imagesFor($page->lead?->niche);
            $schema = TemplateGeneratorService::getEditableSchema();

            $blocks[] = "MODO: PÁGINA\nPágina ID: {$page->id}\nTemplate: {$page->template_name}\nLead: ".($page->lead->name ?? '-')."\nNicho: ".($page->lead->niche ?? '-')."\nSetor detectado: {$sector['slug']} ({$sector['label']})\nImagens do setor: ".json_encode($images, JSON_UNESCAPED_UNICODE);
            $blocks[] = "TEMPLATE DA PÁGINA: resources/views/gerador-template/{$page->template_name}.blade.php (editável no MODO CÓDIGO; se precisar alterá-lo, peça o arquivo via needs_files e devolva file_ops). Use file_ops também no modo Página quando o pedido for estrutural (layout, seções, CSS). Depois o operador pode salvar a página como um novo template.";
            $blocks[] = "SCHEMA DE VARIÁVEIS EDITÁVEIS:\n".json_encode($schema, JSON_UNESCAPED_UNICODE);
            $blocks[] = "COPY_DATA ATUAL (JSON):\n".json_encode($copy, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

            // Inclui o Blade do template para a IA conseguir montar um
            // "search" exato ou usar as âncoras de seção com segurança.
            $templateRelative = $this->templateRelativePath($page->template_name);
            $templateContent = $templateRelative ? $this->files->read($templateRelative, 90_000) : null;
            if ($templateContent) {
                $markers = [];
                if (preg_match_all('/<!--\s*AI-SECTION:([a-zA-Z0-9\-_]+):start\s*-->/', $templateContent, $matches)) {
                    $markers = array_values(array_unique($matches[1]));
                }
                $blocks[] = "ÂNCORAS DE SEÇÃO DISPONÍVEIS NO TEMPLATE (use com insert_before/insert_after):\n"
                    .($markers ? implode(', ', array_map(fn ($marker) => "<!-- AI-SECTION:{$marker}:start -->", $markers)) : '(nenhuma)')
                    ."\nPara adicionar uma seção entre Serviços e Diferenciais, por exemplo, use insert_before com search = <!-- AI-SECTION:diferenciais:start -->.";
                $blocks[] = "TEMPLATE BLADE ATUAL ({$templateRelative}):\n```blade\n{$templateContent}\n```";
            }

            $templateModel = app(TemplateLibraryService::class)->find($page->template_name);
            if ($templateModel) {
                $customVariables = app(TemplateLibraryService::class)->customVariablesFor($templateModel);
                if (! empty($customVariables)) {
                    $variableLines = [];
                    foreach ($customVariables as $variable) {
                        $variableLines[] = "- {$variable['key']} ({$variable['type']}): ".($variable['default'] ?: 'sem default');
                    }
                    $blocks[] = "VARIÁVEIS PERSONALIZADAS DESTE TEMPLATE (já mapeadas; use estes nomes em copy_patch):\n".implode("\n", $variableLines);
                }
            }
        } else {
            $blocks[] = "MODO: APLICAÇÃO (código-fonte)\nRevise os arquivos fornecidos e proponha file_ops precisos.";
            $map = $this->projectMap();
            $compact = [];
            foreach ($map as $group => $paths) {
                $compact[$group] = array_slice($paths, 0, 200);
            }
            $blocks[] = "MAPA DO PROJETO (arquivos editáveis):\n".json_encode($compact, JSON_UNESCAPED_UNICODE);

            $page = $conversation->page;
            if ($page) {
                $templatePath = $this->templateRelativePath($page->template_name);
                $blocks[] = "PÁGINA EM CONTEXTO: #{$page->id} ({$page->template_name}) do lead ".($page->lead->name ?? '-').' | nicho '.($page->lead->niche ?? '-');
                $blocks[] = 'TEMPLATE DA PÁGINA (editável): '.($templatePath ?: '(não localizado)').'. Prefira editar este arquivo quando o pedido for de layout/estrutura.';

                if ($templatePath) {
                    if (! in_array($templatePath, $filePaths, true)) {
                        $filePaths[] = $templatePath;
                    }

                    $templateContent = $this->files->read($templatePath, 90_000);
                    if ($templateContent && preg_match_all('/<!--\s*AI-SECTION:([a-zA-Z0-9\-_]+):start\s*-->/', $templateContent, $matches)) {
                        $markers = array_values(array_unique($matches[1]));
                        $blocks[] = "ÂNCORAS DE SEÇÃO (use insert_before/insert_after):\n"
                            .implode(', ', array_map(fn ($marker) => "<!-- AI-SECTION:{$marker}:start -->", $markers));
                    }
                }
            }

            $contents = $this->readContextFiles($filePaths, 220_000);
            if ($contents !== '') {
                $blocks[] = "ARQUIVOS SELECIONADOS:\n\n{$contents}";
            }
        }

        return implode("\n\n---\n\n", $blocks);
    }

    /**
     * Caminho relativo do Blade que renderiza a página (nativo ou salvo).
     */
    protected function templateRelativePath(string $templateName): ?string
    {
        try {
            $relative = app(TemplateLibraryService::class)->isCustom($templateName)
                ? 'storage/app/templates/'.$templateName.'.blade.php'
                : 'resources/views/gerador-template/'.$templateName.'.blade.php';
        } catch (\Throwable $e) {
            return null;
        }

        if (! $this->files->isAllowed($relative) || ! file_exists(base_path($relative))) {
            return null;
        }

        return $relative;
    }

    /**
     * @param  array<int, string>  $paths
     */
    protected function readContextFiles(array $paths, int $maxTotalBytes = 200_000): string
    {
        $blocks = [];
        $used = 0;

        foreach (array_unique($paths) as $path) {
            if (! is_string($path)) {
                continue;
            }
            $content = $this->files->read($path, 80_000);
            if ($content === null) {
                continue;
            }
            $size = strlen($content);
            if ($used + $size > $maxTotalBytes) {
                break;
            }
            $used += $size;
            $relative = $this->files->normalizePath($path);
            $blocks[] = "### {$relative}\n```\n{$content}\n```";
        }

        return implode("\n\n", $blocks);
    }

    /**
     * Cria (e já aplica) uma proposta de conteúdo para a página.
     */
    protected function createCopyProposal(AiConversation $conversation, AiMessage $userMessage, array $patch): array
    {
        $page = $conversation->page;
        if (! $page) {
            throw new RuntimeException('Página não encontrada para aplicar as alterações.');
        }

        $current = $page->copy_data ?? [];
        $clean = [];
        $changes = [];

        // Chaves permitidas: as já existentes na página + o schema editável +
        // chaves de imagem/setor que podem não existir em páginas antigas.
        $allowedKeys = array_fill_keys(array_keys($current), true);
        foreach (TemplateGeneratorService::getEditableSchema() as $group) {
            foreach (array_keys($group) as $schemaKey) {
                $allowedKeys[$schemaKey] = true;
            }
        }
        foreach ([
            'GALLERY_IMAGES', 'SERVICES_IMAGE', 'sector_images',
            'SECTOR_SLUG', 'SECTOR_LABEL', 'SECTOR_ACCENT',
            'META_DESCRIPTION', 'META_KEYWORDS',
        ] as $extraKey) {
            $allowedKeys[$extraKey] = true;
        }

        foreach ($patch as $key => $value) {
            $cleanKey = preg_replace('/[^A-Z0-9_]/', '', strtoupper((string) $key));
            if ($cleanKey === '' || ! isset($allowedKeys[$cleanKey])) {
                continue;
            }

            if (is_array($value)) {
                $value = array_values(array_map(
                    fn ($item) => is_scalar($item) ? trim((string) $item) : '',
                    $value
                ));
                $value = array_values(array_filter($value, fn ($item) => $item !== ''));
            } elseif (is_string($value)) {
                $value = trim($value);
            } elseif (! is_scalar($value) && $value !== null) {
                continue;
            }

            if (($current[$cleanKey] ?? null) === $value) {
                continue;
            }

            $changes[] = [
                'key' => $cleanKey,
                'before' => $current[$cleanKey] ?? null,
                'after' => $value,
            ];
            $clean[$cleanKey] = $value;
        }

        if (empty($clean)) {
            return [
                'proposal' => null,
                'applied' => false,
                'changes' => [],
                'page_url' => route('admin.page-generator.preview', $page->id),
            ];
        }

        $before = [];
        foreach (array_keys($clean) as $key) {
            $before[$key] = $current[$key] ?? null;
        }

        if (! empty($clean['PRIMARY_COLOR'])) {
            $contrast = $this->sniffer->getContrastColor($clean['PRIMARY_COLOR']);
            if (($current['PRIMARY_CONTRAST'] ?? null) !== $contrast) {
                $changes[] = [
                    'key' => 'PRIMARY_CONTRAST',
                    'before' => $current['PRIMARY_CONTRAST'] ?? null,
                    'after' => $contrast,
                ];
                $before['PRIMARY_CONTRAST'] = $current['PRIMARY_CONTRAST'] ?? null;
            }
            $clean['PRIMARY_CONTRAST'] = $contrast;
        }

        $diffLines = [];
        foreach ($changes as $change) {
            $old = $this->stringifyValue($change['before']);
            $new = $this->stringifyValue($change['after']);
            $diffLines[] = "• {$change['key']}\n- {$old}\n+ {$new}";
        }

        $proposal = AiEditProposal::create([
            'conversation_id' => $conversation->id,
            'message_id' => $userMessage->id,
            'kind' => 'copy',
            'status' => 'pending',
            'summary' => count($clean).' variável(is) da página atualizada(s) pela IA.',
            'payload' => [
                'page_id' => $page->id,
                'patch' => $clean,
                'before' => $before,
                'changes' => $changes,
            ],
            'diff' => implode("\n\n", $diffLines),
        ]);

        try {
            $page->copy_data = array_merge($current, $clean);
            $page->save();

            $proposal->update([
                'status' => 'applied',
                'applied_by' => auth()->id(),
                'applied_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $proposal->update(['status' => 'failed', 'error' => $e->getMessage()]);
            throw new RuntimeException('Não foi possível salvar as alterações na página: '.$e->getMessage());
        }

        return [
            'proposal' => $proposal->fresh(),
            'applied' => true,
            'changes' => $changes,
            'page_url' => route('admin.page-generator.preview', $page->id),
        ];
    }

    protected function createFileProposal(AiConversation $conversation, AiMessage $userMessage, array $ops, string $reply): AiEditProposal
    {
        $normalized = $this->normalizeFileOps($ops);

        if (empty($normalized)) {
            throw new RuntimeException('A IA não retornou nenhuma edição de arquivo válida.');
        }

        $preview = $this->files->preview($normalized);
        $autoCorrected = false;

        // Se a primeira tentativa não casou os trechos, tenta uma correção
        // automática com o conteúdo real dos arquivos e os erros retornados.
        if ($this->previewHasErrors($preview)) {
            $corrected = $this->attemptCorrection((string) $userMessage->content, $normalized, $preview);
            if (! empty($corrected)) {
                $normalized = $corrected;
                $preview = $this->files->preview($normalized);
                $autoCorrected = true;
            }
        }

        $hasErrors = $this->previewHasErrors($preview);
        $diff = '';
        foreach ($preview as $item) {
            $diff .= "### {$item['path']} ({$item['action']})\n";
            if ($item['error']) {
                $diff .= "ERRO: {$item['error']}\n\n";

                continue;
            }
            $diff .= $item['diff']."\n\n";
        }

        $summary = Str::limit($reply ?: 'Edição de código proposta pela IA', 240);
        if ($autoCorrected) {
            $summary = '[Correção automática] '.$summary;
        } elseif ($hasErrors) {
            $summary = '[Precisa de correção] '.$summary;
        }

        return AiEditProposal::create([
            'conversation_id' => $conversation->id,
            'message_id' => $userMessage->id,
            'kind' => 'files',
            'status' => $hasErrors ? 'invalid' : 'pending',
            'summary' => $summary,
            'payload' => [
                'ops' => $normalized,
                'preview' => $preview,
                'auto_corrected' => $autoCorrected,
            ],
            'diff' => trim($diff),
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $ops
     * @return array<int, array<string, mixed>>
     */
    protected function normalizeFileOps(array $ops): array
    {
        $normalized = [];

        foreach (array_slice($ops, 0, 12) as $op) {
            if (! is_array($op) || empty($op['path'])) {
                continue;
            }

            $action = in_array($op['action'] ?? 'replace', ['replace', 'write', 'insert_before', 'insert_after'], true)
                ? $op['action']
                : 'replace';

            $normalized[] = [
                'path' => (string) $op['path'],
                'action' => $action,
                'search' => (string) ($op['search'] ?? ''),
                'replace' => (string) ($op['replace'] ?? ''),
                'content' => (string) ($op['content'] ?? ''),
                'reason' => (string) ($op['reason'] ?? ''),
            ];
        }

        return $normalized;
    }

    /**
     * @param  array<int, array{path:string,action:string,ok:bool,error:?string,diff:string}>  $preview
     */
    protected function previewHasErrors(array $preview): bool
    {
        foreach ($preview as $item) {
            if (! $item['ok']) {
                return true;
            }
        }

        return false;
    }

    /**
     * Pede à IA uma segunda versão das operações, agora com o conteúdo real
     * dos arquivos e os erros da primeira tentativa.
     *
     * @param  array<int, array<string, mixed>>  $ops
     * @param  array<int, array{path:string,action:string,ok:bool,error:?string,diff:string}>  $preview
     * @return array<int, array<string, mixed>>|null
     */
    protected function attemptCorrection(string $prompt, array $ops, array $preview): ?array
    {
        $failedPaths = [];
        $errors = [];
        foreach ($preview as $item) {
            if (! $item['ok']) {
                $failedPaths[] = $item['path'];
                $errors[] = "- {$item['path']}: {$item['error']}";
            }
        }

        $failedPaths = array_values(array_unique($failedPaths));
        $fileBlocks = [];
        $used = 0;
        foreach ($failedPaths as $path) {
            $content = $this->files->read($path, 60_000);
            if ($content === null) {
                continue;
            }
            $size = strlen($content);
            if ($used + $size > 140_000) {
                break;
            }
            $used += $size;
            $fileBlocks[] = "### {$path}\n```\n{$content}\n```";
        }

        if (empty($fileBlocks)) {
            return null;
        }

        $message = "O operador pediu:\n{$prompt}\n\n"
            ."Sua proposta anterior falhou ao aplicar. Erros:\n".implode("\n", $errors)."\n\n"
            ."OPS QUE FALHARAM:\n".json_encode(array_values(array_filter(
                $ops,
                fn ($op) => in_array($op['path'] ?? '', $failedPaths, true)
            )), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)."\n\n"
            ."CONTEÚDO ATUAL DOS ARQUIVOS:\n\n".implode("\n\n", $fileBlocks)."\n\n"
            ."Corrija e devolva SOMENTE JSON com file_ops completos.\n"
            .'Use action=replace com search copiado LITERALMENTE do conteúdo acima, ou action=insert_before/insert_after usando uma âncora <!-- AI-SECTION:nome:start --> existente.';

        try {
            $raw = $this->client->complete([
                ['role' => 'system', 'content' => $this->systemPrompt()],
                ['role' => 'user', 'content' => $message],
            ]);
            $data = $this->client->decodeJson($raw);
        } catch (\Throwable $e) {
            return null;
        }

        $corrected = $data['file_ops'] ?? null;

        return is_array($corrected) ? $this->normalizeFileOps($corrected) : null;
    }

    public function applyFileProposal(AiEditProposal $proposal): array
    {
        if ($proposal->kind !== 'files') {
            throw new RuntimeException('Esta proposta não é uma edição de arquivos.');
        }
        if ($proposal->status === 'applied') {
            return ['files' => $proposal->payload['applied_files'] ?? []];
        }
        if ($proposal->status === 'rejected') {
            throw new RuntimeException('Esta proposta foi descartada.');
        }
        if ($proposal->status === 'invalid') {
            throw new RuntimeException('Esta proposta precisa de correção antes de ser aplicada.');
        }

        $result = $this->files->apply($proposal->payload['ops'] ?? [], $proposal->id);

        foreach ($result['files'] as $file) {
            AiEditLog::create([
                'proposal_id' => $proposal->id,
                'file_path' => $file['path'],
                'backup_path' => $file['backup'] ? $result['backup_dir'] : null,
                'action' => $file['action'],
                'created_at' => now(),
            ]);
        }

        $payload = $proposal->payload;
        $payload['applied_files'] = $result['files'];
        $payload['backup_dir'] = $result['backup_dir'];

        $proposal->update([
            'status' => 'applied',
            'payload' => $payload,
            'applied_by' => auth()->id(),
            'applied_at' => now(),
            'error' => null,
        ]);

        return $result;
    }

    public function rejectProposal(AiEditProposal $proposal): void
    {
        $proposal->update(['status' => 'rejected']);
    }

    /**
     * Corrige uma proposta de arquivo inválida usando o conteúdo real do
     * arquivo e o erro da tentativa anterior.
     */
    public function correctFileProposal(AiEditProposal $proposal): AiEditProposal
    {
        if ($proposal->kind !== 'files') {
            throw new RuntimeException('Somente propostas de arquivo podem ser corrigidas.');
        }
        if ($proposal->status === 'applied') {
            throw new RuntimeException('Esta proposta já foi aplicada.');
        }

        $ops = $proposal->payload['ops'] ?? [];
        $preview = $this->files->preview($ops);

        if (! $this->previewHasErrors($preview)) {
            $proposal->update(['status' => 'pending', 'error' => null]);

            return $proposal->fresh();
        }

        $message = $proposal->message_id ? AiMessage::find($proposal->message_id) : null;
        $prompt = (string) ($message?->content ?: 'Corrija a edição de template pendente.');

        $corrected = $this->attemptCorrection($prompt, $ops, $preview);
        if (empty($corrected)) {
            throw new RuntimeException('A IA não conseguiu corrigir automaticamente. Reenvie o pedido com mais detalhes ou selecione o trecho manualmente.');
        }

        $newPreview = $this->files->preview($corrected);
        $hasErrors = $this->previewHasErrors($newPreview);

        $diff = '';
        foreach ($newPreview as $item) {
            $diff .= "### {$item['path']} ({$item['action']})\n";
            $diff .= $item['error'] ? "ERRO: {$item['error']}\n\n" : $item['diff']."\n\n";
        }

        $payload = $proposal->payload;
        $payload['ops'] = $corrected;
        $payload['preview'] = $newPreview;
        $payload['auto_corrected'] = true;

        $summary = preg_replace('/^\[(Correção automática|Precisa de correção)\]\s*/u', '', (string) $proposal->summary) ?: 'Edição de código corrigida pela IA.';

        $proposal->update([
            'status' => $hasErrors ? 'invalid' : 'pending',
            'payload' => $payload,
            'diff' => trim($diff),
            'summary' => ($hasErrors ? '[Precisa de correção] ' : '[Correção automática] ').Str::limit($summary, 200),
            'error' => null,
        ]);

        return $proposal->fresh();
    }

    /**
     * Desfaz uma proposta aplicada (copy ou files).
     */
    public function undoProposal(AiEditProposal $proposal): void
    {
        if ($proposal->status !== 'applied') {
            throw new RuntimeException('Somente propostas aplicadas podem ser desfeitas.');
        }

        if ($proposal->kind === 'copy') {
            $page = GeneratedPage::find($proposal->payload['page_id'] ?? 0);
            if (! $page) {
                throw new RuntimeException('A página original não existe mais.');
            }

            $copy = $page->copy_data ?? [];
            foreach (($proposal->payload['before'] ?? []) as $key => $value) {
                $copy[$key] = $value;
            }
            $page->copy_data = $copy;
            $page->save();
        } else {
            $payload = $proposal->payload ?? [];
            $backupDir = $payload['backup_dir'] ?? null;
            if (! $backupDir) {
                throw new RuntimeException('Backup da edição não encontrado.');
            }
            $this->files->rollback($payload['applied_files'] ?? [], $backupDir);
        }

        $proposal->update(['status' => 'reverted', 'applied_at' => null]);
    }

    public function serializeProposal(AiEditProposal $proposal): array
    {
        $payload = $proposal->payload ?? [];

        return [
            'id' => $proposal->id,
            'kind' => $proposal->kind,
            'status' => $proposal->status,
            'summary' => $proposal->summary,
            'diff' => $proposal->diff,
            'error' => $proposal->error,
            'applied_at' => $proposal->applied_at?->toIso8601String(),
            'page_id' => $payload['page_id'] ?? null,
            'changes' => $payload['changes'] ?? [],
            'preview' => $payload['preview'] ?? [],
            'applied_files' => $payload['applied_files'] ?? [],
        ];
    }

    public function serializeMessage(AiMessage $message): array
    {
        return [
            'id' => $message->id,
            'role' => $message->role,
            'content' => $message->content,
            'meta' => $message->meta ?? [],
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }

    protected function stringifyValue(mixed $value): string
    {
        if (is_array($value)) {
            return '['.implode(', ', array_map(fn ($v) => is_scalar($v) ? (string) $v : '', $value)).']';
        }
        if ($value === null) {
            return '(vazio)';
        }

        return Str::limit((string) $value, 140, '…');
    }
}
