<?php
header('Access-Control-Allow-Origin: https://wafeeq.com'); // Restrict to your domain
header('Content-Type: application/json');

// Load credentials from secure storage
$apiToken = 'ttI13EczTlV9mYkmh3Yg5X7BrLsqxl3NbTJt_jU5';
$accountId = '1979be721d162bd471a7aa15d456dd9c';

// Get uploaded file
if (empty($_FILES['file'])) {
    http_response_code(400);
    die(json_encode(['error' => 'No file uploaded']));
}

$file = $_FILES['file'];

// Validate file
$allowedTypes = ['video/mp4', 'video/webm'];
if (!in_array($file['type'], $allowedTypes)) {
    http_response_code(415);
    die(json_encode(['error' => 'Invalid file type']));
}

// Forward to Cloudflare
$ch = curl_init();
$cfile = new CURLFile($file['tmp_name'], $file['type'], $file['name']);

curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.cloudflare.com/client/v4/accounts/{$accountId}/stream",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer {$apiToken}",
        "Content-Type: multipart/form-data"
    ],
    CURLOPT_POSTFIELDS => ['file' => $cfile]
]);

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Cleanup
unlink($file['tmp_name']);

http_response_code($status);
echo $response;
?>