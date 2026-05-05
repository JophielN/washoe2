<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../config/app.php';
requireLogin();

$db = getDB();
$userId = $_SESSION['user_id'];
$user = currentUser();

// Stats
$totalOrders = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$totalOrders->execute([$userId]);
$totalOrders = $totalOrders->fetchColumn();

$activeOrders = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status NOT IN ('Completed')");
$activeOrders->execute([$userId]);
$activeOrders = $activeOrders->fetchColumn();

$completedOrders = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'Completed'");
$completedOrders->execute([$userId]);
$completedOrders = $completedOrders->fetchColumn();

// Recent orders
$recentOrders = $db->prepare("SELECT o.*, s.name as service_name FROM orders o JOIN services s ON o.service_id = s.id WHERE o.user_id = ? ORDER BY o.created_at DESC LIMIT 5");
$recentOrders->execute([$userId]);
$recentOrders = $recentOrders->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="user-page">
    <div class="container">
        <div class="page-header">
            <h1>Halo, <?= sanitize($user['name']) ?>! 👋</h1>
            <p>Selamat datang di dashboard Washoe</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
                <div class="stat-info">
                    <h3><?= $totalOrders ?></h3>
                    <p>Total Order</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="fas fa-spinner"></i></div>
                <div class="stat-info">
                    <h3><?= $activeOrders ?></h3>
                    <p>Order Aktif</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <h3><?= $completedOrders ?></h3>
                    <p>Selesai</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon cyan"><i class="fas fa-star"></i></div>
                <div class="stat-info">
                    <h3><?= $user['loyalty_stamp'] ?>/10</h3>
                    <p>Loyalty Stamp</p>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
            <!-- Recent Orders -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="font-family: var(--font-heading); font-weight: 700;">Recent Orders</h3>
                    <a href="<?= url('/user/orders.php') ?>" class="btn btn-outline btn-sm">View All</a>
                </div>
                <?php if (empty($recentOrders)): ?>
                <div class="empty-state" style="padding: 30px;">
                    <i class="fas fa-shopping-bag"></i>
                    <h3>Belum Ada Order</h3>
                    <p>Mulai pesan layanan cuci sepatu sekarang!</p>
                    <a href="<?= url('/user/booking.php') ?>" class="btn btn-primary">Order Sekarang</a>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Service</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>
                                    <a href="<?= url('/user/order_detail.php?id=' . $order['id']) ?>" style="color: var(--blue-primary); font-weight: 600;">#<?= $order['id'] ?></a>
                                    <br><small style="color: var(--text-muted);"><?= formatDate($order['created_at']) ?></small>
                                </td>
                                <td><?= sanitize($order['service_name']) ?></td>
                                <td><?= formatRupiah($order['total_price']) ?></td>
                                <td><span class="badge <?= getStatusBadgeClass($order['status']) ?>"><?= $order['status'] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>

            <!-- Loyalty & Quick Actions -->
            <div>
                <!-- Loyalty Stamp -->
                <div class="card" style="margin-bottom: 24px;">
                    <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 16px;">Loyalty Stamp</h3>
                    <div class="stamp-grid" style="max-width: 100%;">
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                        <div class="stamp <?= $i <= $user['loyalty_stamp'] ? 'earned' : 'empty' ?>">
                            <i class="fas fa-star"></i>
                        </div>
                        <?php endfor; ?>
                    </div>
                    <p style="text-align: center; margin-top: 14px; color: var(--text-muted); font-size: 0.85rem;">
                        <?= $user['loyalty_stamp'] ?>/10 stamps
                        <?php if ($user['loyalty_stamp'] >= 10): ?>
                            — 🎉 <strong style="color: var(--success);">Free Clean!</strong>
                        <?php endif; ?>
                    </p>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 16px;">Quick Actions</h3>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <a href="<?= url('/user/booking.php') ?>" class="btn btn-primary btn-block"><i class="fas fa-plus"></i> New Booking</a>
                        <a href="<?= url('/user/orders.php') ?>" class="btn btn-outline btn-block"><i class="fas fa-list"></i> My Orders</a>
                        <a href="<?= url('/user/profile.php') ?>" class="btn btn-outline btn-block"><i class="fas fa-user"></i> Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
