<?php
$pageTitle = 'Promo';
$pageDesc = 'Promo dan diskon terbaru dari Washoe untuk layanan cuci sepatu.';
require_once 'config/app.php';

$db = getDB();
$promos = $db->query("SELECT * FROM promos WHERE is_active = 1 ORDER BY created_at DESC")->fetchAll();

require_once 'includes/header.php';
?>

<section class="section user-page">
    <div class="container">
        <div class="section-header fade-in">
            <span class="section-subtitle"><i class="fas fa-tags"></i> Promotions</span>
            <h2 class="section-title">Promo Terbaru</h2>
            <p class="section-desc">Jangan lewatkan penawaran spesial dari Washoe!</p>
        </div>
        
        <?php if (empty($promos)): ?>
        <div class="empty-state fade-in">
            <i class="fas fa-tags"></i>
            <h3>Belum Ada Promo</h3>
            <p>Promo baru akan segera hadir. Stay tuned!</p>
        </div>
        <?php else: ?>
        <div class="promo-grid">
            <?php foreach ($promos as $promo): ?>
            <div class="card promo-card fade-in">
                <?php if ($promo['discount'] > 0): ?>
                <div class="promo-discount">
                    <?= $promo['discount_type'] == 'percentage' ? intval($promo['discount']) . '%' : formatRupiah($promo['discount']) ?>
                </div>
                <?php endif; ?>
                <h3><?= sanitize($promo['title']) ?></h3>
                <p><?= sanitize($promo['description']) ?></p>
                <div class="promo-period">
                    <i class="fas fa-calendar"></i>
                    <?= formatDate($promo['start_date']) ?> - <?= formatDate($promo['end_date']) ?>
                </div>
                <?php
                $isExpired = strtotime($promo['end_date']) < time();
                $daysLeft = ceil((strtotime($promo['end_date']) - time()) / 86400);
                ?>
                <?php if (!$isExpired && $daysLeft <= 7): ?>
                <div style="margin-top: 12px;">
                    <span class="badge badge-warning"><i class="fas fa-clock"></i> <?= $daysLeft ?> hari lagi</span>
                </div>
                <?php elseif ($isExpired): ?>
                <div style="margin-top: 12px;">
                    <span class="badge badge-secondary">Expired</span>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
