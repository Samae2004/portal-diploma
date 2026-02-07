<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "🔍 DEBUGGING JOHN DOE JR. LOGIN ISSUE\n";
echo "=====================================\n\n";

// Find the user
$user = User::where('name', 'John Doe Jr.')->first();

if (!$user) {
    echo "❌ User 'John Doe Jr.' not found in database!\n";
    echo "   Please check the exact name spelling in HeidiSQL.\n\n";

    // Try partial match
    echo "🔍 Searching for similar names...\n";
    $similarUsers = User::where('name', 'like', '%Doe%')->get();
    if ($similarUsers->count() > 0) {
        echo "   Found users with 'Doe' in name:\n";
        foreach ($similarUsers as $u) {
            echo "   - {$u->name} (ID: {$u->id}, Email: {$u->email})\n";
        }
    } else {
        echo "   No users found with 'Doe' in name.\n";
    }
    exit(1);
}

echo "✅ Found user: {$user->name}\n";
echo "   ID: {$user->id}\n";
echo "   Email: {$user->email}\n";
echo "   Created: {$user->created_at}\n\n";

// Check password
echo "🔐 PASSWORD CHECK:\n";
$plainPassword = 'password123'; // Assuming default password
if (Hash::check($plainPassword, $user->password)) {
    echo "✅ Password 'password123' is correct\n";
} else {
    echo "❌ Password 'password123' is incorrect\n";
    echo "   Password hash: " . substr($user->password, 0, 20) . "...\n";
    echo "   If you inserted the password directly in HeidiSQL, it needs to be hashed.\n";
    echo "   Correct hash for 'password123': " . Hash::make('password123') . "\n\n";
}

// Check roles
echo "👤 ROLE CHECK:\n";
$roles = $user->roles;
if ($roles->count() > 0) {
    echo "✅ User has roles:\n";
    foreach ($roles as $role) {
        echo "   - {$role->name}\n";
    }
} else {
    echo "❌ User has NO roles assigned!\n";
    echo "   This will cause login redirect issues.\n";
    echo "   User needs at least one role: admin, teacher, or student.\n\n";
}

// Check student profile if student role
if ($user->hasRole('student')) {
    echo "🎓 STUDENT PROFILE CHECK:\n";
    if ($user->student) {
        echo "✅ Student profile exists\n";
        echo "   Student ID: {$user->student->student_id}\n";
        echo "   Section: " . ($user->student->section ? $user->student->section->name : 'None') . "\n";
    } else {
        echo "❌ Student profile missing!\n";
        echo "   Student role assigned but no student record exists.\n\n";
    }
}

// Check email verification
echo "📧 EMAIL VERIFICATION:\n";
if ($user->email_verified_at) {
    echo "✅ Email verified: {$user->email_verified_at}\n";
} else {
    echo "⚠️  Email not verified (may not be required for login)\n";
}

echo "\n🎯 SUMMARY:\n";
$issues = [];

if (!Hash::check('password123', $user->password)) {
    $issues[] = "Password not properly hashed";
}

if ($roles->count() == 0) {
    $issues[] = "No roles assigned";
}

if ($user->hasRole('student') && !$user->student) {
    $issues[] = "Student role but no student profile";
}

if (count($issues) == 0) {
    echo "✅ No obvious issues found. User should be able to login.\n";
    echo "   Try logging in with email: {$user->email}\n";
    echo "   Password: password123\n";
} else {
    echo "❌ Found " . count($issues) . " issue(s):\n";
    foreach ($issues as $issue) {
        echo "   - $issue\n";
    }
}

echo "\n🔧 FIXES:\n";
if (!Hash::check('password123', $user->password)) {
    echo "1. Update password hash in HeidiSQL:\n";
    echo "   UPDATE users SET password = '" . Hash::make('password123') . "' WHERE id = {$user->id};\n\n";
}

if ($roles->count() == 0) {
    echo "2. Assign a role (choose one):\n";
    echo "   - For admin: INSERT INTO model_has_roles (role_id, model_type, model_id) VALUES (1, 'App\\\Models\\\User', {$user->id});\n";
    echo "   - For teacher: INSERT INTO model_has_roles (role_id, model_type, model_id) VALUES (2, 'App\\\Models\\\User', {$user->id});\n";
    echo "   - For student: INSERT INTO model_has_roles (role_id, model_type, model_id) VALUES (3, 'App\\\Models\\\User', {$user->id});\n\n";
}

if ($user->hasRole('student') && !$user->student) {
    echo "3. Create student profile (if student role assigned):\n";
    echo "   INSERT INTO students (user_id, student_id, first_name, last_name, email_address, created_at, updated_at)\n";
    echo "   VALUES ({$user->id}, 'STUXXX', 'John', 'Doe Jr.', '{$user->email}', NOW(), NOW());\n\n";
}

echo "After fixing issues, clear Laravel cache:\n";
echo "php artisan cache:clear && php artisan config:clear\n";
