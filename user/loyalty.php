<?php
$pageTitle = 'Loyalty Stamp';
require_once __DIR__ . '/../config/app.php';
requireLogin();

$db = getDB();
$user = currentUser();

// Get completed orders
$completedOrders = $db->prepare("SELECT o.*, s.name as service_name FROM orders o JOIN services s ON o.service_id = s.id WHERE o.user_id = ? AND o.status = 'Completed' ORDER BY o.created_at DESC");
$completedOrders->execute([$_SESSION['user_id']]);
$completedOrders = $completedOrders->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="user-page">
    <div class="container" style="max-width: 700px;">
        <div class="page-header" style="text-align: center;">
            <h1>Loyalty Stamp</h1>
            <p>Kumpulkan stamp dan dapatkan Free Clean!</p>
        </div>

        <!-- Stamp Card -->
        <div class="card" style="text-align: center; padding: 40px;">
            <div style="max-width: 350px; margin: 0 auto;">
                <div class="stamp-grid" style="max-width: 100%; grid-template-columns: repeat(5, 1fr); gap: 14px; margin-bottom: 24px;">
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                    <div class="stamp <?= $i <= $user['loyalty_stamp'] ? 'earned' : 'empty' ?>" style="width: 55px; height: 55px; font-size: 1.4rem;">
                        <i class="fas fa-star"></i>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <h2 style="font-family: var(--font-heading); font-size: 2rem; font-weight: 800; margin-bottom: 8px;">
                <span style="color: var(--blue-primary);"><?= $user['loyalty_stamp'] ?></span> / 10
            </h2>
            <p style="color: var(--text-muted); font-size: 0.95rem;">
                <?php if ($user['loyalty_stamp'] >= 10): ?>
                    🎉 Selamat! Kamu berhak mendapatkan <strong style="color: var(--success);">Free Clean</strong>!
                <?php else: ?>
                    <?= 10 - $user['loyalty_stamp'] ?> stamp lagi untuk mendapatkan Free Clean
                <?php endif; ?>
            </p>

            <div style="margin-top: 24px; padding: 20px; background: var(--bg-dark); border-radius: 12px;">
                <h4 style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 10px;">How It Works</h4>
                <div style="display: flex; justify-content: center; gap: 40px; font-size: 0.85rem; color: var(--text-secondary);">
                    <div><i class="fas fa-shopping-bag" style="color: var(--blue-primary); margin-right: 6px;"></i> 1 Order = 1 Stamp</div>
                    <div><i class="fas fa-gift" style="color: var(--success); margin-right: 6px;"></i> 10 Stamps = Free Clean</div>
                </div>
            </div>
        </div>

        <!-- Stamp History -->
        <?php if (!empty($completedOrders)): ?>
        <div class="card" style="margin-top: 24px;">
            <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 20px;">Stamp History</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Stamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($completedOrders as $o): ?>
                        <tr>
                            <td><strong>#<?= $o['id'] ?></strong></td>
                            <td><?= sanitize($o['service_name']) ?></td>
                            <td><?= formatDate($o['created_at']) ?></td>
                            <td><span style="color: #fbbf24;"><i class="fas fa-star"></i> +1</span></td>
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
