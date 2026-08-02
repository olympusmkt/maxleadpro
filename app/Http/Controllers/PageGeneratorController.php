<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\GeneratedPage;
use App\Services\WebSnifferService;
use App\Services\TemplateGeneratorService;
use Illuminate\Http\Request;

class PageGeneratorController extends Controller
{
    protected WebSnifferService $snifferService;
    protected TemplateGeneratorService $templateService;

    public function __construct(WebSnifferService $snifferService, TemplateGeneratorService $templateService)
    {
        $this->snifferService = $snifferService;
        $this->templateService = $templateService;
    }

    /**
     * Display the page generator index (Queue).
     */
    public function index(Request $request)
    {
        // Load ONLY leads that don't have generated pages yet
        $leads = Lead::whereDoesntHave('generatedPages')->orderBy('name', 'asc')->get();

        return view('admin.page-generator', compact('leads'));
    }
    
    /**
     * Display the generated pages dashboard.
     */
    public function generatedPages(Request $request)
    {
        // Get all leads that have generated pages
        $leadsWithPages = Lead::whereHas('generatedPages')->with('generatedPages')->orderBy('name', 'asc')->get();

        return view('admin.generated-pages', compact('leadsWithPages'));
    }

    /**
     * Run the sniffer on a specific lead and generate a new page model.
     */
    public function sniffAndGenerate(Request $request, Lead $lead)
    {
        $templateName = $request->input('template_name', 'template-base');

        if (empty($lead->website)) {
            return redirect()->back()->with('error', 'Este lead não possui um website cadastrado.');
        }

        try {
            // 1. Sniff the website
            $scrapedData = $this->snifferService->sniff($lead->website);

            // 2. Generate the markdown for the lead (updates website context)
            $scrapedMarkdown = $this->snifferService->generateMarkdown($lead, $scrapedData);
            $lead->scraped_markdown = $scrapedMarkdown;
            $lead->save();
            
            // 3. Generate Copy Data specifically for the selected template
            $copyData = $this->templateService->generateCopyData($lead, $scrapedData, $templateName);
            
            // Override images with scraped data instead of downloading
            $copyData['scraped_images'] = $scrapedData['images'] ?? [];
            $copyData['scraped_colors'] = $scrapedData['colors'] ?? [];

            // 4. Create or Update GeneratedPage record to avoid duplicates
            $generatedPage = $lead->generatedPages()->updateOrCreate(
                ['template_name' => $templateName],
                [
                    'operator_id' => auth()->id(),
                    'copy_data' => $copyData,
                    'status' => 'published'
                ]
            );

            return redirect()->back()->with('success', "Novo modelo '$templateName' gerado com sucesso para {$lead->name}!")
                                     ->with('generated_url', route('admin.page-generator.preview', $generatedPage->id));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao gerar página: ' . $e->getMessage());
        }
    }
    
    /**
     * Preview dynamically generated page
     */
    public function preview(GeneratedPage $page)
    {
        $copyData = $page->copy_data;
        $lead = $page->lead;
        
        // Dynamically select the blade view based on the template_name
        $viewPath = 'gerador-template.' . $page->template_name;
        
        if (!view()->exists($viewPath)) {
            $viewPath = 'gerador-template.template-base'; // Fallback
        }

        return view($viewPath, [
            'copyData' => $copyData,
            'lead' => $lead,
            'copy' => $copyData, // Backwards compatibility for the template
        ]);
    }

    /**
     * Renders a blank mockup of a given template for iframe preview
     */
    public function mockup(string $templateName)
    {
        $viewPath = 'gerador-template.' . $templateName;
        
        if (!view()->exists($viewPath)) {
            $viewPath = 'gerador-template.template-base'; // Fallback
        }

        // Generic mockup data so the template can render without errors
        $copyData = [
            'NOME_EMPRESA' => 'Demonstração LTDA',
            'NICHO_EMPRESA' => 'Nicho Genérico',
            'META_DESCRIPTION' => 'Página de demonstração.',
            'META_KEYWORDS' => 'demo, preview',
            'MENU_1' => 'Serviços',
            'MENU_2' => 'Diferenciais',
            'HERO_TAG' => 'Preview do Modelo',
            'HERO_TITULO' => 'Título de Exemplo do Hero',
            'HERO_PARAGRAFO' => 'Este é um texto de exemplo para demonstrar como o parágrafo ficará disposto no layout final do template escolhido.',
            'HERO_BTN_1' => 'BOTÃO 1',
            'HERO_BTN_2' => 'BOTÃO 2',
            'HERO_BADGE_TITULO' => 'Destaque',
            'HERO_BADGE_SUBTITULO' => 'Informação Extra',
            'MARQUEE_1' => 'ATRIBUTO 1',
            'MARQUEE_2' => 'ATRIBUTO 2',
            'MARQUEE_3' => 'ATRIBUTO 3',
            'MARQUEE_4' => 'ATRIBUTO 4',
            'MARQUEE_5' => 'ATRIBUTO 5',
            'BENEFICIO_1' => 'Benefício 1',
            'BENEFICIO_2' => 'Benefício 2',
            'BENEFICIO_3' => 'Benefício 3',
            'BENEFICIO_4' => 'Benefício 4',
            'BENEFICIO_EXTRA' => 'Descrição extra do benefício.',
            'SERVICOS_SUBTITULO' => 'Subtítulo da seção de serviços',
            'SERVICO_CARD_1_TITULO' => 'Serviço Exemplo 1',
            'SERVICO_CARD_1_TEXTO' => 'Descrição breve do serviço.',
            'SERVICO_CARD_2_TITULO' => 'Serviço Exemplo 2',
            'SERVICO_CARD_2_TEXTO' => 'Descrição breve do serviço.',
            'SERVICO_CARD_3_TITULO' => 'Serviço Exemplo 3',
            'SERVICO_CARD_3_TEXTO' => 'Descrição breve do serviço.',
            'CTA_FINAL_TITULO' => 'Título da CTA Final',
            'CTA_FINAL_SUBTITULO' => 'Subtítulo da CTA Final.',
            'CTA_FINAL_BTN' => 'AÇÃO FINAL',
            'scraped_images' => [], // Sem imagens reais
            'scraped_colors' => ['#567D6B', '#B9A89E'] // Cores originais do template
        ];

        return view($viewPath, [
            'copyData' => $copyData,
            'copy' => $copyData,
            'lead' => null, // No real lead for mockup
        ]);
    }

