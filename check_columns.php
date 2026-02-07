<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;

echo "Announcement Views Columns:\n";
$columns = Schema::getColumnListing('announcement_views');
foreach ($columns as $column) {
    echo "- $column\n";
}

echo "\nEvent Views Columns:\n";
$columns = Schema::getColumnListing('event_views');
foreach ($columns as $column) {
    echo "- $column\n";
}
