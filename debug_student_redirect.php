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

echo "Debugging Student Redirect Issue\n";
echo "=================================\n\n";

try {
    // Find Patrick Torres or a manually created student
    $studentUser = User::where('name', 'LIKE', '%Patrick Torres%')
        ->orWhere('name', 'LIKE', '%patrick%')
        ->first();

    if (!$studentUser) {
        // Find any student user
        $studentUser = User::whereHas('roles', function($q) {
            $q->where('name', 'student');
        })->first();
    }

    if (!$studentUser) {
        echo "No student user found in database!\n";
        exit(1);
    }

    echo "Testing with user: {$studentUser->name} (ID: {$studentUser->id})\n\n";

    // Check roles
    echo "Roles assigned:\n";
    $roles = $studentUser->getRoleNames();
    if ($roles->isEmpty()) {
        echo "  - No roles assigned!\n";
    } else {
        foreach ($roles as $role) {
            echo "  - {$role}\n";
        }
    }

    // Check student relationship
    echo "\nStudent relationship:\n";
    $student = $studentUser->student;
    if ($student) {
        echo "  - Student record exists (ID: {$student->id})\n";
        echo "  - Student ID: {$student->student_id}\n";
        echo "  - Section ID: {$student->section_id}\n";

        if ($student->section) {
            echo "  - Section: {$student->section->name} (ID: {$student->section->id})\n";
        } else {
            echo "  - Section: NULL (missing section!)\n";
        }
    } else {
        echo "  - No student record found!\n";
    }

    // Test the redirect logic
    echo "\nTesting redirect logic:\n";

    // Check student relationship first
    if ($studentUser->student) {
        echo "  ✅ Would redirect to student.dashboard (student relationship exists)\n";
    } else {
        echo "  ❌ Student relationship check failed\n";

        // Check roles
        if ($studentUser->hasRole('admin')) {
            echo "  → Would redirect to admin.admin\n";
        } elseif ($studentUser->hasRole('teacher')) {
            echo "  → Would redirect to teacher\n";
        } elseif ($studentUser->hasRole('student')) {
            echo "  → Would redirect to student.dashboard\n";
        } else {
            echo "  → Would redirect to generic dashboard\n";
        }
    }

    // Check if user has student role specifically
    echo "\nStudent role check: " . ($studentUser->hasRole('student') ? 'YES' : 'NO') . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
