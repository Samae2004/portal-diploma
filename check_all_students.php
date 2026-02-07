<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Student;
use Spatie\Permission\Models\Role;

echo "🔍 Checking ALL students in the system...\n";

// Get all student profiles
$allStudents = Student::with('user')->get();
echo "📚 Total student profiles: {$allStudents->count()}\n";

// Check each student
$withRole = 0;
$withoutRole = 0;
$orphaned = 0;

foreach ($allStudents as $student) {
    if (!$student->user) {
        echo "🚨 Orphaned student profile: {$student->student_id} (no user account)\n";
        $orphaned++;
        continue;
    }

    $user = $student->user;
    $hasRole = $user->hasRole('student');

    if ($hasRole) {
        $withRole++;
    } else {
        echo "❌ Student without role: {$user->email} (ID: {$student->student_id})\n";
        $withoutRole++;

        // Assign the role
        $studentRole = Role::firstOrCreate(['name' => 'student']);
        $user->assignRole($studentRole);
        echo "✅ Assigned student role to: {$user->email}\n";
    }
}

echo "\n📊 Summary:\n";
echo "✅ Students with roles: {$withRole}\n";
echo "❌ Students without roles (now fixed): {$withoutRole}\n";
echo "🚨 Orphaned profiles: {$orphaned}\n";

if ($withoutRole > 0) {
    echo "\n🎉 Fixed {$withoutRole} students by assigning roles.\n";
    echo "🔄 Try logging in again with the previously failing student account.\n";
} else {
    echo "\nℹ️  All students already have roles assigned.\n";
    echo "🔍 The 403 error might be due to:\n";
    echo "   - Wrong email/password\n";
    echo "   - User has different role (check if admin/teacher)\n";
    echo "   - Caching issues (clear cache)\n";
    echo "   - User was created without proper role assignment\n";
}

echo "\n💡 Available student login credentials:\n";
$studentUsers = User::role('student')->with('student')->get();
foreach ($studentUsers as $user) {
    echo "   📧 {$user->email} / password123\n";
}
