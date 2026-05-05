<?php
require_once __DIR__ . '/../config/app.php';
requireAdmin();

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$orderId = intval($input['order_id'] ?? 0);
$status = sanitize($input['status'] ?? '');

$validStatuses = ['Pending Pickup','Picked Up','Cleaning','Finished','Delivering','Completed'];

if (!$orderId || !in_array($status, $validStatuses)) {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
    exit;
}

$db = getDB();
$db->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $orderId]);

// Update loyalty stamp on completion
if ($status === 'Completed') {
    $order = $db->prepare("SELECT user_id FROM orders WHERE id = ?");
    $order->execute([$orderId]);
    $order = $order->fetch();
    if ($order) {
        $db->prepare("UPDATE users SET loyalty_stamp = loyalty_stamp + 1 WHERE id = ?")->execute([$order['user_id']]);
    }
}

echo json_encode(['success' => true]);
