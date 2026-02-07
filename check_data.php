<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Announcement;
use App\Models\Event;
use App\Models\Student;

echo "Announcements count: " . Announcement::count() . "\n";
echo "Events count: " . Event::count() . "\n";
echo "Students count: " . Student::count() . "\n";

echo "\nFirst few announcements:\n";
$announcements = Announcement::take(3)->get();
foreach ($announcements as $ann) {
    echo "- ID: {$ann->id}, Title: {$ann->title}\n";
}

echo "\nFirst few students:\n";
$students = Student::take(3)->get();
foreach ($students as $stu) {
    echo "- ID: {$stu->id}, Name: {$stu->first_name} {$stu->last_name}\n";
}
