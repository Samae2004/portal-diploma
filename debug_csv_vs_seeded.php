<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

echo "🔍 DEBUGGING CSV IMPORTED VS SEEDED STUDENTS LOGIN ISSUE\n";
echo "======================================================\n\n";

// Get all students with their user accounts
$students = Student::with('user.roles')->get();

$seededStudents = [];
$csvStudents = [];

foreach ($students as $student) {
    $user = $student->user;
    if (!$user) {
        echo "❌ Student {$student->id} has no associated user!\n";
        continue;
    }

    // Check if this looks like a seeded student (from StudentsSeeder)
    $isSeeded = in_array($user->email, [
        'elizamae.econg@student.com',
        'al.tinio@student.com',
        'ana.garcia@student.com',
        'carlos.mendoza@student.com'
    ]);

    if ($isSeeded) {
        $seededStudents[] = ['student' => $student, 'user' => $user];
    } else {
        $csvStudents[] = ['student' => $student, 'user' => $user];
    }
}

echo "📊 SUMMARY:\n";
echo "Seeded students: " . count($seededStudents) . "\n";
echo "CSV imported students: " . count($csvStudents) . "\n\n";

// Analyze seeded students
echo "✅ SEEDED STUDENTS ANALYSIS:\n";
echo "----------------------------\n";
foreach ($seededStudents as $data) {
    $user = $data['user'];
    $student = $data['student'];

    echo "👤 {$user->name} ({$user->email})\n";
    echo "   Password hash valid: " . (Hash::check('password123', $user->password) ? '✅' : '❌') . "\n";
    echo "   Has roles: " . ($user->roles->count() > 0 ? '✅ (' . $user->roles->pluck('name')->join(', ') . ')' : '❌') . "\n";
    echo "   Student profile: " . ($student ? '✅' : '❌') . "\n";
    echo "   Student ID: " . ($student ? $student->student_id : 'N/A') . "\n";
    echo "   Section: " . ($student && $student->section ? $student->section->name : 'N/A') . "\n";
    echo "   Login credentials: {$user->email} / password123\n\n";
}

// Analyze CSV students
echo "❌ CSV IMPORTED STUDENTS ANALYSIS:\n";
echo "----------------------------------\n";
foreach ($csvStudents as $data) {
    $user = $data['user'];
    $student = $data['student'];

    echo "👤 {$user->name} ({$user->email})\n";
    echo "   Password should be: {$student->student_id}\n";
    echo "   Password hash valid: " . (Hash::check($student->student_id, $user->password) ? '✅' : '❌') . "\n";
    echo "   Has roles: " . ($user->roles->count() > 0 ? '✅ (' . $user->roles->pluck('name')->join(', ') . ')' : '❌') . "\n";
    echo "   Student profile: " . ($student ? '✅' : '❌') . "\n";
    echo "   Student ID: " . ($student ? $student->student_id : 'N/A') . "\n";
    echo "   Section: " . ($student && $student->section ? $student->section->name : 'N/A') . "\n";

    // Check for issues
    $issues = [];
    if (!Hash::check($student->student_id, $user->password)) {
        $issues[] = "Password hash doesn't match student ID";
    }
    if ($user->roles->count() == 0) {
        $issues[] = "No roles assigned";
    }
    if (!$student) {
        $issues[] = "Missing student profile";
    }

    if (count($issues) > 0) {
        echo "   🚨 ISSUES FOUND:\n";
        foreach ($issues as $issue) {
            echo "      - $issue\n";
        }
    } else {
        echo "   Login credentials: {$user->email} / {$student->student_id}\n";
    }
    echo "\n";
}

echo "🔧 FIXES FOR CSV STUDENTS:\n";
echo "-------------------------\n";
if (count($csvStudents) > 0) {
    echo "1. If passwords are wrong, update them in HeidiSQL:\n";
    echo "   UPDATE users SET password = CONCAT('$2y$10$', SUBSTRING(SHA2(CONCAT('password123', users.email), 256), 1, 53)) WHERE id IN (SELECT user_id FROM students);\n\n";

    echo "2. If roles are missing, assign student role:\n";
    echo "   INSERT IGNORE INTO model_has_roles (role_id, model_type, model_id)\n";
    echo "   SELECT 3, 'App\\\Models\\\User', user_id FROM students\n";
    echo "   WHERE user_id NOT IN (SELECT model_id FROM model_has_roles WHERE model_type = 'App\\\Models\\\User');\n\n";

    echo "3. Clear Laravel cache after fixes:\n";
    echo "   php artisan cache:clear && php artisan config:clear\n\n";
}

echo "🧪 TEST LOGIN:\n";
echo "--------------\n";
if (count($seededStudents) > 0) {
    echo "Seeded student: {$seededStudents[0]['user']->email} / password123\n";
}
if (count($csvStudents) > 0) {
    $firstCsv = $csvStudents[0];
    echo "CSV student: {$firstCsv['user']->email} / {$firstCsv['student']->student_id}\n";
}