    /**
     * Mark a lead for manual page generation.
     */
    public function markForManual(Lead $lead)
    {
        try {
            $lead->manual_page_required = true;
            $lead->save();

            return redirect()->back()->with('success', "Lead '{$lead->name}' cadastrado com sucesso para Geração Manual. Por favor, acesse o chat com a IA para continuar.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao marcar lead para geração manual: ' . $e->getMessage());
        }
    }

    /**
     * Run sniffer on MULTIPLE leads.
     */
    public function batchSniff(Request $request)
    {
        $idsStr = $request->input('lead_id');
        $templateName = $request->input('template_name', 'template-base');

        if (empty($idsStr)) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Nenhum lead selecionado.']);
            }
            return redirect()->back()->with('error', 'Nenhum lead selecionado.');
        }

        $ids = explode(',', $idsStr);
        $successCount = 0;
        $lastGeneratedId = null;
        $errors = [];
        
        foreach($ids as $id) {
            $lead = Lead::find($id);
            if (!$lead) {
                $errors[] = "Lead #$id não encontrado.";
                continue;
            }
            if (empty($lead->website)) {
                $errors[] = "O lead '{$lead->name}' não possui um site cadastrado.";
                continue;
            }
            
            try {
                $scrapedData = $this->snifferService->sniff($lead->website);
                $scrapedMarkdown = $this->snifferService->generateMarkdown($lead, $scrapedData);
                $lead->scraped_markdown = $scrapedMarkdown;
                $lead->save();
                
                $copyData = $this->templateService->generateCopyData($lead, $scrapedData, $templateName);
                $copyData['scraped_images'] = $scrapedData['images'] ?? [];
                $copyData['scraped_colors'] = $scrapedData['colors'] ?? [];

                $generatedPage = $lead->generatedPages()->updateOrCreate(
                    ['template_name' => $templateName],
                    [
                        'operator_id' => auth()->id(),
                        'copy_data' => $copyData,
                        'status' => 'published'
                    ]
                );
                $successCount++;
                $lastGeneratedId = $generatedPage->id;
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Erro ao gerar template no Batch: ' . $e->getMessage(), ['lead_id' => $id, 'exception' => $e]);
                $errors[] = "Falha no site '{$lead->website}': " . $e->getMessage();
            }
        }

        if ($successCount === 0) {
            $errorMsg = 'Nenhuma página pôde ser gerada. Detalhes: ' . implode(' | ', $errors);
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $errorMsg,
                ]);
            }
            return redirect()->back()->with('error', $errorMsg);
        }

        $redirectUrl = (count($ids) === 1 && $lastGeneratedId) 
            ? route('admin.page-generator.preview', $lastGeneratedId) 
            : route('admin.page-generator.generated');

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => "$successCount páginas geradas com sucesso usando o modelo '$templateName'!",
                'successCount' => $successCount,
                'redirect_url' => $redirectUrl
            ]);
        }

        return redirect()->back()->with('success', "$successCount páginas geradas com sucesso usando o modelo '$templateName'!");
    }

    /**
     * Mark MULTIPLE leads for manual generation.
     */
    public function batchManual(Request $request)
    {
        $idsStr = $request->input('lead_id');
        if (empty($idsStr)) {
            return redirect()->back()->with('error', 'Nenhum lead selecionado.');
        }

        $ids = explode(',', $idsStr);
        Lead::whereIn('id', $ids)->update(['manual_page_required' => true]);

        return redirect()->back()->with('success', count($ids) . " leads cadastrados com sucesso para Geração Manual.");
    }
}
