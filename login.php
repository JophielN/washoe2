<?php
$pageTitle = 'Login';
require_once 'config/app.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('/admin/');
    } elseif (isCourier()) {
        redirect('/courier/dashboard.php');
    }
    redirect('/user/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi';
    } else {
        $user = loginUser($email, $password);
        if ($user) {
            flash('success', 'Selamat datang kembali, ' . $user['name'] . '!');
            if ($user['role'] === 'admin') {
                redirect('/admin/');
            } elseif ($user['role'] === 'courier') {
                redirect('/courier/dashboard.php');
            } else {
                redirect('/user/dashboard.php');
            }
        } else {
            $error = 'Email atau password salah';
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
        <h2>Welcome Back</h2>
        <p class="auth-subtitle">Login untuk melanjutkan ke Washoe</p>

        <?php if ($error): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 10px; padding: 12px 16px; margin-bottom: 20px;">
            <p style="color: #f87171; font-size: 0.85rem;"><i class="fas fa-exclamation-circle"></i> <?= $error ?></p>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="<?= url('/register.php') ?>">Daftar sekarang</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
