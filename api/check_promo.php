<?php
require_once __DIR__ . '/../config/app.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$code = sanitize($input['code'] ?? '');

if (empty($code)) {
    echo json_encode(['success' => false, 'error' => 'Kode promo kosong']);
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT * FROM promos WHERE code = ? AND is_active = 1");
$stmt->execute([$code]);
$promo = $stmt->fetch();

if (!$promo) {
    echo json_encode(['success' => false, 'error' => 'Kode promo tidak valid']);
    exit;
}

// Check expiration / start date
$today = date('Y-m-d');
if ($today < $promo['start_date']) {
    echo json_encode(['success' => false, 'error' => 'Promo belum dimulai']);
    exit;
}
if ($today > $promo['end_date']) {
    echo json_encode(['success' => false, 'error' => 'Promo sudah berakhir']);
    exit;
}

echo json_encode([
    'success' => true,
    'id' => $promo['id'],
    'title' => $promo['title'],
    'discount' => floatval($promo['discount']),
    'discount_type' => $promo['discount_type']
]);
