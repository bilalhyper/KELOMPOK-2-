<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Unit;
use App\Models\Trip;

echo "--- UNITS ---\n";
foreach (Unit::all() as $u) {
    echo "ID: {$u->id}, Name: {$u->name}, Category: {$u->category}\n";
}

echo "\n--- TRIPS ---\n";
foreach (Trip::all() as $t) {
    echo "ID: {$t->id}, Name: {$t->name}, Status: {$t->status}\n";
}
