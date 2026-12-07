<?php
/**
 * LF RESOLVE - Backend Lead Saver
 * Saves leads to a CSV file outside of public_html for security.
 */

// 1. Configuration
// This path goes one level up from public_html to the home directory
$storage_dir = __DIR__ . '/../leads_storage';
$file_path = $storage_dir . '/leads_capture.csv';

// 2. Ensure directory exists
if (!is_dir($storage_dir)) {
    mkdir($storage_dir, 0755, true);
}

// 3. Handle POST Request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get JSON data
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if ($data) {
        $name    = $data['name']    ?? 'N/A';
        $phone   = $data['phone']   ?? 'N/A';
        $service = $data['service'] ?? 'N/A';
        $date    = date('Y-m-d H:i:s');

        // Prepare CSV row
        $list = [$date, $name, $phone, $service];

        // 4. Save to file
        $file = fopen($file_path, 'a');
        
        // Add header if file is empty
        if (filesize($file_path) == 0) {
            fputcsv($file, ['Data/Hora', 'Nome', 'WhatsApp', 'Serviço']);
        }
        
        fputcsv($file, $list);
        fclose($file);

        // Success response
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'Lead saved']);
        exit;
    }
}

// Unauthorized or invalid request
header('HTTP/1.1 400 Bad Request');
echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
?>
