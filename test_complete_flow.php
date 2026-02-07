<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Testing Complete Login Flow\n";
echo "===========================\n\n";

try {
    // Find Patrick Torres
    $user = User::where('name', 'LIKE', '%Patrick Torres%')
        ->orWhere('name', 'LIKE', '%patrick%')
        ->first();

    if (!$user) {
        echo "Patrick Torres not found!\n";
        exit(1);
    }

    echo "Found user: {$user->name} (ID: {$user->id})\n";
    echo "Email: {$user->email}\n\n";

    // Check roles
    echo "Roles: ";
    $roles = $user->getRoleNames();
    if ($roles->isEmpty()) {
        echo "NONE (PROBLEM!)\n";
    } else {
        echo implode(', ', $roles->toArray()) . "\n";
    }

    // Check student relationship
    echo "Student relationship: " . ($user->student ? "YES" : "NO") . "\n";
    if ($user->student) {
        echo "Student ID: {$user->student->student_id}\n";
        echo "Section: " . ($user->student->section ? $user->student->section->name : 'No section') . "\n";
    }

    echo "\n";

    // Test route access
    echo "Testing route access:\n";

    // Simulate authentication
    Auth::login($user);

    // Test dashboard route
    echo "1. Testing /dashboard route:\n";
    try {
        $response = Route::dispatch(Illuminate\Http\Request::create('/dashboard', 'GET'));
        echo "   Status: {$response->getStatusCode()}\n";
        if ($response->isRedirect()) {
            $location = $response->headers->get('Location');
            echo "   Redirects to: {$location}\n";
        }
    } catch (\Exception $e) {
        echo "   Error: " . $e->getMessage() . "\n";
    }

    // Test student dashboard route directly
    echo "2. Testing /student route:\n";
    try {
        $response = Route::dispatch(Illuminate\Http\Request::create('/student', 'GET'));
        echo "   Status: {$response->getStatusCode()}\n";
        if ($response->isRedirect()) {
            $location = $response->headers->get('Location');
            echo "   Redirects to: {$location}\n";
        } elseif ($response->getStatusCode() == 200) {
            echo "   ✅ Access granted\n";
        }
    } catch (\Exception $e) {
        echo "   Error: " . $e->getMessage() . "\n";
    }

    // Test middleware check
    echo "3. Testing middleware:\n";
    echo "   hasRole('student'): " . (Auth::user()->hasRole('student') ? 'YES' : 'NO') . "\n";
    echo "   student relationship: " . (Auth::user()->student ? 'YES' : 'NO') . "\n";

    Auth::logout();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
