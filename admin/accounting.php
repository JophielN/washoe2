<?php
$pageTitle = 'Accounting';
require_once __DIR__ . '/../config/app.php';

$db = getDB();

// Revenue
$revenueToday = $db->query("SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE payment_status = 'Paid' AND DATE(created_at) = CURDATE()")->fetchColumn();
$revenueWeek = $db->query("SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE payment_status = 'Paid' AND YEARWEEK(created_at) = YEARWEEK(CURDATE())")->fetchColumn();
$revenueMonth = $db->query("SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE payment_status = 'Paid' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())")->fetchColumn();
$revenueTotal = $db->query("SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE payment_status = 'Paid'")->fetchColumn();

// Date filter
$dateFrom = $_GET['from'] ?? date('Y-m-01');
$dateTo = $_GET['to'] ?? date('Y-m-d');

$stmt = $db->prepare("
    SELECT o.*, s.name as service_name, u.name as customer_name 
    FROM orders o 
    JOIN services s ON o.service_id = s.id 
    JOIN users u ON o.user_id = u.id 
    WHERE DATE(o.created_at) BETWEEN ? AND ?
    ORDER BY o.created_at DESC
");
$stmt->execute([$dateFrom, $dateTo]);
$orders = $stmt->fetchAll();

$filteredTotal = 0;
foreach ($orders as $o) {
    if ($o['payment_status'] === 'Paid') {
        $filteredTotal += $o['total_price'];
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<!-- Revenue Summary -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 24px;">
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
    <div class="revenue-card">
        <h4>Total Revenue</h4>
        <div class="revenue-amount"><?= formatRupiah($revenueTotal) ?></div>
    </div>
</div>

<!-- Date Filter -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Transaction History</h3>
        <form method="GET" style="display: flex; gap: 8px; align-items: center;">
            <input type="date" name="from" class="form-control" value="<?= $dateFrom ?>" style="max-width: 160px; padding: 8px;">
            <span style="color: var(--text-muted);">to</span>
            <input type="date" name="to" class="form-control" value="<?= $dateTo ?>" style="max-width: 160px; padding: 8px;">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        </form>
    </div>

    <!-- Summary for filtered period -->
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 16px; background: var(--bg-dark); border-radius: 10px; margin-bottom: 16px;">
        <span style="color: var(--text-muted); font-size: 0.85rem;"><?= count($orders) ?> transactions</span>
        <span style="font-family: var(--font-heading); font-weight: 700; font-size: 1.1rem; color: var(--success);"><?= formatRupiah($filteredTotal) ?></span>
    </div>

    <div style="overflow-x: auto;">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Qty</th>
                <th>Total (Income)</th>
                <th>Order Status</th>
                <th>Payment</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td><strong>#<?= $o['id'] ?></strong></td>
                <td><?= sanitize($o['customer_name']) ?></td>
                <td><?= sanitize($o['service_name']) ?></td>
                <td><?= $o['qty'] ?></td>
                <td style="<?= $o['payment_status'] === 'Paid' ? 'color: var(--success); font-weight: 600;' : 'color: var(--text-muted); text-decoration: line-through;' ?>">
                    <?= formatRupiah($o['total_price']) ?>
                </td>
                <td><span class="badge <?= getStatusBadgeClass($o['status']) ?>"><?= $o['status'] ?></span></td>
                <td>
                    <?php if ($o['payment_status'] === 'Paid'): ?>
                        <span style="color: var(--success); font-size: 0.85rem;"><i class="fas fa-check"></i> Paid</span>
                    <?php else: ?>
                        <span style="color: var(--warning); font-size: 0.85rem;"><i class="fas fa-clock"></i> Pend</span>
                    <?php endif; ?>
                </td>
                <td><small><?= formatDateTime($o['created_at']) ?></small></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
            <tr><td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">No transactions in this period</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
