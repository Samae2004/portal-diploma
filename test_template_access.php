<?php

// Simple test to check if the template route is accessible
echo "Testing template download route...\n";

// Simulate a GET request to the template route
$url = 'http://localhost:8000/admin/students/batch-upload/template?role=student';

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Accept: text/csv',
        'ignore_errors' => true
    ]
]);

$response = file_get_contents($url, false, $context);

if ($response === false) {
    echo "Error: Could not access the route. Check if the server is running and you're authenticated.\n";
} else {
    echo "Success: Route is accessible!\n";
    echo "Response length: " . strlen($response) . " characters\n";
    echo "First 200 characters:\n";
    echo substr($response, 0, 200) . "\n";
}
