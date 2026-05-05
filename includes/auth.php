<?php
// Authentication Helpers

function loginUser($email, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        return $user;
    }
    return false;
}

function registerUser($data) {
    $db = getDB();
    
    // Check if email exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$data['email']]);
    if ($stmt->fetch()) {
        return ['error' => 'Email sudah terdaftar'];
    }
    
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("INSERT INTO users (name, email, password, phone, address, area) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['name'],
        $data['email'],
        $hashedPassword,
        $data['phone'],
        $data['address'],
        $data['area']
    ]);
    
    $userId = $db->lastInsertId();
    
    // Auto login
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $data['name'];
    $_SESSION['user_email'] = $data['email'];
    $_SESSION['user_role'] = 'user';
    
    return ['success' => true, 'user_id' => $userId];
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function isCourier() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'courier';
}

function currentUser() {
    if (!isLoggedIn()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function currentAdmin() {
    return currentUser();
}

function requireLogin() {
    if (!isLoggedIn()) {
        flash('error', 'Silakan login terlebih dahulu');
        redirect('/login.php');
    }
}

function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        flash('error', 'Akses ditolak');
        redirect('/login.php');
    }
}

function requireCourier() {
    if (!isLoggedIn() || !isCourier()) {
        flash('error', 'Akses ditolak');
        redirect('/login.php');
    }
}

function logout() {
    session_destroy();
    header("Location: " . APP_URL . "/login.php");
    exit;
}
