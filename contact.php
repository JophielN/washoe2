<?php
$pageTitle = 'Contact';
$pageDesc = 'Hubungi Washoe untuk informasi lebih lanjut tentang layanan cuci sepatu.';
require_once 'config/app.php';
require_once 'includes/header.php';
?>

<section class="section user-page">
    <div class="container">
        <div class="section-header fade-in">
            <span class="section-subtitle"><i class="fas fa-envelope"></i> Contact Us</span>
            <h2 class="section-title">Hubungi Kami</h2>
            <p class="section-desc">Punya pertanyaan? Jangan ragu untuk menghubungi tim Washoe!</p>
        </div>

        <div class="contact-grid">
            <div class="fade-in">
                <div class="contact-info-card">
                    <div class="contact-info-icon"><i class="fab fa-whatsapp"></i></div>
                    <div>
                        <h4>WhatsApp</h4>
                        <p>+62 896 0331 2358</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h4>Email</h4>
                        <p>hello@washoe.id</p>
                    </div>
                </div>
                <a href="https://www.instagram.com/washoe.idn?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="contact-info-card">
                    <div class="contact-info-icon"><i class="fab fa-instagram"></i></div>
                    <div>
                        <h4>Instagram</h4>
                        <p>@washoe.idn</p>
                    </div>
                </a>
                <div class="contact-info-card">
                    <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4>Area Layanan</h4>
                        <p>Malang & Batu, Jawa Timur</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="contact-info-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <h4>Jam Operasional</h4>
                        <p>Senin - Sabtu, 08:00 - 17:00 WIB</p>
                    </div>
                </div>
            </div>

            <div class="card fade-in" style="height: fit-content;">
                <h3 style="font-family: var(--font-heading); font-size: 1.2rem; font-weight: 700; margin-bottom: 24px;">Send Us a Message</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" placeholder="Masukkan email" required>
                    </div>
                    <div class="form-group">
                        <label>Pesan</label>
                        <textarea class="form-control" placeholder="Tulis pesanmu disini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-paper-plane"></i> Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
