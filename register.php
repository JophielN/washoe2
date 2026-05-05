<?php
$pageTitle = 'Register';
require_once 'config/app.php';

if (isLoggedIn()) {
    redirect('/user/dashboard.php');
}

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPass = $_POST['confirm_password'] ?? '';
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $area = sanitize($_POST['area'] ?? 'Malang');

    if (empty($name)) $errors[] = 'Nama wajib diisi';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter';
    if ($password !== $confirmPass) $errors[] = 'Konfirmasi password tidak cocok';
    if (empty($phone)) $errors[] = 'Nomor HP wajib diisi';
    if (empty($address)) $errors[] = 'Alamat wajib diisi';

    if (empty($errors)) {
        $result = registerUser([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'phone' => $phone,
            'address' => $address,
            'area' => $area
        ]);

        if (isset($result['error'])) {
            $errors[] = $result['error'];
        } else {
            flash('success', 'Registrasi berhasil! Selamat datang, ' . $name);
            redirect('/user/dashboard.php');
        }
    }
}

require_once 'includes/header.php';
?>

<section class="auth-page">
    <div class="auth-card">
        <div style="text-align: center; margin-bottom: 24px;">
            <div class="logo-icon" style="width: 50px; height: 50px; margin: 0 auto 12px; font-size: 1.2rem;">
                <i class="fas fa-shoe-prints"></i>
            </div>
        </div>
        <h2>Buat Akun Baru</h2>
        <p class="auth-subtitle">Daftar untuk mulai memesan layanan Washoe</p>

        <?php if (!empty($errors)): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 10px; padding: 12px 16px; margin-bottom: 20px;">
            <?php foreach ($errors as $err): ?>
            <p style="color: #f87171; font-size: 0.85rem; margin-bottom: 4px;"><i class="fas fa-exclamation-circle"></i> <?= $err ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" value="<?= $old['name'] ?? '' ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" value="<?= $old['email'] ?? '' ?>" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
                </div>
            </div>
            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="phone" class="form-control" placeholder="E.g. 08123456789" value="<?= $old['phone'] ?? '' ?>" required>
            </div>
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="address" class="form-control" placeholder="Masukkan alamat lengkap" rows="3" required><?= $old['address'] ?? '' ?></textarea>
            </div>
            <div class="form-group">
                <label>Area</label>
                <select name="area" class="form-control" required>
                    <option value="Malang" <?= ($old['area'] ?? '') == 'Malang' ? 'selected' : '' ?>>Malang</option>
                    <option value="Batu" <?= ($old['area'] ?? '') == 'Batu' ? 'selected' : '' ?>>Batu</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">
                <i class="fas fa-user-plus"></i> Register
            </button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="<?= url('/login.php') ?>">Login disini</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
