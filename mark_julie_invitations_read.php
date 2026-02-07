<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;
use Illuminate\Notifications\DatabaseNotification;

echo "Marking Julie's classroom invitations as read...\n";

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

// Get all classroom invitation notifications that are not read
$unreadInvitations = DatabaseNotification::where('notifiable_id', $user->id)
    ->where('notifiable_type', 'App\Models\User')
    ->where('type', 'App\\Notifications\\ClassroomInvitationNotification')
    ->whereNull('read_at')
    ->get();

echo "Found " . $unreadInvitations->count() . " unread classroom invitations\n";

foreach ($unreadInvitations as $invitation) {
    $invitation->markAsRead();
    echo "- Marked invitation for classroom ID " . ($invitation->data['classroom_id'] ?? 'N/A') . " as read\n";
}

echo "All invitations marked as read successfully!\n";
