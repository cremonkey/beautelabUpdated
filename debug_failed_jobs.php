<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$jobs = \Illuminate\Support\Facades\DB::table('failed_jobs')->latest()->take(2)->get();

foreach($jobs as $job) {
    echo "--------------------------------------------------\n";
    echo "Failed At: " . $job->failed_at . "\n";
    echo "Exception: " . substr($job->exception, 0, 800) . "\n";
}
