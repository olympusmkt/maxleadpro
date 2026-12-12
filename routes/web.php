<?php

use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AiStudioController;
use App\Http\Controllers\Api\LeadWebhookController;
use App\Http\Controllers\FinancialController;
use App\Http\Controllers\ImageLibraryController;
use App\Http\Controllers\MessageTemplateController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PageGeneratorController;
use App\Http\Controllers\ProspectingController;
use App\Http\Controllers\TrainingController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/phantom-x9', function () {
    $copyData = \App\Services\TemplateGeneratorService::getPhantomX9CopyData();
    return view('gerador-template.phantom-x9', [
        'copyData' => $copyData,
        'copy' => $copyData,
        'lead' => null,
    ]);
})->name('phantom-x9');

Route::get('/lf-resolve', function () {
    $copyData = \App\Services\TemplateGeneratorService::getLfResolveCopyData();
    return view('gerador-template.lf-resolve', [
        'copyData' => $copyData,
        'copy' => $copyData,
        'lead' => null,
    ]);
})->name('lf-resolve');

// Auth Routes (provided by Breeze)
require __DIR__ . '/auth.php';

// Fallbacks amigáveis para evitar 404 em /admin ou /dashboard
Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('/admin', '/admin/dashboard');
    Route::redirect('/dashboard', '/admin/dashboard')->name('dashboard');
});

