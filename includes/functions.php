<?php
// Helper Functions

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: " . APP_URL . $url);
    exit;
}

function redirectFull($url) {
    header("Location: " . $url);
    exit;
}

function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
    } else {
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
}

function hasFlash($key) {
    return isset($_SESSION['flash'][$key]);
}

function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function formatDate($date) {
    return date('d M Y', strtotime($date));
}

function formatDateTime($datetime) {
    return date('d M Y H:i', strtotime($datetime));
}

function getStatusBadgeClass($status) {
    $classes = [
        'Pending Pickup' => 'badge-warning',
        'Picked Up' => 'badge-info',
        'Cleaning' => 'badge-primary',
        'Finished' => 'badge-success',
        'Delivering' => 'badge-info',
        'Completed' => 'badge-completed',
        'Pickup Scheduled' => 'badge-warning',
        'Out For Delivery' => 'badge-info',
        'Delivered' => 'badge-completed'
    ];
    return $classes[$status] ?? 'badge-secondary';
}

function getStatusIcon($status) {
    $icons = [
        'Pending Pickup' => 'fa-clock',
        'Picked Up' => 'fa-truck-pickup',
        'Cleaning' => 'fa-spray-can-sparkles',
        'Finished' => 'fa-check-circle',
        'Delivering' => 'fa-truck',
        'Completed' => 'fa-flag-checkered'
    ];
    return $icons[$status] ?? 'fa-circle';
}

function generateOrderId() {
    return 'WSH-' . date('Ymd') . '-' . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
}

function uploadImage($file, $dir = 'uploads') {
    $uploadDir = __DIR__ . '/../assets/' . $dir . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    
    if (!in_array($ext, $allowed)) {
        return false;
    }
    
    $filename = uniqid() . '.' . $ext;
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filename;
    }
    return false;
}

function asset($path) {
    return APP_URL . '/assets/' . $path;
}

function url($path = '') {
    return APP_URL . '/' . ltrim($path, '/');
}
