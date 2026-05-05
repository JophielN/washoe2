<?php
$pageTitle = 'Courier Dashboard';
require_once __DIR__ . '/../config/app.php';
requireCourier();

$db = getDB();
$courier = currentUser();

// Fetch assigned deliveries
$deliveries = $db->prepare("
    SELECT d.*, o.id as order_id, o.shoe_brand, o.pickup_address, o.pickup_date, o.pickup_hour,
           u.name as customer_name, u.phone as customer_phone, u.address as customer_address,
           s.name as service_name
    FROM deliveries d
    JOIN orders o ON d.order_id = o.id
    JOIN users u ON o.user_id = u.id
    JOIN services s ON o.service_id = s.id
    WHERE d.courier_id = ?
    ORDER BY d.status DESC, o.created_at DESC
");
$deliveries->execute([$courier['id']]);
$deliveries = $deliveries->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="user-page">
    <div class="container">
        <div class="page-header">
            <h1>Halo, <?= sanitize($courier['name']) ?></h1>
            <p>Kelola kiriman yang ditugaskan ke kamu</p>
        </div>

        <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 24px;">
            <?php foreach ($deliveries as $d): ?>
            <div class="card">
                <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                    <span class="badge badge-primary">Order #<?= $d['order_id'] ?></span>
                    <span class="badge <?= getStatusBadgeClass($d['status']) ?>"><?= $d['status'] ?></span>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: 1.1rem; margin-bottom: 8px;"><?= sanitize($d['customer_name']) ?></h3>
                    <p style="font-size: 0.9rem; color: var(--text-secondary);">
                        <i class="fas fa-map-marker-alt"></i> <?= sanitize($d['customer_address']) ?><br>
                        <i class="fas fa-phone"></i> <?= sanitize($d['customer_phone']) ?>
                    </p>
                </div>

                <div style="background: var(--bg-dark); padding: 12px; border-radius: 10px; margin-bottom: 24px;">
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Layanan:</div>
                    <div style="font-weight: 600; font-size: 0.95rem;"><?= sanitize($d['service_name']) ?></div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 8px;">Sepatu:</div>
                    <div style="font-weight: 600; font-size: 0.95rem;"><?= sanitize($d['shoe_brand']) ?: '-' ?></div>
                </div>

                <?php if ($d['status'] !== 'Delivered'): ?>
                <form action="<?= url('/api/courier_update.php') ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="delivery_id" value="<?= $d['id'] ?>">
                    
                    <?php if ($d['status'] === 'Pickup Scheduled'): ?>
                        <button type="submit" name="status" value="Picked Up" class="btn btn-primary btn-block">Confirm Picked Up</button>
                    <?php elseif ($d['status'] === 'Picked Up'): ?>
                        <button type="submit" name="status" value="Out For Delivery" class="btn btn-info btn-block">Start Delivering</button>
                    <?php elseif ($d['status'] === 'Out For Delivery'): ?>
                        <div class="form-group">
                            <label>Upload Bukti (Foto Sampai)</label>
                            <input type="file" name="proof" class="form-control" accept="image/*" required>
                        </div>
                        <button type="submit" name="status" value="Delivered" class="btn btn-success btn-block">Confirm Delivered</button>
                    <?php endif; ?>
                </form>
                <?php else: ?>
                    <div style="text-align: center; color: var(--success);">
                        <i class="fas fa-check-circle fa-2x"></i>
                        <p style="margin-top: 8px; font-weight: 600;">Sudah Sampai</p>
                    </div>
                    <?php if ($d['proof_image']): ?>
                        <a href="<?= asset('deliveries/' . $d['proof_image']) ?>" target="_blank" style="display: block; text-align: center; margin-top: 10px; font-size: 0.85rem; color: var(--blue-primary);">
                            <i class="fas fa-image"></i> Lihat Bukti
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            
            <?php if (empty($deliveries)): ?>
            <div class="card" style="grid-column: 1/-1; text-align: center; padding: 60px;">
                <i class="fas fa-truck-loading fa-3x" style="color: var(--text-muted); margin-bottom: 20px;"></i>
                <h3>Belum ada kiriman</h3>
                <p>Kiriman yang ditugaskan ke kamu akan muncul di sini.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
