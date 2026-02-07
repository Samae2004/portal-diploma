<?php

require_once 'vendor/autoload.php';

use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;

try {
    echo "Testing batch import...\n";

    $import = new StudentsImport('student');
    Excel::import($import, 'test_students.csv');

    $results = $import->getResults();

    echo "Results:\n";
    echo "Successful: " . $results['successful'] . "\n";
    echo "Errors: " . $results['errors'] . "\n";
    echo "Duplicates: " . $results['duplicates'] . "\n";

    if (!empty($results['errors_list'])) {
        echo "\nError details:\n";
        foreach ($results['errors_list'] as $error) {
            echo "- " . $error . "\n";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}
