<?php
$pageTitle = 'Reviews';
require_once __DIR__ . '/../config/app.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_review'])) {
    $db->prepare("DELETE FROM reviews WHERE id = ?")->execute([intval($_POST['review_id'])]);
    flash('success', 'Review berhasil dihapus');
    redirect('/admin/reviews.php');
}

$reviews = $db->query("
    SELECT r.*, u.name as customer_name, u.email as customer_email,
           s.name as service_name, o.id as order_id
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN orders o ON r.order_id = o.id
    JOIN services s ON o.service_id = s.id
    ORDER BY r.created_at DESC
")->fetchAll();

// Average rating
$avgRating = $db->query("SELECT COALESCE(AVG(rating), 0) FROM reviews")->fetchColumn();
$totalReviews = count($reviews);

require_once __DIR__ . '/../includes/admin_header.php';
?>

<!-- Stats -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-star"></i></div>
        <div class="stat-info">
            <h3><?= number_format($avgRating, 1) ?></h3>
            <p>Average Rating</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-comment"></i></div>
        <div class="stat-info">
            <h3><?= $totalReviews ?></h3>
            <p>Total Reviews</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-thumbs-up"></i></div>
        <div class="stat-info">
            <?php 
            $positiveCount = 0;
            foreach ($reviews as $r) if ($r['rating'] >= 4) $positiveCount++;
            ?>
            <h3><?= $totalReviews > 0 ? round($positiveCount / $totalReviews * 100) : 0 ?>%</h3>
            <p>Positive</p>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3>All Reviews</h3>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Order</th>
                <th>Service</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reviews as $r): ?>
            <tr>
                <td>
                    <strong><?= sanitize($r['customer_name']) ?></strong>
                    <br><small style="color: var(--text-muted);"><?= sanitize($r['customer_email']) ?></small>
                </td>
                <td>#<?= $r['order_id'] ?></td>
                <td><?= sanitize($r['service_name']) ?></td>
                <td>
                    <div class="stars-display">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                        <i class="fas fa-star" style="color: <?= $i < $r['rating'] ? '#fbbf24' : 'var(--text-muted)' ?>; font-size: 0.75rem;"></i>
                        <?php endfor; ?>
                    </div>
                </td>
                <td style="max-width: 250px;"><small><?= sanitize($r['comment']) ?></small></td>
                <td><small><?= formatDate($r['created_at']) ?></small></td>
                <td class="actions">
                    <form method="POST" style="display: inline;" onsubmit="return confirm('Hapus review ini?')">
                        <input type="hidden" name="delete_review" value="1">
                        <input type="hidden" name="review_id" value="<?= $r['id'] ?>">
                        <button type="submit" class="btn-delete"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($reviews)): ?>
            <tr><td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">No reviews yet</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
