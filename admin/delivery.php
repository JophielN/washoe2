<?php
$pageTitle = 'Delivery Management';
require_once __DIR__ . '/../config/app.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_delivery'])) {
    $deliveryId = intval($_POST['delivery_id']);
    $status = sanitize($_POST['status']);
    
    $updates = "status = ?";
    $params = [$status];
    
    if ($status === 'Picked Up') {
        $updates .= ", pickup_time = NOW()";
    } elseif ($status === 'Delivered') {
        $updates .= ", delivery_time = NOW()";
    }
    
    $params[] = $deliveryId;
    $db->prepare("UPDATE deliveries SET $updates WHERE id = ?")->execute($params);
    
    flash('success', 'Delivery status berhasil diupdate');
    redirect('/admin/delivery.php');
}

$deliveries = $db->query("
    SELECT d.*, o.pickup_address, o.pickup_date, o.pickup_hour, o.status as order_status,
           u.name as customer_name, u.address as delivery_address, u.phone as customer_phone,
           s.name as service_name
    FROM deliveries d
    JOIN orders o ON d.order_id = o.id
    JOIN users u ON o.user_id = u.id
    JOIN services s ON o.service_id = s.id
    ORDER BY o.pickup_date DESC
")->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3>Delivery Schedule</h3>
    </div>
    <div style="overflow-x: auto;">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Courier</th>
                <th>Pickup Address</th>
                <th>Pickup Date</th>
                <th>Delivery Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($deliveries as $d): ?>
            <tr>
                <td><strong>#<?= $d['order_id'] ?></strong></td>
                <td>
                    <?= sanitize($d['customer_name']) ?>
                    <br><small style="color: var(--text-muted);"><?= sanitize($d['customer_phone']) ?></small>
                </td>
                <td><?= sanitize($d['service_name']) ?></td>
                <td>
                    <?= $d['courier'] ? sanitize($d['courier']) : '<span style="color: var(--text-muted);">Unassigned</span>' ?>
                </td>
                <td style="max-width: 200px;"><small><?= sanitize($d['pickup_address']) ?></small></td>
                <td>
                    <?= formatDate($d['pickup_date']) ?>
                    <br><small style="color: var(--text-muted);"><?= sanitize($d['pickup_hour']) ?></small>
                </td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="update_delivery" value="1">
                        <input type="hidden" name="delivery_id" value="<?= $d['id'] ?>">
                        <select name="status" class="status-select" onchange="this.form.submit()">
                            <?php foreach (['Pickup Scheduled','Picked Up','Out For Delivery','Delivered'] as $s): ?>
                            <option value="<?= $s ?>" <?= $d['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    <?php if (!empty($d['proof_image'])): ?>
                        <div style="margin-top: 8px;">
                            <a href="<?= asset('deliveries/' . $d['proof_image']) ?>" target="_blank" style="font-size: 0.75rem; color: var(--blue-primary);">
                                <i class="fas fa-image"></i> View Proof
                            </a>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($deliveries)): ?>
            <tr><td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">No deliveries</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
