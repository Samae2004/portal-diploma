<?php

// Test script to check if the download route works
$url = 'http://localhost/diploma-portal/admin/students/batch-upload/template?role=student';

echo "Testing download URL: $url\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_HEADER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);

curl_close($ch);

$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);

echo "HTTP Code: $httpCode\n";
echo "Headers:\n$headers\n";
echo "Body length: " . strlen($body) . " bytes\n";

if ($httpCode == 200) {
    echo "Download appears to be working!\n";
} else {
    echo "Download is not working. HTTP Code: $httpCode\n";
}
