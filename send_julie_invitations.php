<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;
use App\Models\TeacherSubject;
use App\Notifications\ClassroomInvitationNotification;

echo "Sending classroom invitations to Julie...\n";

// Find Julie by first name
$julie = Student::where('first_name', 'july')->first();

if (!$julie) {
    echo "Julie not found in students table.\n";
    exit;
}

echo "Found Julie: {$julie->first_name} {$julie->last_name} (ID: {$julie->id})\n";

// Find Julie's user account
$user = $julie->user;

if (!$user) {
    echo "Julie has no user account.\n";
    exit;
}

echo "Found Julie's user account: {$user->name} (ID: {$user->id})\n";

// Get all classrooms in Julie's section
$classrooms = TeacherSubject::with(['subject', 'teacher'])
    ->where('section_id', $julie->section_id)
    ->get();

echo "Found " . $classrooms->count() . " classrooms in section {$julie->section->name}\n";

foreach ($classrooms as $classroom) {
    echo "- Classroom: {$classroom->subject->name} (ID: {$classroom->id})\n";

    // Send notification
    $user->notify(new ClassroomInvitationNotification($classroom));

    echo "  Sent invitation notification\n";
}

echo "All invitations sent successfully!\n";
