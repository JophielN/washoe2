<?php
$pageTitle = 'Home';
$pageDesc = 'Washoe - Layanan jasa cuci sepatu profesional dengan pickup & delivery di Malang dan Batu.';
require_once 'config/app.php';

// Fetch services
$db = getDB();
$services = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY price ASC")->fetchAll();
$promos = $db->query("SELECT * FROM promos WHERE is_active = 1 AND end_date >= CURDATE() ORDER BY created_at DESC LIMIT 3")->fetchAll();
$reviews = $db->query("SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 3")->fetchAll();

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-sparkles"></i>
                Premium Shoe Cleaning Service
            </div>
            <h1>Sepatu Bersih,<br><span class="highlight">Pickup & Delivery</span></h1>
            <p>Layanan cuci sepatu profesional di Malang & Batu. Kami jemput sepatumu, bersihkan dengan teknik terbaik, dan antar kembali ke rumahmu.</p>
            <div class="hero-buttons">
                <?php if (isLoggedIn()): ?>
                    <a href="<?= url('/user/booking.php') ?>" class="btn btn-primary btn-lg"><i class="fas fa-calendar-check"></i> Order Now</a>
                <?php else: ?>
                    <a href="<?= url('/register.php') ?>" class="btn btn-primary btn-lg"><i class="fas fa-calendar-check"></i> Order Now</a>
                <?php endif; ?>
                <a href="<?= url('/services.php') ?>" class="btn btn-outline btn-lg"><i class="fas fa-eye"></i> Our Services</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <h3>500+</h3>
                    <p>Sepatu Dicuci</p>
                </div>
                <div class="hero-stat">
                    <h3>200+</h3>
                    <p>Happy Customer</p>
                </div>
                <div class="hero-stat">
                    <h3>4.9</h3>
                    <p>Rating</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section" id="services">
    <div class="container">
        <div class="section-header fade-in">
            <span class="section-subtitle"><i class="fas fa-spray-can-sparkles"></i> Our Services</span>
            <h2 class="section-title">Pilih Layanan Terbaik</h2>
            <p class="section-desc">Kami menyediakan berbagai layanan cuci sepatu profesional sesuai kebutuhanmu.</p>
        </div>
        <div class="services-grid">
            <?php foreach ($services as $i => $service): ?>
            <div class="card service-card fade-in <?= $i == 1 ? 'featured' : '' ?>">
                <div class="service-icon">
                    <?php
                    $icons = ['fa-spray-can', 'fa-spray-can-sparkles', 'fa-bolt'];
                    ?>
                    <i class="fas <?= $icons[$i] ?? 'fa-spray-can' ?>"></i>
                </div>
                <h3><?= sanitize($service['name']) ?></h3>
                <div class="service-price">
                    <span class="amount"><?= number_format($service['price']/1000, 0) ?>K</span>
                    <span class="unit">/ pair</span>
                </div>
                <span class="service-duration"><i class="fas fa-clock"></i> <?= sanitize($service['duration']) ?></span>
                <ul class="service-features">
                    <?php foreach (explode('|', $service['features']) as $feature): ?>
                    <li><i class="fas fa-check"></i> <?= sanitize($feature) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php if (isLoggedIn()): ?>
                    <a href="<?= url('/user/booking.php?service=' . $service['id']) ?>" class="btn btn-primary btn-block">Book Now</a>
                <?php else: ?>
                    <a href="<?= url('/register.php') ?>" class="btn btn-primary btn-block">Book Now</a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="section" style="background: var(--bg-primary);">
    <div class="container">
        <div class="section-header fade-in">
            <span class="section-subtitle"><i class="fas fa-route"></i> How It Works</span>
            <h2 class="section-title">4 Langkah Mudah</h2>
            <p class="section-desc">Proses cuci sepatu semudah ini. Kamu tinggal duduk manis di rumah!</p>
        </div>
        <div class="steps-grid">
            <div class="card step-card fade-in">
                <div class="step-number">1</div>
                <h4>Schedule a Pickup</h4>
                <p>Pilih layanan, isi form booking, dan jadwalkan waktu jemput sepatu.</p>
            </div>
            <div class="card step-card fade-in">
                <div class="step-number">2</div>
                <h4>We Clean Your Shoes</h4>
                <p>Tim profesional kami akan membersihkan sepatumu dengan produk premium.</p>
            </div>
            <div class="card step-card fade-in">
                <div class="step-number">3</div>
                <h4>Quality Check</h4>
                <p>Setiap sepatu melewati quality check untuk memastikan hasil terbaik.</p>
            </div>
            <div class="card step-card fade-in">
                <div class="step-number">4</div>
                <h4>Delivered to You</h4>
                <p>Sepatu bersih diantar kembali ke rumahmu. Siap dipakai!</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section">
    <div class="container">
        <div class="section-header fade-in">
            <span class="section-subtitle"><i class="fas fa-quote-left"></i> Testimonials</span>
            <h2 class="section-title">Kata Mereka</h2>
            <p class="section-desc">Apa kata pelanggan kami tentang layanan Washoe.</p>
        </div>
        <div class="testimonial-grid">
            <?php 
            $testimonials = [
                ['name' => 'Andi Pratama', 'text' => 'Sepatu Nike saya yang sudah kotor banget jadi kayak baru lagi! Pickup dan delivery-nya juga cepat. Recommended banget!', 'rating' => 5],
                ['name' => 'Sari Dewi', 'text' => 'Suka banget sama hasilnya. Wangi, bersih, dan proses cepat. Gak perlu ribet keluar rumah. Top!', 'rating' => 5],
                ['name' => 'Reza Mahendra', 'text' => 'Udah langganan Washoe dari lama. Harga terjangkau, hasil memuaskan. Loyalty stamp-nya juga keren!', 'rating' => 4]
            ];
            if (!empty($reviews)) {
                $testimonials = [];
                foreach ($reviews as $r) {
                    $testimonials[] = ['name' => $r['name'], 'text' => $r['comment'], 'rating' => $r['rating']];
                }
            }
            foreach ($testimonials as $t): ?>
            <div class="card testimonial-card fade-in">
                <div class="testimonial-stars">
                    <?php for ($s = 0; $s < 5; $s++): ?>
                        <i class="fas fa-star<?= $s < $t['rating'] ? '' : '-half-alt' ?>"></i>
                    <?php endfor; ?>
                </div>
                <p class="testimonial-text">"<?= sanitize($t['text']) ?>"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar"><?= strtoupper(substr($t['name'], 0, 1)) ?></div>
                    <div>
                        <div class="testimonial-name"><?= sanitize($t['name']) ?></div>
                        <div class="testimonial-role">Customer</div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-box fade-in">
            <h2>Sepatu Kotor? <span style="color: var(--blue-primary);">Washoe</span> Aja!</h2>
            <p>Pesan sekarang dan dapatkan layanan cuci sepatu terbaik dengan pickup & delivery.</p>
            <?php if (isLoggedIn()): ?>
                <a href="<?= url('/user/booking.php') ?>" class="btn btn-primary btn-lg"><i class="fas fa-shopping-cart"></i> Order Sekarang</a>
            <?php else: ?>
                <a href="<?= url('/register.php') ?>" class="btn btn-primary btn-lg"><i class="fas fa-user-plus"></i> Daftar & Order</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
