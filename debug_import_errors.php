<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$rows = \Illuminate\Support\Facades\DB::table('failed_import_rows')->latest()->take(5)->get();

foreach($rows as $row) {
    echo "--------------------------------------------------\n";
    echo "ID: " . $row->id . "\n";
    echo "Errors: " . $row->validation_error . "\n";
    echo "Data: " . json_encode(json_decode($row->data), JSON_PRETTY_PRINT) . "\n";
}
