// ============================================
// WASHOE - Main JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });
    }

    // Hamburger menu
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        document.addEventListener('click', (e) => {
            if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            }
        });
    }

    // Auto-hide flash messages
    const flashMsg = document.getElementById('flashMsg');
    if (flashMsg) {
        setTimeout(() => {
            flashMsg.style.opacity = '0';
            flashMsg.style.transform = 'translateX(-50%) translateY(-20px)';
            setTimeout(() => flashMsg.remove(), 300);
        }, 4000);
    }

    // Fade-in on scroll
    const fadeEls = document.querySelectorAll('.fade-in');
    if (fadeEls.length) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        fadeEls.forEach(el => observer.observe(el));
    }

    // Booking price calculator
    const serviceSelect = document.getElementById('service_id');
    const qtyInput = document.getElementById('qty');
    const totalPrice = document.getElementById('totalPrice');
    const totalPriceInput = document.getElementById('total_price');

    if (serviceSelect && qtyInput && totalPrice) {
        function calcPrice() {
            const selected = serviceSelect.options[serviceSelect.selectedIndex];
            const price = parseFloat(selected.dataset.price || 0);
            const qty = parseInt(qtyInput.value || 1);
            const total = price * qty;
            totalPrice.textContent = formatRupiah(total);
            if (totalPriceInput) totalPriceInput.value = total;
        }
        serviceSelect.addEventListener('change', calcPrice);
        qtyInput.addEventListener('input', calcPrice);
        calcPrice();
    }

    // Star rating widget
    const starInputs = document.querySelectorAll('.star-rating input');
    starInputs.forEach(input => {
        input.addEventListener('change', function() {
            const ratingText = document.getElementById('ratingText');
            if (ratingText) {
                const labels = ['', 'Sangat Buruk', 'Buruk', 'Cukup', 'Bagus', 'Sangat Bagus'];
                ratingText.textContent = labels[this.value] || '';
            }
        });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});

// Format currency
function formatRupiah(amount) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
}

// Confirm action
function confirmAction(message) {
    return confirm(message || 'Apakah kamu yakin?');
}
