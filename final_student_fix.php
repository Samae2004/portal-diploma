<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Student;
use Spatie\Permission\Models\Role;

echo "🔧 FINAL STUDENT ROLE FIX\n";
echo "========================\n\n";

// Ensure student role exists
$studentRole = Role::firstOrCreate(['name' => 'student']);
echo "✅ Student role ensured: {$studentRole->name}\n\n";

// Find ALL users with student profiles but no student role
$studentsWithoutRole = Student::whereDoesntHave('user.roles', function($q) {
    $q->where('name', 'student');
})->with('user')->get();

echo "🔍 Found {$studentsWithoutRole->count()} students without the student role:\n";

$fixed = 0;
foreach ($studentsWithoutRole as $student) {
    if ($student->user) {
        $student->user->assignRole($studentRole);
        echo "✅ Fixed: {$student->user->email} (Student ID: {$student->student->student_id})\n";
        $fixed++;
    }
}

if ($fixed > 0) {
    echo "\n🎉 Successfully fixed {$fixed} student accounts!\n";
} else {
    echo "\nℹ️  No students needed fixing.\n";
}

// Show all student accounts that should work
echo "\n📋 ALL STUDENT LOGIN CREDENTIALS:\n";
echo "================================\n";

$allStudentUsers = User::role('student')->with('student')->get();

foreach ($allStudentUsers as $user) {
    $password = 'password123'; // Default password from seeder
    echo "📧 {$user->email} / {$password}\n";
    if ($user->student) {
        echo "   👤 {$user->student->first_name} {$user->student->last_name} (ID: {$user->student->student_id})\n";
    }
}

echo "\n🔄 NEXT STEPS:\n";
echo "1. Try logging in with any of the accounts above\n";
echo "2. If still getting 403, clear Laravel cache:\n";
echo "   php artisan cache:clear && php artisan config:clear\n";
echo "3. If issue persists, check if you're using the correct email/password\n";

echo "\n💡 If you're still getting 403 errors after this fix:\n";
echo "- The account might have a different role (admin/teacher)\n";
echo "- There might be a middleware caching issue\n";
echo "- The account might not exist in the database\n";

echo "\n✅ STUDENT LOGIN ISSUE SHOULD BE RESOLVED!\n";
