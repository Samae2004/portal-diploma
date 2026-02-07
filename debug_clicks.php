<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AnnouncementEventClick;
use App\Models\User;

$clicks = AnnouncementEventClick::with('user')->get();

echo "Total clicks: " . $clicks->count() . "\n";

foreach ($clicks as $click) {
    echo "ID: {$click->id}, User: " . ($click->user ? $click->user->name : 'NULL') . ", Type: {$click->clickable_type}, ID: {$click->clickable_id}, Clicked At: {$click->clicked_at}\n";
}
