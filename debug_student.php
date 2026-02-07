<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Student;

echo "🔍 Debugging student login issue...\n";

// Get all users with student role
$studentUsers = User::role('student')->with('student')->get();

echo "👥 Users with student role: {$studentUsers->count()}\n";

foreach ($studentUsers as $user) {
    echo "\n📧 Email: {$user->email}\n";
    echo "🏷️  Roles: " . implode(', ', $user->getRoleNames()->toArray()) . "\n";
    echo "👤 Has student profile: " . ($user->student ? 'Yes' : 'No') . "\n";

    if ($user->student) {
        echo "📚 Student ID: {$user->student->student_id}\n";
        echo "🏫 Section: " . ($user->student->section ? $user->student->section->name : 'None') . "\n";
    }
}

// Check for users with student profiles but no role
$studentsWithoutRole = Student::whereDoesntHave('user.roles')->with('user')->get();
echo "\n⚠️  Students without roles: {$studentsWithoutRole->count()}\n";

foreach ($studentsWithoutRole as $student) {
    echo "❌ {$student->user->email} has no role\n";
}

// Check for users with roles but no student profile
$usersWithStudentRoleButNoProfile = User::role('student')->whereDoesntHave('student')->get();
echo "\n🚨 Users with student role but no profile: {$usersWithStudentRoleButNoProfile->count()}\n";

foreach ($usersWithStudentRoleButNoProfile as $user) {
    echo "🚨 {$user->email} has student role but no profile\n";
}

echo "\n🔧 If you're still getting 403 errors, the issue might be:\n";
echo "1. The user doesn't have the 'student' role\n";
echo "2. The user has the role but no student profile\n";
echo "3. There's a middleware caching issue\n";
echo "4. The route requires additional permissions\n";

echo "\n💡 Try clearing cache: php artisan cache:clear && php artisan config:clear\n";
