<?php

require_once 'vendor/autoload.php';

use Illuminate\Http\Request;
use App\Http\Controllers\StudentBatchUploadController;

// Simulate a request
$controller = new StudentBatchUploadController();

// Create a fake request
$request = new Request();
$request->merge([
    'role' => 'student',
    '_token' => 'test_token'
]);

// Create a fake file
$tempFile = tmpfile();
fwrite($tempFile, "id,name,email\n12345,Test Student,test@example.com\n");
$path = stream_get_meta_data($tempFile)['uri'];

// Create UploadedFile
$uploadedFile = new Illuminate\Http\UploadedFile($path, 'test.csv', 'text/csv', null, true);

// Set file on request
$request->files->set('file', $uploadedFile);

try {
    $response = $controller->upload($request);
    echo "Response: " . $response->getContent() . "\n";
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

fclose($tempFile);
