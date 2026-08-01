<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make("Illuminate\Contracts\Console\Kernel")->bootstrap();
$lead = App\Models\Lead::find(173);
if($lead) {
    $sniffer = app("App\Services\WebSnifferService");
    $template = app("App\Services\TemplateGeneratorService");
    $scrapedData = $sniffer->sniff($lead->website);
    $sniffer->saveMarkdown($lead, $scrapedData);
    echo $template->generate($lead, $scrapedData);
}
