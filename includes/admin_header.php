<?php
if (!defined('APP_NAME')) { require_once __DIR__ . '/../config/app.php'; }
requireAdmin();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' | Admin Washoe' : 'Admin Dashboard | Washoe' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar Toggle -->
        <button class="sidebar-toggle"><i class="fas fa-bars"></i></button>
        
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <a href="<?= url('/') ?>" class="sidebar-logo">
                <span class="logo-icon"><i class="fas fa-shoe-prints"></i></span>
                Washoe
            </a>
            
            <div class="sidebar-label">Main</div>
            <nav class="sidebar-menu">
                <a href="<?= url('/admin/') ?>" class="<?= $currentPage == 'index' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
                <a href="<?= url('/admin/bookings.php') ?>" class="<?= $currentPage == 'bookings' ? 'active' : '' ?>">
                    <i class="fas fa-clipboard-list"></i> Bookings
                </a>
                <a href="<?= url('/admin/services.php') ?>" class="<?= $currentPage == 'services' ? 'active' : '' ?>">
                    <i class="fas fa-spray-can-sparkles"></i> Services
                </a>
                <a href="<?= url('/admin/delivery.php') ?>" class="<?= $currentPage == 'delivery' ? 'active' : '' ?>">
                    <i class="fas fa-truck"></i> Delivery
                </a>
            </nav>
            
            <div class="sidebar-label">Management</div>
            <nav class="sidebar-menu">
                <a href="<?= url('/admin/users.php') ?>" class="<?= $currentPage == 'users' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="<?= url('/admin/promos.php') ?>" class="<?= $currentPage == 'promos' ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i> Promos
                </a>
                <a href="<?= url('/admin/reviews.php') ?>" class="<?= $currentPage == 'reviews' ? 'active' : '' ?>">
                    <i class="fas fa-star"></i> Reviews
                </a>
                <a href="<?= url('/admin/accounting.php') ?>" class="<?= $currentPage == 'accounting' ? 'active' : '' ?>">
                    <i class="fas fa-receipt"></i> Accounting
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <a href="<?= url('/') ?>"><i class="fas fa-globe"></i> View Site</a>
                <a href="<?= url('/logout.php') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="admin-content">
            <div class="admin-topbar">
                <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
                <div class="admin-topbar-right">
                    <a href="<?= url('/admin/profile.php') ?>" class="admin-user" style="text-decoration: none; color: inherit;">
                        <div class="admin-user-avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?></div>
                        <span><?= $_SESSION['user_name'] ?? 'Admin' ?></span>
                    </a>
                </div>
            </div>
