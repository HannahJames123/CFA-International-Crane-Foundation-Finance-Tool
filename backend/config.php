<?php
// Database configuration
// For demo: SQLite. For production, switch to MySQL/PostgreSQL as needed.

$db_file = __DIR__ . '/finance_tool.db';

try {
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}
