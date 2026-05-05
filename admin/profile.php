<?php
$pageTitle = 'Admin Profile';
require_once __DIR__ . '/../config/app.php';
requireAdmin();

$db = getDB();
$user = currentAdmin();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');

    if (empty($name)) $errors[] = 'Nama wajib diisi';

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
        $stmt = $db->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $address, $user['id']]);

        if (!empty($newPass)) {
            $hashed = password_hash($newPass, PASSWORD_DEFAULT);
            $db->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed, $user['id']]);
        }

        $_SESSION['user_name'] = $name;
        flash('success', 'Admin profile berhasil diupdate!');
        redirect('/admin/profile.php');
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card" style="max-width: 600px;">
    <div class="admin-card-header">
        <h3>Manage Admin Profile</h3>
    </div>
    
    <div style="padding: 20px;">
        <?php if (!empty($errors)): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 8px; padding: 16px; margin-bottom: 24px;">
            <?php foreach ($errors as $err): ?>
            <p style="color: #f87171; font-size: 0.85rem;"><i class="fas fa-exclamation-circle"></i> <?= $err ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled style="opacity: 0.6; cursor: not-allowed;">
                <small style="color: var(--text-muted); font-size: 0.75rem;">Email admin default tidak dapat diubah</small>
            </div>
            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="phone" class="form-control" value="<?= sanitize($user['phone']) ?>">
            </div>
            <div class="form-group">
                <label>Alamat (Optional)</label>
                <textarea name="address" class="form-control" rows="3"><?= sanitize($user['address']) ?></textarea>
            </div>

            <hr style="border-color: var(--border-color); margin: 30px 0;">
            <h4 style="font-family: var(--font-heading); margin-bottom: 20px;">Ganti Password</h4>
            
            <div class="form-group">
                <label>Password Lama</label>
                <input type="password" name="current_password" class="form-control" placeholder="Masukkan password lama">
            </div>
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="new_password" class="form-control" placeholder="Min. 6 karakter">
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