// Authenticated Admin Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Keep-alive leve de sessão + renovação de CSRF para abas abertas
    Route::get('/session/ping', function () {
        return response()->json([
            'ok' => true,
            'csrf' => csrf_token(),
        ]);
    })->name('session.ping');

    // Executive Dashboard & Capture
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/capture', [AdminController::class, 'capture'])->name('capture');

    // Leads / Extraction / Ranking / Deduplication
    Route::get('/leads', [AdminController::class, 'leads'])->name('leads');
    Route::post('/leads/manual', [AdminController::class, 'storeManual'])->name('leads.store-manual');
    Route::post('/leads/recalculate', [AdminController::class, 'recalculateIntelligence'])->name('leads.recalculate');
    Route::post('/leads/merge-duplicates', [AdminController::class, 'mergeDuplicates'])->name('leads.merge-duplicates');
    Route::post('/leads/extract', [AdminController::class, 'extract'])->middleware('throttle:20,1')->name('extract');
    Route::post('/leads/ajax-search', [AdminController::class, 'ajaxSearch'])->middleware('throttle:30,1')->name('leads.ajax-search');
    Route::post('/leads/ajax-process', [AdminController::class, 'ajaxProcessPlace'])->middleware('throttle:60,1')->name('leads.ajax-process');
    Route::delete('/leads/{lead}', [AdminController::class, 'destroy'])->name('leads.destroy');
    Route::post('/leads/bulk-destroy', [AdminController::class, 'bulkDestroy'])->name('leads.bulk-destroy');
    Route::post('/leads/destroy-query', [AdminController::class, 'destroyQuery'])->name('leads.destroy-query');
    Route::get('/leads/export', [AdminController::class, 'export'])->name('leads.export');
    Route::post('/leads/start-session', [AdminController::class, 'startSession'])->name('leads.start-session');
    Route::get('/leads/{lead}/details', [AdminController::class, 'leadDetails'])->name('leads.details');

    // Prospecting & Follow-up
    Route::get('/prospecting', [ProspectingController::class, 'index'])->name('prospecting');
    Route::get('/prospecting/history', [ProspectingController::class, 'history'])->name('prospecting.history');
    Route::post('/prospecting/update-status', [ProspectingController::class, 'updateStatus'])->name('prospecting.update-status');
    Route::post('/prospecting/get-whatsapp-link/{lead}', [ProspectingController::class, 'getWhatsAppLink'])->name('prospecting.get-whatsapp-link');
    Route::post('/prospecting/log-contact', [ProspectingController::class, 'logContact'])->name('prospecting.log-contact');

    // Search Sessions History
    Route::get('/search-history', [AdminController::class, 'searchHistory'])->name('search-history');

    // WhatsApp Message Templates
    Route::get('/messages', [MessageTemplateController::class, 'index'])->name('messages');
    Route::post('/messages', [MessageTemplateController::class, 'store'])->name('messages.store');
    Route::put('/messages/{template}', [MessageTemplateController::class, 'update'])->name('messages.update');
    Route::delete('/messages/{template}', [MessageTemplateController::class, 'destroy'])->name('messages.destroy');

    // Financial & Contracts
    Route::get('/financial', [FinancialController::class, 'index'])->name('financial');
    Route::post('/financial/update', [FinancialController::class, 'updateFinancial'])->name('financial.update');
    Route::post('/financial/{lead}/clear', [FinancialController::class, 'clearFinancial'])->name('financial.clear');
    Route::get('/financial/{lead}/contract-preview', [FinancialController::class, 'contractPreview'])->name('financial.contract-preview');
    Route::get('/financial/{lead}/contract-download', [FinancialController::class, 'contractDownload'])->name('financial.contract-download');

    // Biblioteca de Modelos (prontos + personalizados)
    Route::get('/templates', [PageGeneratorController::class, 'templatesLibrary'])->name('templates');
    Route::post('/templates/{template}/duplicate', [PageGeneratorController::class, 'duplicateTemplate'])->name('templates.duplicate');

    // Biblioteca de Imagens (setores, banco geral e imagens por cliente)
    Route::get('/images', [ImageLibraryController::class, 'index'])->name('images');
    Route::post('/images/sector', [ImageLibraryController::class, 'uploadSector'])->name('images.sector.upload');
    Route::delete('/images/sector', [ImageLibraryController::class, 'deleteSector'])->name('images.sector.delete');
    Route::post('/images/sector/apply', [ImageLibraryController::class, 'applySector'])->name('images.sector.apply');
    Route::post('/images/bank', [ImageLibraryController::class, 'uploadBank'])->name('images.bank.upload');
    Route::delete('/images/bank/{asset}', [ImageLibraryController::class, 'deleteBank'])->name('images.bank.delete');
    Route::get('/images/pages/{page}', [ImageLibraryController::class, 'pageImages'])->name('images.pages.show');
    Route::post('/images/pages/{page}', [ImageLibraryController::class, 'updatePage'])->name('images.pages.update');
    Route::post('/images/pages/{page}/upload', [ImageLibraryController::class, 'uploadClient'])->name('images.pages.upload');

    // Page Generator Studio & Generated Pages
    Route::get('/page-generator', [PageGeneratorController::class, 'index'])->name('page-generator');
    Route::get('/page-generator/generated', [PageGeneratorController::class, 'generatedPages'])->name('page-generator.generated');
    Route::get('/page-generator/mockup/{template_name}', [PageGeneratorController::class, 'mockup'])->name('page-generator.mockup');
    Route::get('/page-generator/preview/{page}', [PageGeneratorController::class, 'preview'])->name('page-generator.preview');
    Route::get('/page-generator/{page}/export-html', [PageGeneratorController::class, 'exportHtml'])->name('page-generator.export-html');
    Route::get('/page-generator/{page}/commercial-pack', [PageGeneratorController::class, 'commercialPack'])->name('page-generator.commercial-pack');
    Route::post('/page-generator/batch-sniff', [PageGeneratorController::class, 'batchSniff'])->middleware('throttle:15,1')->name('page-generator.batchSniff');
    Route::post('/page-generator/batch-manual', [PageGeneratorController::class, 'batchManual'])->name('page-generator.batchManual');
    Route::post('/page-generator/sniff-url', [PageGeneratorController::class, 'sniffManualUrl'])->middleware('throttle:20,1')->name('page-generator.sniffUrl');
    Route::post('/page-generator/refresh-sector-images', [PageGeneratorController::class, 'refreshSectorImages'])->name('page-generator.refresh-sector-images');
    Route::post('/page-generator/{page}/refresh-client-images', [PageGeneratorController::class, 'refreshClientImages'])->middleware('throttle:20,1')->name('page-generator.refresh-client-images');
    Route::post('/page-generator/{lead}/sniff', [PageGeneratorController::class, 'sniffAndGenerate'])->middleware('throttle:20,1')->name('page-generator.sniff');
    Route::post('/page-generator/{lead}/manual', [PageGeneratorController::class, 'markForManual'])->name('page-generator.manual');
    Route::post('/page-generator/{page}/update-copy', [PageGeneratorController::class, 'updateCopy'])->name('page-generator.update-copy');
    Route::post('/page-generator/{page}/save-template', [PageGeneratorController::class, 'saveAsTemplate'])->name('page-generator.save-template');
    Route::delete('/page-generator/templates/{template}', [PageGeneratorController::class, 'destroyTemplate'])->name('page-generator.templates.destroy');
    Route::delete('/page-generator/{page}', [PageGeneratorController::class, 'destroy'])->name('page-generator.destroy');

    // MaxLead AI Studio — edição por prompt (conteúdo e código)
    Route::get('/ai-studio', [AiStudioController::class, 'index'])->name('ai-studio');
    Route::post('/ai-studio/chat', [AiStudioController::class, 'chat'])->middleware('throttle:30,1')->name('ai-studio.chat');
    Route::get('/ai-studio/runs', [AiStudioController::class, 'runs'])->name('ai-studio.runs');
    Route::get('/ai-studio/runs/{run}', [AiStudioController::class, 'runStatus'])->name('ai-studio.runs.show');
    Route::get('/ai-studio/diagnostics', [AiStudioController::class, 'diagnostics'])->name('ai-studio.diagnostics');
    Route::post('/ai-studio/diagnostics', [AiStudioController::class, 'startDiagnostic'])->middleware('throttle:10,1')->name('ai-studio.diagnostics.start');
    Route::post('/ai-studio/templates/variation', [AiStudioController::class, 'createTemplateVariation'])->name('ai-studio.templates.variation');
    Route::post('/ai-studio/skills/model', [AiStudioController::class, 'createSkillModel'])->name('ai-studio.skills.model');
    Route::get('/ai-studio/models-compare', [AiStudioController::class, 'compareSkillModels'])->name('ai-studio.models-compare');
    Route::post('/ai-studio/proposals/{proposal}/manual', [AiStudioController::class, 'manualCorrect'])->name('ai-studio.proposals.manual');
    Route::get('/ai-studio/conversation/{conversation}', [AiStudioController::class, 'conversation'])->name('ai-studio.conversation');
    Route::delete('/ai-studio/conversation/{conversation}', [AiStudioController::class, 'destroyConversation'])->name('ai-studio.conversation.destroy');
    Route::post('/ai-studio/proposals/{proposal}/apply', [AiStudioController::class, 'applyProposal'])->middleware('throttle:20,1')->name('ai-studio.proposals.apply');
    Route::post('/ai-studio/proposals/{proposal}/correct', [AiStudioController::class, 'correctProposal'])->middleware('throttle:15,1')->name('ai-studio.proposals.correct');
    Route::post('/ai-studio/proposals/{proposal}/reject', [AiStudioController::class, 'rejectProposal'])->name('ai-studio.proposals.reject');
    Route::post('/ai-studio/proposals/{proposal}/undo', [AiStudioController::class, 'undoProposal'])->name('ai-studio.proposals.undo');
    Route::post('/ai-studio/settings', [AiStudioController::class, 'saveSettings'])->name('ai-studio.settings');
    Route::post('/ai-studio/test', [AiStudioController::class, 'testConnection'])->middleware('throttle:10,1')->name('ai-studio.test');
    Route::post('/ai-studio/test-media', [AiStudioController::class, 'testMedia'])->middleware('throttle:10,1')->name('ai-studio.test-media');
    Route::get('/ai-studio/assets', [AiStudioController::class, 'assets'])->name('ai-studio.assets');
    Route::get('/ai-studio/gaps/{page}', [AiStudioController::class, 'gaps'])->name('ai-studio.gaps');
    Route::post('/ai-studio/gaps/{page}', [AiStudioController::class, 'fillGaps'])->name('ai-studio.gaps.fill');
    Route::post('/ai-studio/pages/{page}/template', [AiStudioController::class, 'applyTemplate'])->name('ai-studio.pages.template');
    Route::get('/ai-studio/kit/{page}', [AiStudioController::class, 'kit'])->name('ai-studio.kit');
    Route::post('/ai-studio/kit/{page}/apply', [AiStudioController::class, 'applyKit'])->name('ai-studio.kit.apply');
    Route::post('/ai-studio/kit/{page}/save', [AiStudioController::class, 'saveKit'])->name('ai-studio.kit.save');
    Route::get('/ai-studio/media/{job}', [AiStudioController::class, 'refreshMedia'])->name('ai-studio.media.refresh');
    Route::post('/ai-studio/media/{job}/retry', [AiStudioController::class, 'retryMedia'])->middleware('throttle:15,1')->name('ai-studio.media.retry');
    Route::post('/ai-studio/media/{job}/attach', [AiStudioController::class, 'attachMedia'])->name('ai-studio.media.attach');

    // Treinamento Insano + MaxLeadPro 1.0 (LMS Gamificado)
    Route::get('/training', [TrainingController::class, 'index'])->name('training');
    Route::post('/training/step/event', [TrainingController::class, 'recordEvent'])->name('training.event');
    Route::post('/training/questions', [TrainingController::class, 'storeQuestion'])->name('training.questions.store');
    Route::post('/training/questions/{question}/answer', [TrainingController::class, 'answerQuestion'])->name('training.questions.answer');

    // Users & Settings (Operator Management)
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Tenant Switch
    Route::post('/tenant/switch/{tenant}', [TenantController::class, 'switch'])->name('tenant.switch');
});

// Inbound Lead Webhook from Landing Page (insanemarketing.online)
Route::post('/api/leads/webhook', [LeadWebhookController::class, 'ingest'])->middleware('throttle:60,1')->name('api.leads.webhook');
