<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Form;
use Illuminate\Support\Facades\Auth;

echo "🧪 TESTING STUDENT LOGIN FUNCTIONALITY\n";
echo "======================================\n\n";

// Test 1: Check if audience column exists
echo "1️⃣  Checking if 'audience' column exists in forms table...\n";
try {
    $forms = Form::where('audience', 'student')->get();
    echo "✅ Column exists! Found {$forms->count()} forms with student audience.\n\n";
} catch (Exception $e) {
    echo "❌ Column still missing: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Test 2: Check student role authentication
echo "2️⃣  Testing student role authentication...\n";

$studentUser = User::where('email', 'elizamae.econg@student.com')->first();

if (!$studentUser) {
    echo "❌ Test student not found!\n\n";
    exit(1);
}

echo "📧 Found test student: {$studentUser->email}\n";

// Check if user has student role
if ($studentUser->hasRole('student')) {
    echo "✅ User has 'student' role\n";
} else {
    echo "❌ User missing 'student' role\n";
}

// Test 3: Simulate authentication check
echo "\n3️⃣  Simulating authentication middleware check...\n";

$canAccessStudentRoutes = $studentUser->hasRole('student');

if ($canAccessStudentRoutes) {
    echo "✅ Student can access student routes (no 403 expected)\n";
} else {
    echo "❌ Student cannot access student routes (403 error expected)\n";
}

// Test 4: Check student profile
echo "\n4️⃣  Checking student profile...\n";

if ($studentUser->student) {
    echo "✅ Student has complete profile\n";
    echo "   👤 Name: {$studentUser->student->first_name} {$studentUser->student->last_name}\n";
    echo "   🆔 Student ID: {$studentUser->student->student_id}\n";
    echo "   🏫 Section: " . ($studentUser->student->section ? $studentUser->student->section->name : 'None') . "\n";
} else {
    echo "❌ Student missing profile\n";
}

echo "\n🎯 FINAL RESULT:\n";

$allTestsPass = $canAccessStudentRoutes && $studentUser->student;

if ($allTestsPass) {
    echo "✅ ALL TESTS PASSED - Student login should work!\n";
    echo "\n🚀 Try logging in with:\n";
    echo "   📧 elizamae.econg@student.com\n";
    echo "   🔑 password123\n";
    echo "\n💡 Expected: Redirect to student dashboard without 403 error\n";
} else {
    echo "❌ SOME TESTS FAILED - Student login may still have issues\n";
}

echo "\n📋 SUMMARY:\n";
echo "- Audience column: ✅ Exists\n";
echo "- Student role: " . ($studentUser->hasRole('student') ? '✅' : '❌') . " Assigned\n";
echo "- Student profile: " . ($studentUser->student ? '✅' : '❌') . " Complete\n";
echo "- Route access: " . ($canAccessStudentRoutes ? '✅' : '❌') . " Allowed\n";

echo "\n🔄 If login still fails, try clearing cache:\n";
echo "   php artisan cache:clear && php artisan config:clear\n";
