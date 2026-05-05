<?php
$pageTitle = 'Manage Bookings';
require_once __DIR__ . '/../config/app.php';

$db = getDB();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = intval($_POST['order_id']);
    $newStatus = sanitize($_POST['status']);
    
    // Guard: prevent changing Delivered/Completed if locked
    $checkStmt = $db->prepare("SELECT status, is_locked FROM orders WHERE id = ?");
    $checkStmt->execute([$orderId]);
    $current = $checkStmt->fetch();
    if ($current && $current['is_locked'] && in_array($current['status'], ['Delivered', 'Completed'])) {
        flash('error', 'Order sudah di-lock dan tidak bisa diubah');
        redirect('/admin/bookings.php');
    }
    
    $db->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$newStatus, $orderId]);
    
    // If completed, add loyalty stamp
    if ($newStatus === 'Completed') {
        $orderStmt = $db->prepare("SELECT user_id FROM orders WHERE id = ?");
        $orderStmt->execute([$orderId]);
        $order = $orderStmt->fetch();
        if ($order) {
            $db->prepare("UPDATE users SET loyalty_stamp = loyalty_stamp + 1 WHERE id = ?")->execute([$order['user_id']]);
        }
    }
    
    // Update delivery status
    if ($newStatus === 'Picked Up') {
        $db->prepare("UPDATE deliveries SET status = 'Picked Up', pickup_time = NOW() WHERE order_id = ?")->execute([$orderId]);
    } elseif ($newStatus === 'Delivering') {
        $db->prepare("UPDATE deliveries SET status = 'Out For Delivery' WHERE order_id = ?")->execute([$orderId]);
    } elseif ($newStatus === 'Completed') {
        $db->prepare("UPDATE deliveries SET status = 'Delivered', delivery_time = NOW() WHERE order_id = ?")->execute([$orderId]);
    }
    
    flash('success', 'Status order #' . $orderId . ' berhasil diupdate');
    redirect('/admin/bookings.php');
}

// Handle delete order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order'])) {
    $orderId = intval($_POST['order_id']);
    $db->prepare("DELETE FROM deliveries WHERE order_id = ?")->execute([$orderId]);
    $db->prepare("DELETE FROM orders WHERE id = ?")->execute([$orderId]);
    flash('success', 'Order #' . $orderId . ' berhasil dihapus');
    redirect('/admin/bookings.php');
}

// Handle payment status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_payment_status'])) {
    $orderId = intval($_POST['order_id']);
    $newStatus = sanitize($_POST['payment_status']);
    
    $db->prepare("UPDATE orders SET payment_status = ? WHERE id = ?")->execute([$newStatus, $orderId]);
    flash('success', 'Payment status order #' . $orderId . ' berhasil diupdate');
    redirect('/admin/bookings.php');
}

// Handle courier assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_courier'])) {
    $orderId = intval($_POST['order_id']);
    $courierId = intval($_POST['courier_id']);
    
    // Get courier name
    $cStmt = $db->prepare("SELECT name FROM users WHERE id = ?");
    $cStmt->execute([$courierId]);
    $courier = $cStmt->fetch();
    
    if ($courier) {
        $db->prepare("UPDATE deliveries SET courier_id = ?, courier = ? WHERE order_id = ?")->execute([$courierId, $courier['name'], $orderId]);
        flash('success', 'Courier berhasil di-assign');
    } else {
        flash('error', 'Kurir tidak ditemukan');
    }
    redirect('/admin/bookings.php');
}

// Handle lock order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lock_order'])) {
    $orderId = intval($_POST['order_id']);
    $lock = intval($_POST['lock']);
    $db->prepare("UPDATE orders SET is_locked = ? WHERE id = ?")->execute([$lock, $orderId]);
    flash('success', $lock ? 'Order berhasil di-lock' : 'Order di-unlock');
    redirect('/admin/bookings.php');
}

