<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

auth()->login(App\Models\User::find(3));

$ids = [36, 28, 4];
$successCount = 0;
$templateName = 'template-base';

foreach ($ids as $id) {
    $lead = App\Models\Lead::find($id);
    if ($lead) {
        echo "Testing full flow for lead: " . $lead->name . "\n";
        try {
            $snifferService = app(App\Services\WebSnifferService::class);
            $templateService = app(App\Services\TemplateGeneratorService::class);

            $scrapedData = $snifferService->sniff($lead->website);
            $scrapedMarkdown = $snifferService->generateMarkdown($lead, $scrapedData);
            $lead->scraped_markdown = $scrapedMarkdown;
            $lead->save();
            
            $copyData = $templateService->generateCopyData($lead, $scrapedData, $templateName);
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
            echo "Success! Page ID: " . $generatedPage->id . "\n";
        } catch (\Throwable $e) {
            echo "Error: " . $e->getMessage() . "\n";
        }
    }
}
echo "Total success: " . $successCount . "\n";
