<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$app->instance('Illuminate\Contracts\Http\Kernel', $kernel);

use Illuminate\Support\Facades\DB;

try {
    DB::connection()->getPdo();
    echo "Connection successful\n";
    $tables = DB::select('SHOW TABLES');
    foreach ($tables as $table) {
        echo (array)$table[0] . "\n";
    }
    
    // Check a few counts
    echo "\nCounts:\n";
    echo "Users: " . DB::table('users')->count() . "\n";
    echo "Products: " . DB::table('products')->count() . "\n";
    echo "Categories: " . DB::table('categories')->count() . "\n";
    echo "Orders: " . DB::table('orders')->count() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}