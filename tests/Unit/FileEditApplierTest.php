<?php

namespace Tests\Unit;

use App\Services\Ai\FileEditApplier;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class FileEditApplierTest extends TestCase
{
    public function test_blocks_sensitive_paths(): void
    {
        $applier = app(FileEditApplier::class);

        $this->assertFalse($applier->isAllowed('.env'));
        $this->assertFalse($applier->isAllowed('composer.json'));
        $this->assertFalse($applier->isAllowed('vendor/autoload.php'));
        $this->assertFalse($applier->isAllowed('storage/logs/laravel.log'));
        $this->assertFalse($applier->isAllowed('../fora.txt'));
        $this->assertFalse($applier->isAllowed('public/geradas/index.html'));
    }

    public function test_allows_project_source_files(): void
    {
        $applier = app(FileEditApplier::class);

        $this->assertTrue($applier->isAllowed('app/Services/TemplateGeneratorService.php'));
        $this->assertTrue($applier->isAllowed('resources/views/gerador-template/template-base.blade.php'));
        $this->assertTrue($applier->isAllowed('routes/web.php'));
        $this->assertTrue($applier->isAllowed('public/css/custom-admin.css'));
        $this->assertTrue($applier->isAllowed('storage/app/templates/meu-template.blade.php'));
        $this->assertFalse($applier->isAllowed('storage/app/templates/meu-template.php'));
        $this->assertFalse($applier->isAllowed('storage/app/ai/settings.json'));
    }

    public function test_preview_rejects_search_that_is_not_found(): void
    {
        $applier = app(FileEditApplier::class);
        $path = 'public/css/__ai_test.css';
        $absolute = base_path($path);
        File::put($absolute, "body { color: red; }\n");

        try {
            $preview = $applier->preview([[
                'path' => $path,
                'action' => 'replace',
                'search' => 'trecho que não existe',
                'replace' => 'outra coisa',
            ]]);

            $this->assertFalse($preview[0]['ok']);
            $this->assertStringContainsString('não encontrado', (string) $preview[0]['error']);
        } finally {
            File::delete($absolute);
        }
    }

    public function test_preview_generates_diff_for_valid_replace(): void
    {
        $applier = app(FileEditApplier::class);
        $path = 'public/css/__ai_test.css';
        $absolute = base_path($path);
        File::put($absolute, "body { color: red; }\n");

        try {
            $preview = $applier->preview([[
                'path' => $path,
                'action' => 'replace',
                'search' => 'color: red;',
                'replace' => 'color: blue;',
            ]]);

            $this->assertTrue($preview[0]['ok']);
            $this->assertStringContainsString('color: blue;', $preview[0]['diff']);
        } finally {
            File::delete($absolute);
        }
    }

    public function test_insert_before_and_after_use_section_markers(): void
    {
        $applier = app(FileEditApplier::class);

        $current = <<<'BLADE'
<div>Hero</div>
<!-- AI-SECTION:diferenciais:start -->
<section id="diferenciais">...</section>
BLADE;

        $before = $applier->applyOperation($current, [
            'action' => 'insert_before',
            'search' => '<!-- AI-SECTION:diferenciais:start -->',
            'replace' => '<section id="pedido">Acompanhe seu pedido</section>',
        ]);

        $this->assertStringContainsString('<section id="pedido">Acompanhe seu pedido</section>'."\n".'<!-- AI-SECTION:diferenciais:start -->', $before);

        $after = $applier->applyOperation($current, [
            'action' => 'insert_after',
            'search' => '<!-- AI-SECTION:diferenciais:start -->',
            'replace' => '<p>Inserido depois do marcador</p>',
        ]);

        $this->assertStringContainsString('<!-- AI-SECTION:diferenciais:start -->'."\n".'<p>Inserido depois do marcador</p>', $after);
    }

    public function test_apply_writes_blade_file_without_false_lint_failure(): void
    {
        $applier = app(FileEditApplier::class);
        $path = 'storage/app/templates/__ai_lint_test.blade.php';
        $absolute = base_path($path);
        File::delete($absolute);

        try {
            $applier->apply([[
                'path' => $path,
                'action' => 'write',
                'content' => "<div>{{ \$copyData['HERO_TITULO'] ?? 'Título' }}</div>\n",
            ]], 999999);

            $this->assertFileExists($absolute);
            $this->assertStringContainsString('HERO_TITULO', File::get($absolute));
        } finally {
            File::delete($absolute);
        }
    }

    public function test_replace_tolerates_indentation_differences(): void
    {
        $applier = app(FileEditApplier::class);

        $current = "    <section id=\"servicos\">\n        <h2>Serviços</h2>\n    </section>\n";

        $new = $applier->applyOperation($current, [
            'action' => 'replace',
            'search' => "<section id=\"servicos\">\n<h2>Serviços</h2>\n</section>",
            'replace' => "<section id=\"servicos\">\n<h2>Serviços atualizados</h2>\n</section>",
        ]);

        $this->assertStringContainsString('Serviços atualizados', $new);
        $this->assertStringNotContainsString('<h2>Serviços</h2>', $new);
    }
}
