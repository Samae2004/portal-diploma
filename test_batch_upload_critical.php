<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Http\Controllers\StudentBatchUploadController;
use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Testing Batch Upload Critical Path\n";
echo "==================================\n\n";

// Test 1: Check if route exists
echo "Test 1: Route exists\n";
try {
    $routes = app('router')->getRoutes();
    $routeFound = false;
    foreach ($routes as $route) {
        if ($route->getName() === 'admin.students.batch-upload.upload') {
            $routeFound = true;
            echo "✓ Route 'admin.students.batch-upload.upload' found\n";
            break;
        }
    }
    if (!$routeFound) {
        echo "✗ Route 'admin.students.batch-upload.upload' not found\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking route: " . $e->getMessage() . "\n";
}

// Test 2: Check if controller exists and is callable
echo "\nTest 2: Controller exists\n";
try {
    $controller = new StudentBatchUploadController();
    if (method_exists($controller, 'upload')) {
        echo "✓ StudentBatchUploadController::upload method exists\n";
    } else {
        echo "✗ StudentBatchUploadController::upload method not found\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking controller: " . $e->getMessage() . "\n";
}

// Test 3: Check if CSV file exists for testing
echo "\nTest 3: Test CSV file exists\n";
$testFile = __DIR__ . '/simple_test_students.csv';
if (file_exists($testFile)) {
    echo "✓ Test CSV file exists: simple_test_students.csv\n";
    $content = file_get_contents($testFile);
    $lines = explode("\n", trim($content));
    echo "✓ CSV has " . count($lines) . " lines (including header)\n";
} else {
    echo "✗ Test CSV file not found\n";
}

// Test 4: Check if StudentsImport class works
echo "\nTest 4: StudentsImport class\n";
try {
    $import = new \App\Imports\StudentsImport('student');
    if (method_exists($import, 'model')) {
        echo "✓ StudentsImport class has model method\n";
    } else {
        echo "✗ StudentsImport class missing model method\n";
    }
} catch (Exception $e) {
    echo "✗ Error with StudentsImport class: " . $e->getMessage() . "\n";
}

echo "\nCritical Path Testing Complete\n";
echo "===============================\n";
echo "If all tests passed with ✓, the batch upload route fix should work.\n";
