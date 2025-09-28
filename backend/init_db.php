<?php
require_once 'config.php';

// Create tables for storing form responses
$pdo->exec('
CREATE TABLE IF NOT EXISTS submissions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    user_id TEXT,
    data TEXT
);
');

echo "Database initialized.\n";
