<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

echo "Testing Routes\n";
echo "==============\n\n";

// Test route resolution
$routes = [
    'admin.students.batch-upload',
    'admin.students.batch-upload.upload',
    'admin.students.batch-upload.template',
    'admin.students.batch-upload.errors',
    'admin.students.batch-upload.results',
    'student.dashboard'
];

foreach ($routes as $routeName) {
    try {
        $url = route($routeName);
        echo "✓ Route '{$routeName}' resolved to: {$url}\n";
    } catch (Exception $e) {
        echo "✗ Route '{$routeName}' failed: " . $e->getMessage() . "\n";
    }
}

echo "\n==========================\n";
echo "Route Testing Complete\n";
echo "==========================\n";

?>
