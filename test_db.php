<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Now we can use facades
use Illuminate\Support\Facades\DB;

try {
    // Test the connection
    DB::connection()->getPdo();
    echo "Database connection successful!\n\n";
    
    // Get all tables
    $tables = DB::select('SHOW TABLES');
    echo "Tables in database:\n";
    foreach ($tables as $table) {
        foreach ($table as $key => $value) {
            echo "- $value\n";
        }
    }
    
    // Check some sample data from key tables
    echo "\nSample data checks:\n";
    
    // Users count
    $userCount = DB::table('users')->count();
    echo "- Users: $userCount\n";
    
    // Products count
    $productCount = DB::table('products')->count();
    echo "- Products: $productCount\n";
    
    // Categories count
    $categoryCount = DB::table('categories')->count();
    echo "- Categories: $categoryCount\n";
    
    // Orders count
    $orderCount = DB::table('orders')->count();
    echo "- Orders: $orderCount\n";
    
} catch (\Exception $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}