<?php
require_once __DIR__ . '/../config/app.php';

// Midtrans sends notification via POST JSON
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    http_response_code(400);
    echo "Bad Request";
    exit;
}

$db = getDB();

$orderIdRaw = isset($data['order_id']) ? $data['order_id'] : '';
$statusCode = isset($data['status_code']) ? $data['status_code'] : '';
$grossAmount = isset($data['gross_amount']) ? $data['gross_amount'] : '';
$signatureKey = isset($data['signature_key']) ? $data['signature_key'] : '';
$transactionStatus = isset($data['transaction_status']) ? $data['transaction_status'] : '';

// Washoe Order ID format is WASHOE-123
if (strpos($orderIdRaw, 'WASHOE-') !== 0) {
    http_response_code(200);
    echo "Not a Washoe transaction";
    exit;
}

$orderId = intval(str_replace('WASHOE-', '', $orderIdRaw));

$validSignature = hash("sha512", $orderIdRaw . $statusCode . $grossAmount . MIDTRANS_SERVER_KEY);

if ($signatureKey !== $validSignature) {
    http_response_code(403);
    echo "Invalid Signature";
    exit;
}

// Map Midtrans status to Washoe Payment Status
$paymentStatus = 'Pending';
if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
    $paymentStatus = 'Paid';
} elseif ($transactionStatus == 'deny' || $transactionStatus == 'cancel' || $transactionStatus == 'expire') {
    $paymentStatus = 'Cancelled';
}

// Update Database
$db->prepare("UPDATE orders SET payment_status = ? WHERE id = ?")->execute([$paymentStatus, $orderId]);

http_response_code(200);
echo "OK";
