<?php
require_once __DIR__ . '/../config/app.php';
requireAdmin();

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$userId = intval($input['user_id'] ?? 0);
$isActive = intval($input['is_active'] ?? 0);

if (!$userId) {
    echo json_encode(['success' => false, 'error' => 'Invalid user ID']);
    exit;
}

$db = getDB();
$db->prepare("UPDATE users SET is_active = ? WHERE id = ? AND role = 'user'")->execute([$isActive, $userId]);

echo json_encode(['success' => true]);
