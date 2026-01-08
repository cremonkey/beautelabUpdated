<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$data = [
    'name' => 'dfsdfsd',
    'slug' => 'dfdf', 
    'description_en' => 'dfsdfdfdf', 
    'description_fr' => 'dsfsdsdfd', 
    'ingrediant_en' => 'sdfdfdf', 
    'ingrediant_fr' => 'sdfdfsd', 
    'use_en' => 'sdfsdf', 
    'use_fr' => 'sdfsdfsd', 
    'category_id' => '1', 
    'tag_id' => '1', 
    'order' => '1'
];

try {
    $product = App\Models\Product::create($data);
    echo "SUCCESS: Created Product ID " . $product->id . "\n";
} catch (\Exception $e) {
    echo "FAIL: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
