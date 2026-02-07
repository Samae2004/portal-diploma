<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

echo "Testing StudentsImport functionality...\n\n";

try {
    // Test 1: Simple format import
    echo "Test 1: Simple format import\n";
    echo "----------------------------\n";

    $import = new StudentsImport('student');
    Excel::import($import, __DIR__ . '/simple_test_students.csv');
    $results = $import->getResults();

    echo "Results:\n";
    echo "- Successful: {$results['success']}\n";
    echo "- Duplicates: {$results['duplicates']}\n";
    echo "- Errors: {$results['errors']}\n";

    if (!empty($results['errors'])) {
        echo "Error details:\n";
        foreach ($results['errors'] as $error) {
            echo "  - {$error}\n";
        }
    }

    echo "\n";

    // Test 2: Full format import with missing fields
    echo "Test 2: Full format import with missing fields\n";
    echo "----------------------------------------------\n";

    $import2 = new StudentsImport('student');
    Excel::import($import2, __DIR__ . '/public/templates/student_template.csv');
    $results2 = $import2->getResults();

    echo "Results:\n";
    echo "- Successful: {$results2['success']}\n";
    echo "- Duplicates: {$results2['duplicates']}\n";
    echo "- Errors: {$results2['errors']}\n";

    if (!empty($results2['errors'])) {
        echo "Error details:\n";
        foreach ($results2['errors'] as $error) {
            echo "  - {$error}\n";
        }
    }

    echo "\n✅ Testing completed successfully!\n";

} catch (Exception $e) {
    echo "❌ Exception occurred: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
