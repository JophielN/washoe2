<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../config/app.php';

$db = getDB();

// Stats
$totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$todayOrders = $db->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()")->fetchColumn();

$revenueToday = $db->query("SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE DATE(created_at) = CURDATE() AND status != 'Pending Pickup'")->fetchColumn();
$revenueWeek = $db->query("SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE YEARWEEK(created_at) = YEARWEEK(CURDATE()) AND status != 'Pending Pickup'")->fetchColumn();
$revenueMonth = $db->query("SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND status != 'Pending Pickup'")->fetchColumn();

// Recent orders
$recentOrders = $db->query("SELECT o.*, s.name as service_name, u.name as customer_name FROM orders o JOIN services s ON o.service_id = s.id JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();

// Recent reviews
$recentReviews = $db->query("SELECT r.*, u.name as customer_name, s.name as service_name FROM reviews r JOIN users u ON r.user_id = u.id JOIN orders o ON r.order_id = o.id JOIN services s ON o.service_id = s.id ORDER BY r.created_at DESC LIMIT 3")->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h3><?= $totalUsers ?></h3>
            <p>Total Users</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-clipboard-list"></i></div>
        <div class="stat-info">
            <h3><?= $totalOrders ?></h3>
            <p>Total Orders</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-calendar-day"></i></div>
        <div class="stat-info">
            <h3><?= $todayOrders ?></h3>
            <p>Orders Today</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon cyan"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <h3><?= formatRupiah($revenueMonth) ?></h3>
            <p>Revenue (Month)</p>
        </div>
    </div>
</div>

<!-- Revenue Summary -->
<div class="revenue-grid">
    <div class="revenue-card">
        <h4>Hari Ini</h4>
        <div class="revenue-amount"><?= formatRupiah($revenueToday) ?></div>
    </div>
    <div class="revenue-card">
        <h4>Minggu Ini</h4>
        <div class="revenue-amount"><?= formatRupiah($revenueWeek) ?></div>
    </div>
    <div class="revenue-card">
        <h4>Bulan Ini</h4>
        <div class="revenue-amount"><?= formatRupiah($revenueMonth) ?></div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    <!-- Recent Orders -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Recent Orders</h3>
            <a href="<?= url('/admin/bookings.php') ?>" class="btn btn-outline btn-sm">View All</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td><strong>#<?= $order['id'] ?></strong></td>
                    <td><?= sanitize($order['customer_name']) ?></td>
                    <td><?= sanitize($order['service_name']) ?></td>
                    <td><?= formatRupiah($order['total_price']) ?></td>
                    <td><span class="badge <?= getStatusBadgeClass($order['status']) ?>"><?= $order['status'] ?></span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($recentOrders)): ?>
                <tr><td colspan="5" style="text-align: center; padding: 30px; color: var(--text-muted);">No orders yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Recent Reviews -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Recent Reviews</h3>
            <a href="<?= url('/admin/reviews.php') ?>" class="btn btn-outline btn-sm">View All</a>
        </div>
        <?php if (empty($recentReviews)): ?>
        <p style="text-align: center; padding: 30px; color: var(--text-muted);">No reviews yet</p>
        <?php else: ?>
        <?php foreach ($recentReviews as $review): ?>
        <div style="padding: 14px 0; border-bottom: 1px solid var(--border-light);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <strong style="font-size: 0.85rem;"><?= sanitize($review['customer_name']) ?></strong>
                <div class="stars-display">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                    <i class="fas fa-star" style="color: <?= $i < $review['rating'] ? '#fbbf24' : 'var(--text-muted)' ?>; font-size: 0.7rem;"></i>
                    <?php endfor; ?>
                </div>
            </div>
            <p style="font-size: 0.8rem; color: var(--text-secondary); line-height: 1.5;">"<?= sanitize(substr($review['comment'], 0, 100)) ?>"</p>
            <small style="color: var(--text-muted);"><?= formatDate($review['created_at']) ?></small>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
