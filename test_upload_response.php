<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use App\Http\Controllers\StudentBatchUploadController;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

echo "Testing Upload Response\n";
echo "======================\n\n";

// Create a simple CSV content
$csvContent = "id,name,email\nSTU001,Juan Dela Cruz,juan.delacruz@student.edu\n";

// Create a temporary file
$tempFile = tmpfile();
fwrite($tempFile, $csvContent);
$tempFilePath = stream_get_meta_data($tempFile)['uri'];

try {
    // Create controller
    $controller = new StudentBatchUploadController();

    // Create request with file
    $request = new Request();
    $request->merge([
        'role' => 'student',
        '_token' => 'test-token'
    ]);

    $uploadedFile = new \Illuminate\Http\UploadedFile(
        $tempFilePath,
        'test_students.csv',
        'text/csv',
        null,
        true
    );

    $request->files->set('file', $uploadedFile);

    // Call upload method
    $response = $controller->upload($request);

    echo "Response Status: " . $response->getStatusCode() . "\n";
    echo "Response Content:\n" . $response->getContent() . "\n";

} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

// Clean up
fclose($tempFile);
