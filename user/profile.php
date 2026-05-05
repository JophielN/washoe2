<?php
$pageTitle = 'Profile';
require_once __DIR__ . '/../config/app.php';
requireLogin();

$db = getDB();
$user = currentUser();
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $area = sanitize($_POST['area'] ?? 'Malang');

    if (empty($name)) $errors[] = 'Nama wajib diisi';
    if (empty($phone)) $errors[] = 'Nomor HP wajib diisi';

    // Change password
    $currentPass = $_POST['current_password'] ?? '';
    $newPass = $_POST['new_password'] ?? '';
    if (!empty($currentPass) || !empty($newPass)) {
        if (!password_verify($currentPass, $user['password'])) {
            $errors[] = 'Password lama salah';
        } elseif (strlen($newPass) < 6) {
            $errors[] = 'Password baru minimal 6 karakter';
        }
    }

    if (empty($errors)) {
        $stmt = $db->prepare("UPDATE users SET name = ?, phone = ?, address = ?, area = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $address, $area, $user['id']]);

        if (!empty($newPass)) {
            $hashed = password_hash($newPass, PASSWORD_DEFAULT);
            $db->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed, $user['id']]);
        }

        $_SESSION['user_name'] = $name;
        flash('success', 'Profile berhasil diupdate!');
        redirect('/user/profile.php');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="user-page">
    <div class="container" style="max-width: 600px;">
        <div class="page-header">
            <h1>Profile</h1>
            <p>Kelola informasi akun kamu</p>
        </div>

        <?php if (!empty($errors)): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 12px; padding: 16px; margin-bottom: 24px;">
            <?php foreach ($errors as $err): ?>
            <p style="color: #f87171; font-size: 0.85rem;"><i class="fas fa-exclamation-circle"></i> <?= $err ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="card">
            <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 24px;">Personal Information</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled style="opacity: 0.6;">
                    <small style="color: var(--text-muted); font-size: 0.75rem;">Email tidak dapat diubah</small>
                </div>
                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="phone" class="form-control" value="<?= sanitize($user['phone']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="address" class="form-control" rows="3"><?= sanitize($user['address']) ?></textarea>
                </div>
                <div class="form-group">
                    <label>Area</label>
                    <select name="area" class="form-control">
                        <option value="Malang" <?= $user['area'] == 'Malang' ? 'selected' : '' ?>>Malang</option>
                        <option value="Batu" <?= $user['area'] == 'Batu' ? 'selected' : '' ?>>Batu</option>
                    </select>
                </div>

                <hr style="border-color: var(--border-color); margin: 28px 0;">
                <h3 style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 24px;">Change Password</h3>
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 16px;">Kosongkan jika tidak ingin mengubah password</p>

                <div class="form-group">
                    <label>Password Lama</label>
                    <input type="password" name="current_password" class="form-control" placeholder="Masukkan password lama">
                </div>
                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Min. 6 karakter">
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg"><i class="fas fa-save"></i> Save Changes</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
