<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;
use App\Models\User;

echo "Checking Julie's notifications...\n";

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

// Get all notifications
$notifications = $user->notifications;

echo "Total notifications: " . $notifications->count() . "\n";

foreach ($notifications as $notification) {
    echo "- Type: {$notification->type}\n";
    echo "  Read at: " . ($notification->read_at ? $notification->read_at : 'Not read') . "\n";
    echo "  Data: " . json_encode($notification->data) . "\n";
    echo "\n";
}

// Specifically check classroom invitations
$classroomInvitations = $notifications->where('type', 'App\\Notifications\\ClassroomInvitationNotification');

echo "Classroom invitations: " . $classroomInvitations->count() . "\n";

foreach ($classroomInvitations as $invitation) {
    echo "- Classroom ID: " . ($invitation->data['classroom_id'] ?? 'N/A') . "\n";
    echo "  Read at: " . ($invitation->read_at ? $invitation->read_at : 'Not read') . "\n";
    echo "  Message: " . ($invitation->data['message'] ?? 'N/A') . "\n";
    echo "\n";
}
