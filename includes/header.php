<?php if (!defined('APP_NAME')) { require_once __DIR__ . '/../config/app.php'; } ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' | ' . APP_NAME : APP_NAME . ' - ' . APP_TAGLINE ?></title>
    <meta name="description" content="<?= isset($pageDesc) ? $pageDesc : 'Washoe - Layanan jasa cuci sepatu profesional dengan sistem pickup & delivery di Malang dan Batu.' ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <?php if (isset($extraCss)): ?>
    <link rel="stylesheet" href="<?= asset('css/' . $extraCss) ?>">
    <?php endif; ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="<?= url('/') ?>" class="nav-logo">
                <span class="logo-icon"><i class="fas fa-shoe-prints"></i></span>
                <span class="logo-text">Washoe</span>
            </a>
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?= url('/') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Home</a></li>
                <li><a href="<?= url('/services.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : '' ?>">Services</a></li>
                <li><a href="<?= url('/promo.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'promo.php' ? 'active' : '' ?>">Promo</a></li>
                <li><a href="<?= url('/contact.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>">Contact</a></li>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="<?= url('/admin/') ?>" class="nav-link">Dashboard</a></li>
                    <?php elseif (isCourier()): ?>
                        <li><a href="<?= url('/courier/dashboard.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">Courier Panel</a></li>
                    <?php else: ?>
                        <li><a href="<?= url('/user/dashboard.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
                        <li><a href="<?= url('/user/profile.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">Profile</a></li>
                    <?php endif; ?>
                    <li><a href="<?= url('/logout.php') ?>" class="nav-link">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?= url('/login.php') ?>" class="btn btn-outline btn-sm nav-btn">Login</a></li>
                    <li><a href="<?= url('/register.php') ?>" class="btn btn-primary btn-sm nav-btn">Register</a></li>
                <?php endif; ?>
            </ul>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if (hasFlash('success')): ?>
    <div class="alert alert-success" id="flashMsg">
        <i class="fas fa-check-circle"></i>
        <?= flash('success') ?>
        <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
    </div>
    <?php endif; ?>
    <?php if (hasFlash('error')): ?>
    <div class="alert alert-error" id="flashMsg">
        <i class="fas fa-exclamation-circle"></i>
        <?= flash('error') ?>
        <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
    </div>
    <?php endif; ?>

    <main>
