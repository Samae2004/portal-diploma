<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\User;
use App\Models\Student;
use Spatie\Permission\Models\Role;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Fixing Student Roles for Existing Users\n";
echo "=======================================\n\n";

try {
    // Find all users who have student records but no student role
    $studentsWithoutRole = User::whereHas('student')
        ->whereDoesntHave('roles', function($q) {
            $q->where('name', 'student');
        })
        ->with('student')
        ->get();

    echo "Found {$studentsWithoutRole->count()} users with student records but no student role:\n\n";

    $fixed = 0;
    foreach ($studentsWithoutRole as $user) {
        echo "Fixing user: {$user->name} (ID: {$user->id})\n";
        echo "  Student ID: {$user->student->student_id}\n";

        try {
            // Clear cache and assign role
            app()[Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
            $user->assignRole('student');

            // Verify
            if ($user->hasRole('student')) {
                echo "  ✅ Role assigned successfully\n";
                $fixed++;
            } else {
                echo "  ❌ Role assignment failed\n";
            }
        } catch (\Exception $e) {
            echo "  ❌ Error: " . $e->getMessage() . "\n";
        }

        echo "\n";
    }

    echo "Summary: Fixed {$fixed} out of {$studentsWithoutRole->count()} users\n";

    // Also check for users with student role but no student record (shouldn't happen but good to check)
    $roleWithoutRecord = User::whereHas('roles', function($q) {
            $q->where('name', 'student');
        })
        ->whereDoesntHave('student')
        ->get();

    if ($roleWithoutRecord->count() > 0) {
        echo "\nWarning: Found {$roleWithoutRecord->count()} users with student role but no student record:\n";
        foreach ($roleWithoutRecord as $user) {
            echo "  - {$user->name} (ID: {$user->id})\n";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
