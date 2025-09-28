<?php
require_once 'config.php';
header('Content-Type: application/json');

$user_id = $_GET['user_id'] ?? null;

if ($user_id) {
    $stmt = $pdo->prepare('SELECT * FROM submissions WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([$user_id]);
} else {
    $stmt = $pdo->query('SELECT * FROM submissions ORDER BY created_at DESC');
}

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($results as &$row) {
    $row['answers'] = json_decode($row['data'], true);
    unset($row['data']);
}
echo json_encode($results);
