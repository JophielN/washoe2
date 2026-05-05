<?php
$pageTitle = 'My Orders';
require_once __DIR__ . '/../config/app.php';
requireLogin();

$db = getDB();
$userId = $_SESSION['user_id'];

$orders = $db->prepare("SELECT o.*, s.name as service_name FROM orders o JOIN services s ON o.service_id = s.id WHERE o.user_id = ? ORDER BY o.created_at DESC");
$orders->execute([$userId]);
$orders = $orders->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="user-page">
    <div class="container">
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h1>My Orders</h1>
                <p>Riwayat dan status pesanan kamu</p>
            </div>
            <a href="<?= url('/user/booking.php') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> New Order</a>
        </div>

        <?php if (empty($orders)): ?>
        <div class="card">
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>Belum Ada Order</h3>
                <p>Mulai pesan layanan cuci sepatu pertamamu!</p>
                <a href="<?= url('/user/booking.php') ?>" class="btn btn-primary">Book Now</a>
            </div>
        </div>
        <?php else: ?>
        <div class="card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Service</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Pickup Date</th>
                            <th>Order Status</th>
                            <th>Payment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td><?= sanitize($order['service_name']) ?></td>
                            <td><?= $order['qty'] ?> pair</td>
                            <td><?= formatRupiah($order['total_price']) ?></td>
                            <td><?= formatDate($order['pickup_date']) ?></td>
                            <td><span class="badge <?= getStatusBadgeClass($order['status']) ?>"><?= $order['status'] ?></span></td>
                            <td>
                                <?php if ($order['payment_status'] === 'Paid'): ?>
                                    <span style="color: var(--success); font-size: 0.85rem;"><i class="fas fa-check-circle"></i> Paid</span>
                                <?php elseif ($order['payment_method'] === 'COD'): ?>
                                    <span style="color: var(--text-muted); font-size: 0.85rem;">COD</span>
                                <?php else: ?>
                                    <span style="color: var(--warning); font-size: 0.85rem;"><i class="fas fa-clock"></i> Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= url('/user/order_detail.php?id=' . $order['id']) ?>" class="btn btn-icon" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if ($order['status'] === 'Completed'): ?>
                                    <?php
                                    $hasReview = $db->prepare("SELECT id FROM reviews WHERE order_id = ?");
                                    $hasReview->execute([$order['id']]);
                                    if (!$hasReview->fetch()):
                                    ?>
                                    <a href="<?= url('/user/review.php?order_id=' . $order['id']) ?>" class="btn btn-icon" title="Review" style="color: #fbbf24; border-color: #fbbf24;">
                                        <i class="fas fa-star"></i>
                                    </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
