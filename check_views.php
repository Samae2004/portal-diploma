<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AnnouncementView;
use App\Models\EventView;

echo "Announcement Views count: " . AnnouncementView::count() . "\n";
echo "Event Views count: " . EventView::count() . "\n";

echo "\nFirst few announcement views:\n";
$views = AnnouncementView::take(5)->get();
foreach ($views as $view) {
    echo "- ID: {$view->id}, Announcement ID: {$view->announcement_id}, Student ID: {$view->student_id}, Viewed At: {$view->viewed_at}\n";
}

echo "\nFirst few event views:\n";
$views = EventView::take(5)->get();
foreach ($views as $view) {
    echo "- ID: {$view->id}, Event ID: {$view->event_id}, Student ID: {$view->student_id}, Viewed At: {$view->viewed_at}\n";
}
