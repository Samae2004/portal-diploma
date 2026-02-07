<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use App\Http\Controllers\StudentBatchUploadController;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

echo "Testing Batch Upload Endpoint\n";
echo "============================\n\n";

// Create a mock request
$request = new Request();
$request->merge([
    'role' => 'student',
    '_token' => 'test-token'
]);

// Create a temporary CSV file for testing
$csvContent = "id,name,email\nSTU001,Juan Dela Cruz,juan.delacruz@student.edu\nSTU002,Maria Santos,maria.santos@student.edu\n";
$tempFile = tmpfile();
fwrite($tempFile, $csvContent);
$tempFilePath = stream_get_meta_data($tempFile)['uri'];

// Mock the file upload
$uploadedFile = new \Illuminate\Http\UploadedFile(
    $tempFilePath,
    'test_students.csv',
    'text/csv',
    null,
    true
);

// Add file to request
$request->files->set('file', $uploadedFile);

echo "Mock request created with:\n";
echo "- Role: " . $request->input('role') . "\n";
echo "- File: " . $uploadedFile->getClientOriginalName() . "\n";
echo "- File size: " . $uploadedFile->getSize() . " bytes\n";
echo "- File type: " . $uploadedFile->getMimeType() . "\n\n";

try {
    // Create controller instance
    $controller = new StudentBatchUploadController();

    // Call the upload method
    echo "Calling upload method...\n";
    $response = $controller->upload($request);

    echo "Response status: " . $response->getStatusCode() . "\n";
    echo "Response content: " . $response->getContent() . "\n";

} catch (Exception $e) {
    echo "Exception occurred: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

// Clean up
fclose($tempFile);
