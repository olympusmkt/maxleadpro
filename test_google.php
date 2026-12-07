<?php
$key = 'AIzaSyCNWjKeTzp6OHEs6sOWawRhMAVajjHe_bI';
$url = 'https://places.googleapis.com/v1/places:searchText';
$data = json_encode(['textQuery' => 'advogado em uberaba']);
$opts = [
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n" .
                     "X-Goog-Api-Key: $key\r\n" .
                     "X-Goog-FieldMask: places.displayName\r\n",
        'content' => $data,
        'ignore_errors' => true
    ]
];
$context  = stream_context_create($opts);
echo file_get_contents($url, false, $context);
