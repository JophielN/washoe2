<?php
require_once __DIR__ . '/../config/app.php';
requireAdmin();

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$reviewId = intval($input['review_id'] ?? 0);

if (!$reviewId) {
    echo json_encode(['success' => false, 'error' => 'Invalid review ID']);
    exit;
}

$db = getDB();
$db->prepare("DELETE FROM reviews WHERE id = ?")->execute([$reviewId]);

echo json_encode(['success' => true]);
