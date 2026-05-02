<?php
$host = '127.0.0.1';
$db   = 'restaurant';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "Database connection successful!\n\n";

    // Get all tables
    $stmt = $pdo->query('SHOW TABLES');
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables in database:\n";
    foreach ($tables as $table) {
        echo "- $table\n";
    }

    // Check some sample data from key tables
    echo "\nSample data checks:\n";

    // Users count
    $userCount = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    echo "- Users: $userCount\n";

    // Products count
    $productCount = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    echo "- Products: $productCount\n";

    // Categories count
    $categoryCount = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    echo "- Categories: $categoryCount\n";

    // Orders count
    $orderCount = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    echo "- Orders: $orderCount\n";

} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}