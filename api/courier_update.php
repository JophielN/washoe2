<?php
require_once __DIR__ . '/../config/app.php';
requireCourier();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/courier/dashboard.php');

$db = getDB();
$deliveryId = intval($_POST['delivery_id']);
$newStatus = sanitize($_POST['status']);

// Verify this delivery belongs to this courier
$courier = currentUser();
$stmt = $db->prepare("SELECT id, order_id FROM deliveries WHERE id = ? AND courier_id = ?");
$stmt->execute([$deliveryId, $courier['id']]);
$delivery = $stmt->fetch();

if (!$delivery) {
    flash('error', 'Akses ditolak atau data tidak ditemukan');
    redirect('/courier/dashboard.php');
}

$updateSql = "status = ?";
$params = [$newStatus];

if ($newStatus === 'Picked Up') {
    $updateSql .= ", pickup_time = NOW()";
    // Also update order status
    $db->prepare("UPDATE orders SET status = 'Picked Up' WHERE id = ?")->execute([$delivery['order_id']]);
} elseif ($newStatus === 'Out For Delivery') {
    // Also update order status
    $db->prepare("UPDATE orders SET status = 'Delivering' WHERE id = ?")->execute([$delivery['order_id']]);
} elseif ($newStatus === 'Delivered') {
    $updateSql .= ", delivery_time = NOW()";
    
    // Handle proof image
    if (isset($_FILES['proof']) && $_FILES['proof']['error'] === 0) {
        $filename = uploadImage($_FILES['proof'], 'deliveries');
        if ($filename) {
            $updateSql .= ", proof_image = ?";
            $params[] = $filename;
        } else {
            flash('error', 'Gagal upload foto bukti');
            redirect('/courier/dashboard.php');
        }
    } else {
        flash('error', 'Foto bukti wajib diupload');
        redirect('/courier/dashboard.php');
    }
    
    // Also update order status & loyalty
    $db->prepare("UPDATE orders SET status = 'Completed' WHERE id = ?")->execute([$delivery['order_id']]);
    
    // Loyalty Stamp
    $orderStmt = $db->prepare("SELECT user_id FROM orders WHERE id = ?");
    $orderStmt->execute([$delivery['order_id']]);
    $order = $orderStmt->fetch();
    if ($order) {
        $db->prepare("UPDATE users SET loyalty_stamp = loyalty_stamp + 1 WHERE id = ?")->execute([$order['user_id']]);
    }
}

$params[] = $deliveryId;
$db->prepare("UPDATE deliveries SET $updateSql WHERE id = ?")->execute($params);

flash('success', 'Status berhasil diupdate ke ' . $newStatus);
redirect('/courier/dashboard.php');
