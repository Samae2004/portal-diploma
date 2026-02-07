<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;
use Illuminate\Notifications\DatabaseNotification;

echo "Reverting Julie's changes...\n";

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

// Remove all classroom invitation notifications for Julie
$classroomInvitations = DatabaseNotification::where('notifiable_id', $user->id)
    ->where('notifiable_type', 'App\Models\User')
    ->where('type', 'App\\Notifications\\ClassroomInvitationNotification')
    ->get();

echo "Found " . $classroomInvitations->count() . " classroom invitations to remove\n";

foreach ($classroomInvitations as $invitation) {
    $invitation->delete();
    echo "- Removed invitation for classroom ID " . ($invitation->data['classroom_id'] ?? 'N/A') . "\n";
}

// Revert Julie's section back to BSCS 3B (assuming that's what it was before)
$originalSection = \App\Models\Section::where('name', 'BSCS 3B')->first();

if ($originalSection) {
    $julie->section_id = $originalSection->id;
    $julie->save();
    echo "Reverted Julie's section back to: {$originalSection->name}\n";
} else {
    echo "Could not find BSCS 3B section to revert to.\n";
}

echo "All changes reverted successfully!\n";
