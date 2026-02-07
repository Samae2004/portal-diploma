<?php

require_once 'vendor/autoload.php';

use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

try {
    $import = new StudentsImport('admin');
    Excel::import($import, 'test_admins.csv');

    $results = $import->getResults();
    echo "Import Results:\n";
    echo "Successful: " . $results['successful'] . "\n";
    echo "Errors: " . $results['errors'] . "\n";
    echo "Duplicates: " . $results['duplicates'] . "\n";

    if (!empty($results['errors_list'])) {
        echo "Error Details:\n";
        foreach ($results['errors_list'] as $error) {
            echo "- " . $error . "\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
