<?php
$pageTitle = 'Order Detail';
require_once __DIR__ . '/../config/app.php';
requireLogin();

$db = getDB();
$orderId = intval($_GET['id'] ?? 0);
$userId = $_SESSION['user_id'];

$order = $db->prepare("SELECT o.*, s.name as service_name, s.duration FROM orders o JOIN services s ON o.service_id = s.id WHERE o.id = ? AND o.user_id = ?");
$order->execute([$orderId, $userId]);
$order = $order->fetch();

if (!$order) {
    flash('error', 'Order tidak ditemukan');
    redirect('/user/orders.php');
}

// Get delivery info
$delivery = $db->prepare("SELECT * FROM deliveries WHERE order_id = ?");
$delivery->execute([$orderId]);
$delivery = $delivery->fetch();

// Get review
$review = $db->prepare("SELECT * FROM reviews WHERE order_id = ?");
$review->execute([$orderId]);
$review = $review->fetch();

$statuses = ['Pending Pickup', 'Picked Up', 'Cleaning', 'Finished', 'Delivering', 'Completed'];
$currentIndex = array_search($order['status'], $statuses);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="user-page">
    <div class="container">
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h1>Order #<?= $order['id'] ?></h1>
                <p>Detail pesanan dan status pengerjaan</p>
            </div>
            <a href="<?= url('/user/orders.php') ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
        </div>

        <!-- Status Timeline -->
        <div class="card" style="margin-bottom: 24px;">
            <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 20px;">Order Status</h3>
            <div class="status-timeline">
                <?php foreach ($statuses as $i => $status): ?>
                <div class="status-step <?= $i < $currentIndex ? 'completed' : ($i == $currentIndex ? 'active' : '') ?>">
                    <div class="status-dot">
                        <?php if ($i < $currentIndex): ?>
                            <i class="fas fa-check"></i>
                        <?php elseif ($i == $currentIndex): ?>
                            <i class="fas <?= getStatusIcon($status) ?>"></i>
                        <?php else: ?>
                            <i class="fas <?= getStatusIcon($status) ?>"></i>
                        <?php endif; ?>
                    </div>
                    <span class="status-label"><?= $status ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <!-- Order Info -->
            <div class="card">
                <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 20px;">Order Information</h3>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Service</span>
                    <span><?= sanitize($order['service_name']) ?></span>
                </div>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Quantity</span>
                    <span><?= $order['qty'] ?> pair</span>
                </div>
                <?php if ($order['shoe_brand']): ?>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Brand</span>
                    <span><?= sanitize($order['shoe_brand']) ?></span>
                </div>
                <?php endif; ?>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Estimasi</span>
                    <span><?= sanitize($order['duration']) ?></span>
                </div>
                
                <?php if ($order['discount_amount'] > 0): ?>
                <div class="summary-row" style="color: var(--success);">
                    <span>Discount</span>
                    <span>-<?= formatRupiah($order['discount_amount']) ?></span>
                </div>
                <?php endif; ?>

                <div class="summary-row">
                    <span style="font-weight: 700;">Total</span>
                    <span class="summary-total"><?= formatRupiah($order['total_price']) ?></span>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="card" style="margin-bottom: 24px;">
                <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 20px;">Payment Details</h3>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Method</span>
                    <span><?= sanitize($order['payment_method']) ?></span>
                </div>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Status</span>
                    <span>
                        <?php if ($order['payment_status'] === 'Paid'): ?>
                            <span class="badge badge-success"><i class="fas fa-check-circle"></i> Paid</span>
                        <?php elseif ($order['payment_status'] === 'Failed' || $order['payment_status'] === 'Cancelled'): ?>
                            <span class="badge badge-error"><i class="fas fa-times-circle"></i> <?= $order['payment_status'] ?></span>
                        <?php else: ?>
                            <span class="badge badge-warning"><i class="fas fa-clock"></i> Pending</span>
                        <?php endif; ?>
                    </span>
                </div>
            </div>

            <!-- Pickup Info -->
            <div class="card">
                <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 20px;">Pickup Details</h3>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Address</span>
                    <span style="text-align: right; max-width: 60%;"><?= sanitize($order['pickup_address']) ?></span>
                </div>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Date</span>
                    <span><?= formatDate($order['pickup_date']) ?></span>
                </div>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Time</span>
                    <span><?= sanitize($order['pickup_hour']) ?></span>
                </div>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Order Date</span>
                    <span><?= formatDateTime($order['created_at']) ?></span>
                </div>
                <?php if ($delivery && $delivery['courier']): ?>
                <div class="summary-row">
                    <span style="color: var(--text-muted);">Courier</span>
                    <span><?= sanitize($delivery['courier']) ?></span>
                </div>
                <?php endif; ?>
                <?php if ($order['notes']): ?>
                <div style="margin-top: 14px; padding: 12px; background: var(--bg-dark); border-radius: 10px;">
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 4px;">Notes:</p>
                    <p style="font-size: 0.85rem; color: var(--text-secondary);"><?= sanitize($order['notes']) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($order['status'] === 'Completed' && !$review): ?>
        <div class="card" style="margin-top: 24px; text-align: center;">
            <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 12px;">Bagaimana hasilnya?</h3>
            <p style="color: var(--text-muted); margin-bottom: 20px;">Berikan review untuk pesanan ini</p>
            <a href="<?= url('/user/review.php?order_id=' . $order['id']) ?>" class="btn btn-primary"><i class="fas fa-star"></i> Beri Review</a>
        </div>
        <?php endif; ?>

        <?php if ($review): ?>
        <div class="card" style="margin-top: 24px;">
            <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 16px;">Your Review</h3>
            <div class="stars-display" style="margin-bottom: 10px;">
                <?php for ($s = 0; $s < 5; $s++): ?>
                <i class="fas fa-star" style="color: <?= $s < $review['rating'] ? '#fbbf24' : 'var(--text-muted)' ?>"></i>
                <?php endfor; ?>
            </div>
            <p style="color: var(--text-secondary); font-size: 0.95rem;">"<?= sanitize($review['comment']) ?>"</p>
            <p style="color: var(--text-muted); font-size: 0.8rem; margin-top: 8px;"><?= formatDateTime($review['created_at']) ?></p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
