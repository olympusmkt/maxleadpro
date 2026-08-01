<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FinancialController;
use App\Http\Controllers\MessageTemplateController;
use App\Http\Controllers\PageGeneratorController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProspectingController;

// Public Routes
Route::get('/', [PageController::class, 'index'])->name('home');

// Auth Routes (provided by Breeze)
require __DIR__.'/auth.php';

// Authenticated Admin Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/capture', [AdminController::class, 'capture'])->name('capture');
    
    // Leads / Extraction
    Route::get('/leads', [AdminController::class, 'leads'])->name('leads');
    Route::post('/leads/extract', [AdminController::class, 'extract'])->name('extract');
    Route::post('/leads/ajax-search', [AdminController::class, 'ajaxSearch'])->name('leads.ajax-search');
    Route::post('/leads/ajax-process', [AdminController::class, 'ajaxProcessPlace'])->name('leads.ajax-process');
    Route::delete('/leads/{lead}', [AdminController::class, 'destroy'])->name('leads.destroy');
    Route::post('/leads/bulk-destroy', [AdminController::class, 'bulkDestroy'])->name('leads.bulk-destroy');
    Route::post('/leads/destroy-query', [AdminController::class, 'destroyQuery'])->name('leads.destroy-query');
    Route::get('/leads/export', [AdminController::class, 'export'])->name('leads.export');

    // Prospecting
    Route::get('/prospecting', [ProspectingController::class, 'index'])->name('prospecting');
    Route::get('/prospecting/history', [ProspectingController::class, 'history'])->name('prospecting.history');
    Route::post('/prospecting/update-status', [ProspectingController::class, 'updateStatus'])->name('prospecting.update-status');
    Route::post('/prospecting/get-whatsapp-link/{lead}', [ProspectingController::class, 'getWhatsAppLink'])->name('prospecting.get-whatsapp-link');
    Route::post('/prospecting/log-contact', [ProspectingController::class, 'logContact'])->name('prospecting.log-contact');

    // Search Sessions & History
    Route::get('/search-history', [AdminController::class, 'searchHistory'])->name('search-history');
    Route::post('/leads/start-session', [AdminController::class, 'startSession'])->name('leads.start-session');
    Route::get('/leads/{lead}/details', [AdminController::class, 'leadDetails'])->name('leads.details');

    // Messages
    Route::get('/messages', [MessageTemplateController::class, 'index'])->name('messages');
    Route::post('/messages', [MessageTemplateController::class, 'store'])->name('messages.store');
    Route::put('/messages/{template}', [MessageTemplateController::class, 'update'])->name('messages.update');
    Route::delete('/messages/{template}', [MessageTemplateController::class, 'destroy'])->name('messages.destroy');

    // Financial
    Route::get('/financial', [FinancialController::class, 'index'])->name('financial');
    Route::post('/financial/update', [FinancialController::class, 'updateFinancial'])->name('financial.update');
    Route::post('/financial/{lead}/clear', [FinancialController::class, 'clearFinancial'])->name('financial.clear');

    // Page Generator Tool (The heavy UI)
    Route::get('/page-generator', [PageGeneratorController::class, 'index'])->name('page-generator');
    Route::get('/page-generator/generated', [PageGeneratorController::class, 'generatedPages'])->name('page-generator.generated');
    Route::get('/page-generator/mockup/{template_name}', [PageGeneratorController::class, 'mockup'])->name('page-generator.mockup');
    Route::get('/page-generator/preview/{page}', [PageGeneratorController::class, 'preview'])->name('page-generator.preview');
    Route::post('/page-generator/batch-sniff', [PageGeneratorController::class, 'batchSniff'])->name('page-generator.batchSniff');
    Route::post('/page-generator/batch-manual', [PageGeneratorController::class, 'batchManual'])->name('page-generator.batchManual');
    Route::post('/page-generator/{lead}/sniff', [PageGeneratorController::class, 'sniffAndGenerate'])->name('page-generator.sniff');
    Route::post('/page-generator/{lead}/manual', [PageGeneratorController::class, 'markForManual'])->name('page-generator.manual');

    // Users & Settings (Operator Management)
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users');
    Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Tenant Switch
    Route::post('/tenant/switch/{tenant}', [\App\Http\Controllers\Admin\TenantController::class, 'switch'])->name('tenant.switch');
});
