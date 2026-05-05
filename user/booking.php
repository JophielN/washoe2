<?php
$pageTitle = 'Booking';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/midtrans.php';
requireLogin();

$db = getDB();
$services = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY price ASC")->fetchAll();
$user = currentUser();
$selectedService = $_GET['service'] ?? '';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceId = intval($_POST['service_id'] ?? 0);
    $qty = intval($_POST['qty'] ?? 1);
    $shoeBrand = sanitize($_POST['shoe_brand'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');
    $pickupAddress = sanitize($_POST['pickup_address'] ?? '');
    $pickupDate = $_POST['pickup_date'] ?? '';
    $pickupHour = sanitize($_POST['pickup_hour'] ?? '');
    $promoCode = sanitize($_POST['promo_code'] ?? '');
    $paymentMethod = sanitize($_POST['payment_method'] ?? 'Online');

    // Time restriction logic
    if ($pickupDate === date('Y-m-d')) {
        $currentHour = (int) date('H');
        // Extract the start hour from the selected range, e.g. "14:00 - 16:00" -> 14
        $selectedStartHour = (int) substr($pickupHour, 0, 2);
        if ($selectedStartHour < ($currentHour + 2)) {
            $errors[] = 'Untuk hari ini, waktu pickup harus minimal 2 jam dari sekarang.';
        }
    } else if ($pickupDate < date('Y-m-d')) {
        $errors[] = 'Tanggal pickup tidak boleh kurang dari hari ini.';
    }

    if ($serviceId <= 0) $errors[] = 'Pilih layanan';
    if ($qty < 1) $errors[] = 'Jumlah sepatu minimal 1';
    if (empty($pickupAddress)) $errors[] = 'Alamat pickup wajib diisi';
    if (empty($pickupDate)) $errors[] = 'Tanggal pickup wajib diisi';
    if (empty($pickupHour)) $errors[] = 'Jam pickup wajib diisi';

    // Verify price
    $serviceStmt = $db->prepare("SELECT price, name FROM services WHERE id = ?");
    $serviceStmt->execute([$serviceId]);
    $serviceData = $serviceStmt->fetch();
    
    if (!$serviceData) {
        $errors[] = 'Layanan tidak ditemukan';
    } else {
        $subtotal = $serviceData['price'] * $qty;
        $discountAmount = 0;
        $promoId = null;

        // Verify promo
        if (!empty($promoCode)) {
            $promoStmt = $db->prepare("SELECT * FROM promos WHERE code = ? AND is_active = 1 AND start_date <= CURDATE() AND end_date >= CURDATE()");
            $promoStmt->execute([$promoCode]);
            $promo = $promoStmt->fetch();
            if ($promo) {
                $promoId = $promo['id'];
                if ($promo['discount_type'] === 'percentage') {
                    $discountAmount = $subtotal * ($promo['discount'] / 100);
                } else {
                    $discountAmount = $promo['discount'];
                }
            } else {
                $errors[] = 'Kode promo tidak valid atau sudah expired';
            }
        }

        $totalPrice = max(0, $subtotal - $discountAmount);
    }

    if (empty($errors)) {
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("INSERT INTO orders (user_id, service_id, promo_id, qty, total_price, discount_amount, shoe_brand, notes, pickup_address, pickup_date, pickup_hour, status, payment_method, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending Pickup', ?, 'Pending')");
            $stmt->execute([
                $_SESSION['user_id'],
                $serviceId,
                $promoId,
                $qty,
                $totalPrice,
                $discountAmount,
                $shoeBrand,
                $notes,
                $pickupAddress,
                $pickupDate,
                $pickupHour,
                $paymentMethod
            ]);

            $orderId = $db->lastInsertId();

            // Create delivery record
            $db->prepare("INSERT INTO deliveries (order_id, status) VALUES (?, 'Pickup Scheduled')")->execute([$orderId]);
            
            $db->commit();

            if ($paymentMethod === 'Online' && $totalPrice > 0) {
                // Call Midtrans Snap API
                $customerDetails = [
                    'first_name' => $user['name'],
                    'email' => $user['email'],
                    'phone' => $user['phone']
                ];
                $itemDetails = [[
                    'id' => $serviceId,
                    'price' => $serviceData['price'],
                    'quantity' => $qty,
                    'name' => "Washoe " . $serviceData['name']
                ]];
                
                if ($discountAmount > 0) {
                    $itemDetails[] = [
                        'id' => 'DISCOUNT',
                        'price' => -$discountAmount,
                        'quantity' => 1,
                        'name' => "Promo Discount"
                    ];
                }

                $redirectUrl = getMidtransSnapUrl($orderId, $totalPrice, $customerDetails, $itemDetails);
                
                if ($redirectUrl) {
                    header("Location: " . $redirectUrl);
                    exit;
                } else {
                    flash('error', 'Gagal membuat transaksi online. Silahkan bayar secara COD.');
                    $db->prepare("UPDATE orders SET payment_method = 'COD' WHERE id = ?")->execute([$orderId]);
                }
            }
            
            flash('success', 'Booking berhasil! Order ID: #' . $orderId);
            redirect('/user/orders.php');
            
        } catch (Exception $e) {
            $db->rollBack();
            $errors[] = 'Gagal menyimpan pesanan. Hubungi admin.';
            error_log($e->getMessage());
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="user-page">
    <div class="container">
        <div class="page-header">
            <h1>Book a Service</h1>
            <p>Isi form di bawah untuk memesan layanan cuci sepatu</p>
        </div>

        <?php if (!empty($errors)): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 12px; padding: 16px; margin-bottom: 24px;">
            <?php foreach ($errors as $err): ?>
            <p style="color: #f87171; font-size: 0.85rem; margin-bottom: 4px;"><i class="fas fa-exclamation-circle"></i> <?= $err ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 380px; gap: 32px;">
            <div class="card">
                <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 24px;">Order Details</h3>
                <form method="POST" action="" id="bookingForm">
                    <div class="form-group">
                        <label>Pilih Layanan</label>
                        <select name="service_id" id="service_id" class="form-control" required>
                            <option value="" data-price="0">-- Pilih Layanan --</option>
                            <?php foreach ($services as $s): ?>
                            <option value="<?= $s['id'] ?>" data-price="<?= $s['price'] ?>" <?= $selectedService == $s['id'] ? 'selected' : '' ?>>
                                <?= sanitize($s['name']) ?> - <?= formatRupiah($s['price']) ?>/pair
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Jumlah Sepatu (pair)</label>
                            <input type="number" name="qty" id="qty" class="form-control" value="<?= htmlspecialchars($_POST['qty'] ?? 1) ?>" min="1" max="20" required>
                        </div>
                        <div class="form-group">
                            <label>Brand Sepatu</label>
                            <input type="text" name="shoe_brand" class="form-control" placeholder="E.g. Nike, Adidas, Vans" value="<?= htmlspecialchars($_POST['shoe_brand'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Pickup</label>
                        <textarea name="pickup_address" class="form-control" placeholder="Masukkan alamat lengkap untuk pickup" required><?= sanitize($_POST['pickup_address'] ?? $user['address']) ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Pickup</label>
                            <input type="date" name="pickup_date" id="pickup_date" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['pickup_date'] ?? date('Y-m-d')) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Jam Pickup</label>
                            <select name="pickup_hour" id="pickup_hour" class="form-control" required>
                                <option value="">Pilih Jam</option>
                                <option value="08:00 - 10:00">08:00 - 10:00</option>
                                <option value="10:00 - 12:00">10:00 - 12:00</option>
                                <option value="12:00 - 14:00">12:00 - 14:00</option>
                                <option value="14:00 - 16:00">14:00 - 16:00</option>
                                <option value="16:00 - 18:00">16:00 - 18:00</option>
                                <option value="18:00 - 20:00">18:00 - 20:00</option>
                            </select>
                            <small id="timeWarning" style="color: #f87171; font-size: 0.75rem; display: none;">Opsi waktu disesuaikan (harus >2 jam dari sekarang)</small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Catatan Tambahan</label>
                        <textarea name="notes" class="form-control" placeholder="E.g. sepatu ada noda khusus, warna putih sensitif, dll" rows="3"><?= sanitize($_POST['notes'] ?? '') ?></textarea>
                    </div>
                <!-- Payment Method -->
                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <div style="display: flex; gap: 16px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="payment_method" value="Online" checked>
                                <span><i class="fas fa-credit-card" style="color: var(--blue-primary);"></i> Bayar Online (QRIS, VA, E-Wallet)</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="payment_method" value="COD" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'COD') ? 'checked' : '' ?>>
                                <span><i class="fas fa-money-bill" style="color: var(--success);"></i> Bayar di Tempat (COD)</span>
                            </label>
                        </div>
                    </div>

                    <input type="hidden" name="promo_code" id="appliedPromoCode" value="<?= htmlspecialchars($_POST['promo_code'] ?? '') ?>">
                    <button type="submit" class="btn btn-primary btn-block btn-lg"><i class="fas fa-shopping-cart"></i> Confirm & Proceed to Check Out</button>
                </form>
            </div>

            <!-- Order Summary Sidebar -->
            <div>
                <div class="booking-summary" style="margin-bottom: 24px;">
                    <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 20px;">Order Summary</h3>
                    <div class="summary-row">
                        <span style="color: var(--text-muted);">Layanan</span>
                        <span id="summaryService">-</span>
                    </div>
                    <div class="summary-row">
                        <span style="color: var(--text-muted);">Jumlah</span>
                        <span id="summaryQty">1 pair</span>
                    </div>
                    <div class="summary-row" style="border-bottom: 1px solid var(--border-color); padding-bottom: 12px;">
                        <span style="color: var(--text-muted);">Subtotal</span>
                        <span id="summarySubtotal">-</span>
                    </div>
                    
                    <div class="summary-row discount-row" style="display: none; color: var(--success); margin-top: 12px;">
                        <span>Discount <small id="discountLabel"></small></span>
                        <span id="summaryDiscount">-Rp 0</span>
                    </div>

                    <div class="summary-row" style="margin-top: 16px;">
                        <span style="font-weight: 700; font-size: 1rem;">Total</span>
                        <span class="summary-total" id="totalPrice">Rp 0</span>
                    </div>
                </div>

                <!-- Promo Section -->
                <div class="card" style="margin-bottom: 16px;">
                    <h3 style="font-family: var(--font-heading); font-weight: 700; font-size: 1rem; margin-bottom: 12px;">Punya Kode Promo?</h3>
                    <div style="display: flex; gap: 8px;">
                        <input type="text" id="promoInput" class="form-control" placeholder="E.g. LEBARAN15" style="text-transform: uppercase;">
                        <button type="button" id="btnApplyPromo" class="btn btn-outline">Apply</button>
                    </div>
                    <small id="promoMessage" style="display: block; margin-top: 8px; font-weight: 600;"></small>
                </div>

                <div class="card" style="padding: 20px;">
                    <h4 style="font-size: 0.85rem; font-weight: 600; margin-bottom: 12px; color: var(--text-muted);"><i class="fas fa-info-circle"></i> Info</h4>
                    <ul style="font-size: 0.8rem; color: var(--text-muted); line-height: 1.8;">
                        <li>• Layanan pickup aman terpercaya</li>
                        <li>• Minimal pickup adalah 2 jam setelah booking untuk hari yang sama</li>
                        <li>• Mendukung pembayaran Midtrans</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const serviceSelect = document.getElementById('service_id');
    const qtyInput = document.getElementById('qty');
    const dateInput = document.getElementById('pickup_date');
    const hourSelect = document.getElementById('pickup_hour');
    const timeWarning = document.getElementById('timeWarning');
    
    // Promo elements
    const promoInput = document.getElementById('promoInput');
    const btnApplyPromo = document.getElementById('btnApplyPromo');
    const appliedPromoCode = document.getElementById('appliedPromoCode');
    const promoMessage = document.getElementById('promoMessage');
    const discountRow = document.querySelector('.discount-row');
    const discountLabel = document.getElementById('discountLabel');
    const summaryDiscount = document.getElementById('summaryDiscount');
    
    let currentDiscount = 0;
    let isPercentage = false;

    // Format IDR helper
    function fmtRupiah(amount) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount);
    }
    
    function updateSummary() {
        const opt = serviceSelect.options[serviceSelect.selectedIndex];
        const price = parseFloat(opt.dataset.price || 0);
        const qty = parseInt(qtyInput.value || 1);
        const subtotal = price * qty;
        
        let discountAmount = 0;
        if (currentDiscount > 0) {
            discountAmount = isPercentage ? subtotal * (currentDiscount / 100) : currentDiscount;
            discountRow.style.display = 'flex';
            summaryDiscount.textContent = '-' + fmtRupiah(discountAmount);
        } else {
            discountRow.style.display = 'none';
        }

        const total = Math.max(0, subtotal - discountAmount);
        
        document.getElementById('summaryService').textContent = opt.value ? opt.text.split(' - ')[0] : '-';
        document.getElementById('summaryQty').textContent = qty + ' pair';
        document.getElementById('summarySubtotal').textContent = price ? fmtRupiah(subtotal) : '-';
        document.getElementById('totalPrice').textContent = fmtRupiah(total);
    }

    // Date/Time Restriction
    function checkTimeRestriction() {
        const selectedDate = dateInput.value;
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');
        const todayStr = `${yyyy}-${mm}-${dd}`;
        
        // Reset all options first
        for(let i=1; i<hourSelect.options.length; i++) {
            hourSelect.options[i].disabled = false;
        }
        timeWarning.style.display = 'none';

        if (selectedDate === todayStr) {
            const currentHour = today.getHours();
            const minAllowedStart = currentHour + 2;
            let optionsDisabled = false;
            
            for(let i=1; i<hourSelect.options.length; i++) {
                const optStr = hourSelect.options[i].value; // "08:00 - 10:00"
                const startHour = parseInt(optStr.substring(0, 2), 10);
                if (startHour < minAllowedStart) {
                    hourSelect.options[i].disabled = true;
                    optionsDisabled = true;
                    if(hourSelect.selectedIndex === i) {
                        hourSelect.selectedIndex = 0; // Deselect if disabled
                    }
                }
            }
            if (optionsDisabled) {
                timeWarning.style.display = 'block';
            }
        }
    }
    
    // Check promo API
    btnApplyPromo.addEventListener('click', function() {
        const code = promoInput.value.trim().toUpperCase();
        if(!code) return;
        
        btnApplyPromo.textContent = '...';
        btnApplyPromo.disabled = true;

        fetch('<?= url("/api/check_promo.php") ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({code: code})
        })
        .then(res => res.json())
        .then(data => {
            btnApplyPromo.textContent = 'Apply';
            btnApplyPromo.disabled = false;
            
            if(data.success) {
                currentDiscount = data.discount;
                isPercentage = (data.discount_type === 'percentage');
                appliedPromoCode.value = code;
                
                promoMessage.textContent = `Promo diterapkan: ${data.title}`;
                promoMessage.style.color = 'var(--success)';
                discountLabel.textContent = isPercentage ? `(${data.discount}%)` : '';
                updateSummary();
            } else {
                promoMessage.textContent = data.error;
                promoMessage.style.color = '#f87171';
                // Reset
                currentDiscount = 0;
                appliedPromoCode.value = '';
                updateSummary();
            }
        });
    });
    
    serviceSelect.addEventListener('change', updateSummary);
    qtyInput.addEventListener('input', updateSummary);
    dateInput.addEventListener('change', checkTimeRestriction);
    
    // Initial run
    updateSummary();
    checkTimeRestriction();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
