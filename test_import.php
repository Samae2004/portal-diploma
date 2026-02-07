<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

try {
    echo "Testing CSV import with updated StudentsImport class...\n\n";

    // Use the test_students.csv file
    $filePath = __DIR__ . '/test_students.csv';

    if (!file_exists($filePath)) {
        echo "Error: test_students.csv file not found at {$filePath}\n";
        exit(1);
    }

    echo "Importing from: {$filePath}\n\n";

    // Create import instance
    $import = new StudentsImport('student');

    // Import the CSV
    Excel::import($import, $filePath);

    // Get results
    $results = $import->getResults();

    echo "Import Results:\n";
    echo "==============\n";
    echo "Successful: {$results['successful']}\n";
    echo "Errors: {$results['errors']}\n";
    echo "Duplicates: {$results['duplicates']}\n\n";

    if (!empty($results['errors_list'])) {
        echo "Error Details:\n";
        echo "==============\n";
        foreach ($results['errors_list'] as $error) {
            echo "- {$error}\n";
        }
        echo "\n";
    }

    echo "Test completed successfully!\n";

} catch (Exception $e) {
    echo "Error during import test: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
