<?php
$pageTitle = 'Write Review';
require_once __DIR__ . '/../config/app.php';
requireLogin();

$db = getDB();
$orderId = intval($_GET['order_id'] ?? 0);
$userId = $_SESSION['user_id'];

// Verify order belongs to user and is completed
$order = $db->prepare("SELECT o.*, s.name as service_name FROM orders o JOIN services s ON o.service_id = s.id WHERE o.id = ? AND o.user_id = ? AND o.status = 'Completed'");
$order->execute([$orderId, $userId]);
$order = $order->fetch();

if (!$order) {
    flash('error', 'Order tidak ditemukan atau belum selesai');
    redirect('/user/orders.php');
}

// Check if already reviewed
$existing = $db->prepare("SELECT id FROM reviews WHERE order_id = ?");
$existing->execute([$orderId]);
if ($existing->fetch()) {
    flash('error', 'Kamu sudah memberikan review untuk order ini');
    redirect('/user/order_detail.php?id=' . $orderId);
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = intval($_POST['rating'] ?? 0);
    $comment = sanitize($_POST['comment'] ?? '');
    $photo = null;

    if ($rating < 1 || $rating > 5) $errors[] = 'Rating wajib dipilih (1-5)';
    if (empty($comment)) $errors[] = 'Komentar wajib diisi';

    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $photo = uploadImage($_FILES['photo'], 'reviews');
        if (!$photo) $errors[] = 'Format foto tidak valid';
    }

    if (empty($errors)) {
        $stmt = $db->prepare("INSERT INTO reviews (user_id, order_id, rating, comment, photo) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $orderId, $rating, $comment, $photo]);

        flash('success', 'Review berhasil dikirim! Terima kasih.');
        redirect('/user/order_detail.php?id=' . $orderId);
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="user-page">
    <div class="container" style="max-width: 600px;">
        <div class="page-header">
            <h1>Beri Review</h1>
            <p>Order #<?= $orderId ?> — <?= sanitize($order['service_name']) ?></p>
        </div>

        <?php if (!empty($errors)): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 12px; padding: 16px; margin-bottom: 24px;">
            <?php foreach ($errors as $err): ?>
            <p style="color: #f87171; font-size: 0.85rem;"><i class="fas fa-exclamation-circle"></i> <?= $err ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="card">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group" style="text-align: center;">
                    <label style="font-size: 1rem; margin-bottom: 14px;">Berapa rating kamu?</label>
                    <div class="star-rating">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="rating" value="<?= $i ?>" id="star<?= $i ?>">
                        <label for="star<?= $i ?>" title="<?= $i ?> star"><i class="fas fa-star"></i></label>
                        <?php endfor; ?>
                    </div>
                    <p id="ratingText" style="color: var(--text-muted); font-size: 0.85rem; margin-top: 8px;"></p>
                </div>

                <div class="form-group">
                    <label>Komentar</label>
                    <textarea name="comment" class="form-control" placeholder="Ceritakan pengalamanmu menggunakan layanan Washoe..." rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label>Foto Sepatu (Opsional)</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg"><i class="fas fa-paper-plane"></i> Kirim Review</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
