<?php

// Debug script for batch upload functionality
require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;

echo "Debugging Batch Upload\n";
echo "=====================\n\n";

// Test the simple CSV file
$csvFile = __DIR__ . '/simple_test_students.csv';

if (!file_exists($csvFile)) {
    echo "❌ CSV file not found: $csvFile\n";
    exit(1);
}

echo "✅ CSV file found\n";

// Test the import directly
echo "Testing import logic...\n";

try {
    // Simple CSV import without Excel package
    $import = new StudentsImport('student');

    // Read CSV file manually
    $handle = fopen($csvFile, 'r');
    if ($handle === false) {
        throw new Exception("Could not open CSV file");
    }

    // Skip header row
    fgetcsv($handle);

    $rowCount = 0;
    while (($row = fgetcsv($handle)) !== false) {
        $rowCount++;
        // Convert CSV row to associative array
        $data = [
            'id' => $row[0] ?? '',
            'name' => $row[1] ?? '',
            'email' => $row[2] ?? ''
        ];

        // Import the row
        $import->model($data);
    }

    fclose($handle);

    $results = $import->getResults();

    echo "Import Results:\n";
    echo "- Rows processed: {$rowCount}\n";
    echo "- Success: {$results['success']}\n";
    echo "- Failed: {$results['failed']}\n";
    echo "- Duplicates: {$results['duplicates']}\n";

    if (!empty($results['errors'])) {
        echo "\nError Details:\n";
        foreach ($results['errors'] as $error) {
            echo "- $error\n";
        }
    }

} catch (Exception $e) {
    echo "❌ Import failed with exception: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\nDebug complete.\n";
