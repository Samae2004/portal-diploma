<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

echo "Testing Route Access\n";
echo "===================\n\n";

// Test if the route exists
$routes = Route::getRoutes();
$uploadRoute = null;

foreach ($routes as $route) {
    if ($route->uri() === 'admin/students/batch-upload/upload') {
        $uploadRoute = $route;
        break;
    }
}

if ($uploadRoute) {
    echo "Route found: " . $uploadRoute->uri() . "\n";
    echo "Methods: " . implode(', ', $uploadRoute->methods()) . "\n";
    echo "Middleware: " . implode(', ', $uploadRoute->middleware()) . "\n";
    echo "Controller: " . $uploadRoute->getActionName() . "\n";
} else {
    echo "Route not found!\n";
}

// Test CSRF token generation
$csrfToken = csrf_token();
echo "\nCSRF Token: " . (strlen($csrfToken) > 0 ? 'Generated (' . strlen($csrfToken) . ' chars)' : 'Not generated') . "\n";
