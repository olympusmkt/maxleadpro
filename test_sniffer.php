<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$ids = [36, 28, 4]; // Some leads that were successfully generated earlier
foreach ($ids as $id) {
    $lead = App\Models\Lead::find($id);
    if ($lead) {
        echo "Testing lead: " . $lead->name . " | URL: " . $lead->website . "\n";
        try {
            $sniffer = app(App\Services\WebSnifferService::class);
            $scraped = $sniffer->sniff($lead->website);
            echo "Success! Title: " . $scraped['title'] . "\n";
        } catch (\Throwable $e) {
            echo "Error: " . $e->getMessage() . "\n";
        }
    }
}
