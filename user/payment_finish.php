<?php
$pageTitle = 'Payment Status';
require_once __DIR__ . '/../config/app.php';
requireLogin();

// The user is redirected back here from Midtrans
$orderIdRaw = $_GET['order_id'] ?? '';
$statusCode = $_GET['status_code'] ?? '';
$transactionStatus = $_GET['transaction_status'] ?? '';

// You can verify the status directly via API here if needed, but the webhook 
// usually handles the database update in the background.

require_once __DIR__ . '/../includes/header.php';
?>

<section class="user-page">
    <div class="container" style="max-width: 600px; text-align: center; padding-top: 60px; padding-bottom: 60px;">
        
        <?php if ($transactionStatus === 'settlement' || $transactionStatus === 'capture' || $statusCode == '200'): ?>
            <!-- Success Status -->
            <div style="background: rgba(34, 197, 94, 0.1); width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; color: var(--success); font-size: 36px; border: 2px solid rgba(34, 197, 94, 0.2);">
                <i class="fas fa-check"></i>
            </div>
            <h1 style="font-family: var(--font-heading); font-size: 2rem; margin-bottom: 16px;">Payment Successful!</h1>
            <p style="color: var(--text-muted); margin-bottom: 32px; font-size: 1.1rem;">
                Terima kasih, pembayaran Anda untuk order <strong><?= sanitize($orderIdRaw) ?></strong> telah kami terima. Kurir kami akan segera melakukan pickup sesuai jadwal.
            </p>
        
        <?php elseif ($transactionStatus === 'pending' || $statusCode == '201'): ?>
            <!-- Pending Status -->
            <div style="background: rgba(234, 179, 8, 0.1); width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; color: var(--warning); font-size: 36px; border: 2px solid rgba(234, 179, 8, 0.2);">
                <i class="fas fa-clock"></i>
            </div>
            <h1 style="font-family: var(--font-heading); font-size: 2rem; margin-bottom: 16px;">Payment Pending</h1>
            <p style="color: var(--text-muted); margin-bottom: 32px; font-size: 1.1rem;">
                Silakan selesaikan pembayaran Anda sesuai dengan metode yang dipilih untuk order <strong><?= sanitize($orderIdRaw) ?></strong>.
            </p>

        <?php else: ?>
            <!-- Failed or Cancelled -->
            <div style="background: rgba(239, 68, 68, 0.1); width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; color: var(--error); font-size: 36px; border: 2px solid rgba(239, 68, 68, 0.2);">
                <i class="fas fa-times"></i>
            </div>
            <h1 style="font-family: var(--font-heading); font-size: 2rem; margin-bottom: 16px;">Payment Failed / Cancelled</h1>
            <p style="color: var(--text-muted); margin-bottom: 32px; font-size: 1.1rem;">
                Pembayaran Anda untuk order <strong><?= sanitize($orderIdRaw) ?></strong> gagal atau dibatalkan. Silakan cek detail transaksi atau pilih metode pembayaran lain.
            </p>
        <?php endif; ?>

        <div style="display: flex; gap: 16px; justify-content: center;">
            <a href="<?= url('/user/orders.php') ?>" class="btn btn-primary" style="padding: 12px 24px;">
                <i class="fas fa-list-alt"></i> Lihat Pesanan Saya
            </a>
            <a href="<?= url('/user/dashboard.php') ?>" class="btn btn-outline" style="padding: 12px 24px;">
                <i class="fas fa-home"></i> Kembali ke Dashboard
            </a>
        </div>
        
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
