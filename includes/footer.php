    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">
                        <span class="logo-icon"><i class="fas fa-shoe-prints"></i></span>
                        <span class="logo-text">Washoe</span>
                    </div>
                    <p class="footer-desc">Layanan jasa cuci sepatu profesional dengan sistem pickup & delivery di area Malang dan Batu.</p>
                    <div class="footer-socials">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="<?= url('/') ?>">Home</a></li>
                        <li><a href="<?= url('/services.php') ?>">Services</a></li>
                        <li><a href="<?= url('/promo.php') ?>">Promo</a></li>
                        <li><a href="<?= url('/contact.php') ?>">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Services</h4>
                    <ul>
                        <li><a href="<?= url('/services.php') ?>">Standard Clean</a></li>
                        <li><a href="<?= url('/services.php') ?>">Deep Clean</a></li>
                        <li><a href="<?= url('/services.php') ?>">Express Clean</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <ul class="contact-list">
                        <li><i class="fas fa-phone"></i> +62 896 0331 2358</li>
                        <li><i class="fas fa-envelope"></i> hello@washoe.id</li>
                        <li><i class="fas fa-map-marker-alt"></i> Malang & Batu, Jawa Timur</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Washoe. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="<?= asset('js/main.js') ?>"></script>
    <?php if (isset($extraJs)): ?>
    <script src="<?= asset('js/' . $extraJs) ?>"></script>
    <?php endif; ?>
</body>
</html>
