<?php
require_once 'config.php';

// Accept JSON POST data
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$user_id = $input['user_id'] ?? null;
$data = json_encode($input['answers'] ?? []);

$stmt = $pdo->prepare('INSERT INTO submissions (user_id, data) VALUES (?, ?)');
$stmt->execute([$user_id, $data]);

echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
