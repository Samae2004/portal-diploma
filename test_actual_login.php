<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Testing Actual Login Redirect Logic\n";
echo "====================================\n\n";

try {
    // Find Patrick Torres
    $user = User::where('name', 'LIKE', '%Patrick Torres%')
        ->orWhere('name', 'LIKE', '%patrick%')
        ->first();

    if (!$user) {
        echo "Patrick Torres not found!\n";
        exit(1);
    }

    echo "Found user: {$user->name} (ID: {$user->id})\n\n";

    // Simulate authentication
    Auth::login($user);
    $authenticatedUser = Auth::user();

    echo "Authenticated user: {$authenticatedUser->name}\n\n";

    // Test the exact logic from AuthenticatedSessionController
    echo "Testing AuthenticatedSessionController logic:\n";

    // Check for student relationship first (more reliable than role)
    if ($authenticatedUser->student) {
        echo "  ✅ Student relationship exists - would redirect to student.dashboard\n";
        echo "  Student ID: {$authenticatedUser->student->id}\n";
        echo "  Section: " . ($authenticatedUser->student->section ? $authenticatedUser->student->section->name : 'No section') . "\n";
    } else {
        echo "  ❌ No student relationship - checking roles...\n";

        if ($authenticatedUser->hasRole('admin')) {
            echo "  → Would redirect to admin.admin\n";
        } elseif ($authenticatedUser->hasRole('teacher')) {
            echo "  → Would redirect to teacher\n";
        } elseif ($authenticatedUser->hasRole('student')) {
            echo "  → Would redirect to student.dashboard\n";
        } else {
            echo "  → Would redirect to intended route (dashboard)\n";
        }
    }

    // Test the dashboard route logic
    echo "\nTesting Dashboard Route logic:\n";

    if ($authenticatedUser->student) {
        echo "  ✅ Student relationship exists - would redirect to student.dashboard\n";
    } else {
        if ($authenticatedUser->hasRole('admin')) {
            echo "  → Would redirect to admin.admin\n";
        } elseif ($authenticatedUser->hasRole('teacher')) {
            echo "  → Would redirect to teacher\n";
        } else {
            echo "  → Would show generic dashboard\n";
        }
    }

    // Logout
    Auth::logout();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