// Filters
$statusFilter = $_GET['status'] ?? '';
$where = [];
$params = [];
if ($statusFilter) {
    $where[] = "o.status = ?";
    $params[] = $statusFilter;
}
$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$orders = $db->prepare("SELECT o.*, s.name as service_name, u.name as customer_name, u.phone as customer_phone, d.courier, d.courier_id, d.status as delivery_status FROM orders o JOIN services s ON o.service_id = s.id JOIN users u ON o.user_id = u.id LEFT JOIN deliveries d ON o.id = d.order_id $whereClause ORDER BY o.created_at DESC");
$orders->execute($params);
$orders = $orders->fetchAll();

$couriers = $db->query("SELECT id, name FROM users WHERE role = 'courier' AND is_active = 1")->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<!-- Filters -->
<div class="admin-filters">
    <select class="form-control" onchange="window.location.href='?status='+this.value">
        <option value="">All Status</option>
        <?php foreach (['Pending Pickup','Picked Up','Cleaning','Finished','Delivering','Completed'] as $s): ?>
        <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3>All Bookings (<?= count($orders) ?>)</h3>
    </div>
    <div style="overflow-x: auto;">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Pickup</th>
                <th>Status</th>
                <th>Lock</th>
                <th>Courier</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><strong>#<?= $order['id'] ?></strong></td>
                <td>
                    <?= sanitize($order['customer_name']) ?>
                    <br><small style="color: var(--text-muted);"><?= sanitize($order['customer_phone']) ?></small>
                </td>
                <td><?= sanitize($order['service_name']) ?></td>
                <td><?= $order['qty'] ?></td>
                <td><?= formatRupiah($order['total_price']) ?></td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="update_payment_status" value="1">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <?php
                            $pClass = '';
                            if ($order['payment_status'] === 'Paid') $pClass = 'select-success';
                            elseif ($order['payment_status'] === 'Pending') $pClass = 'select-warning';
                            elseif ($order['payment_status'] === 'Cancelled') $pClass = 'select-error';
                        ?>
                        <select name="payment_status" class="status-select <?= $pClass ?>" onchange="this.form.submit()" style="max-width: 110px;">
                            <option value="Pending" <?= $order['payment_status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="Paid" <?= $order['payment_status'] === 'Paid' ? 'selected' : '' ?>>Paid</option>
                            <option value="Cancelled" <?= $order['payment_status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                        <div style="margin-top: 4px;">
                            <?php if ($order['payment_method'] === 'COD'): ?>
                                <span class="badge badge-secondary" style="font-size: 0.65rem;">COD</span>
                            <?php else: ?>
                                <span class="badge badge-primary" style="font-size: 0.65rem;">Online</span>
                            <?php endif; ?>
                        </div>
                    </form>
                </td>
                <td>
                    <?= formatDate($order['pickup_date']) ?>
                    <br><small style="color: var(--text-muted);"><?= sanitize($order['pickup_hour']) ?></small>
                </td>
                <td>
                    <?php
                        $isStatusLocked = $order['is_locked'] && in_array($order['status'], ['Delivered', 'Completed']);
                    ?>
                    <?php if ($isStatusLocked): ?>
                        <span class="badge badge-completed"><i class="fas fa-lock"></i> <?= $order['status'] ?></span>
                    <?php else: ?>
                    <form method="POST" style="display: inline;" class="status-form">
                        <input type="hidden" name="update_status" value="1">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <?php
                            $sClass = '';
                            if ($order['status'] === 'Completed' || $order['status'] === 'Finished') $sClass = 'select-success';
                            elseif ($order['status'] === 'Pending Pickup') $sClass = 'select-warning';
                            elseif ($order['status'] === 'Delivering' || $order['status'] === 'Picked Up' || $order['status'] === 'Cleaning') $sClass = 'select-info';
                        ?>
                        <select name="status" class="status-select <?= $sClass ?>" onchange="confirmStatusChange(this)" style="max-width: 140px;" data-original="<?= $order['status'] ?>">
                            <?php foreach (['Pending Pickup','Picked Up','Cleaning','Finished','Delivering','Completed'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    <?php endif; ?>
                </td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="lock_order" value="1">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <input type="hidden" name="lock" value="<?= $order['is_locked'] ? 0 : 1 ?>">
                        <?php if ($order['payment_status'] === 'Paid'): ?>
                            <button type="submit" class="btn <?= $order['is_locked'] ? 'btn-success' : 'btn-outline' ?>" style="padding: 4px 8px; font-size: 0.7rem;">
                                <i class="fas <?= $order['is_locked'] ? 'fa-lock' : 'fa-lock-open' ?>"></i> 
                                <?= $order['is_locked'] ? 'Locked' : 'Lock' ?>
                            </button>
                        <?php else: ?>
                            <span class="badge badge-secondary" title="Must be Paid to Lock" style="cursor: help;">
                                <i class="fas fa-lock-open"></i> Unlock
                            </span>
                        <?php endif; ?>
                    </form>
                </td>
                <td>
                    <?php if ($order['courier']): ?>
                        <span class="badge badge-info"><?= sanitize($order['courier']) ?></span>
                    <?php elseif ($order['is_locked'] && $order['payment_status'] === 'Paid'): ?>
                        <form method="POST" class="courier-assign-form">
                            <input type="hidden" name="assign_courier" value="1">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <select name="courier_id" class="form-control" style="max-width: 120px; font-size: 0.75rem; height: 30px; padding: 0 5px;" required>
                                <option value="">Pilih Kurir</option>
                                <?php foreach ($couriers as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= sanitize($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Assign</button>
                        </form>
                    <?php else: ?>
                        <span style="color: var(--text-muted); font-size: 0.75rem;">Wait for Lock</span>
                    <?php endif; ?>
                </td>
                <td class="actions">
                    <button type="button" class="btn-icon" data-modal="viewModal<?= $order['id'] ?>" title="Detail">
                        <i class="fas fa-eye"></i>
                    </button>
                    <?php if ($order['payment_status'] === 'Cancelled'): ?>
                    <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus order #<?= $order['id'] ?>? Data tidak bisa dikembalikan.')">
                        <input type="hidden" name="delete_order" value="1">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <button type="submit" class="btn-icon" style="color: var(--danger);" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
            <tr><td colspan="9" style="text-align: center; padding: 30px; color: var(--text-muted);">No bookings found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php foreach ($orders as $order): ?>
<!-- View Modal -->
<div class="modal-overlay" id="viewModal<?= $order['id'] ?>" style="text-align: left;">
    <div class="modal" style="max-width: 500px;">
        <div class="modal-header">
            <h3>Order Details #<?= $order['id'] ?></h3>
            <button type="button" class="modal-close">&times;</button>
        </div>
        <div style="padding: 10px 0;">
            <div style="margin-bottom: 15px;">
                <strong style="color: var(--text-muted); font-size: 0.85rem;">Brand Sepatu:</strong>
                <div><?= sanitize($order['shoe_brand']) ?: '-' ?></div>
            </div>
            <div style="margin-bottom: 15px;">
                <strong style="color: var(--text-muted); font-size: 0.85rem;">Alamat Pickup:</strong>
                <div><?= sanitize($order['pickup_address']) ?></div>
            </div>
            <div style="margin-bottom: 15px;">
                <strong style="color: var(--text-muted); font-size: 0.85rem;">Catatan:</strong>
                <div><?= sanitize($order['notes']) ?: '-' ?></div>
            </div>
            <?php if ($order['discount_amount'] > 0): ?>
            <div style="margin-bottom: 15px;">
                <strong style="color: var(--text-muted); font-size: 0.85rem;">Promo Discount:</strong>
                <div style="color: var(--success);">- <?= formatRupiah($order['discount_amount']) ?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
function confirmStatusChange(select) {
    const original = select.dataset.original;
    const newVal = select.value;
    if (confirm('Ubah status dari "' + original + '" ke "' + newVal + '"?')) {
        select.closest('form').submit();
    } else {
        select.value = original;
    }
}
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
