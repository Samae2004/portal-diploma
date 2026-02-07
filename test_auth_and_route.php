<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

echo "Testing Authentication and Route Access\n";
echo "========================================\n\n";

// Check if user is authenticated
$user = Auth::user();
if ($user) {
    echo "Current User: " . $user->name . " (ID: " . $user->id . ")\n";
    echo "User Roles: " . implode(', ', $user->getRoleNames()->toArray()) . "\n";
    echo "User Permissions: " . implode(', ', $user->getPermissionNames()->toArray()) . "\n\n";
} else {
    echo "No user is authenticated!\n\n";
}

// Test route middleware
$routes = Route::getRoutes();
$uploadRoute = null;

foreach ($routes as $route) {
    if ($route->uri() === 'admin/students/batch-upload/upload') {
        $uploadRoute = $route;
        break;
    }
}

if ($uploadRoute) {
    echo "Upload Route Found:\n";
    echo "- URI: " . $uploadRoute->uri() . "\n";
    echo "- Methods: " . implode(', ', $uploadRoute->methods()) . "\n";
    echo "- Middleware: " . implode(', ', $uploadRoute->middleware()) . "\n";
    echo "- Controller: " . $uploadRoute->getActionName() . "\n\n";

    // Test middleware
    echo "Testing Middleware:\n";
    $middleware = $uploadRoute->middleware();

    foreach ($middleware as $mw) {
        if ($mw === 'auth') {
            echo "- Auth middleware: " . ($user ? "PASS" : "FAIL - User not authenticated") . "\n";
        } elseif (strpos($mw, 'role:') === 0) {
            $requiredRole = str_replace('role:', '', $mw);
            $hasRole = $user && $user->hasRole($requiredRole);
            echo "- Role middleware ($requiredRole): " . ($hasRole ? "PASS" : "FAIL - User does not have required role") . "\n";
        }
    }
} else {
    echo "Upload route not found!\n";
}

// Test CSRF token
$csrfToken = csrf_token();
echo "\nCSRF Token: " . (strlen($csrfToken) > 0 ? "Generated" : "Not generated") . "\n";
