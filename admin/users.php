<?php
$pageTitle = 'Manage Users';
require_once __DIR__ . '/../config/app.php';

$db = getDB();

// Handle toggle active
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_user'])) {
    $userId = intval($_POST['user_id']);
    $isActive = intval($_POST['is_active']);
    $db->prepare("UPDATE users SET is_active = ? WHERE id = ?")->execute([$isActive, $userId]);
    flash('success', 'Status user berhasil diupdate');
    redirect('/admin/users.php');
}

// Handle Add Courier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_courier'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone'] ?? '');
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        flash('error', 'Email sudah terdaftar');
    } else {
        $stmt = $db->prepare("INSERT INTO users (name, email, phone, password, role, is_active) VALUES (?, ?, ?, ?, 'courier', 1)");
        $stmt->execute([$name, $email, $phone, $password]);
        flash('success', 'Kurir berhasil ditambahkan');
    }
    redirect('/admin/users.php');
}

$search = $_GET['search'] ?? '';
$params = [];
$searchWhere = "WHERE role != 'admin'";
if ($search) {
    $searchWhere .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
}

$users = $db->prepare("SELECT u.*, (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as total_orders FROM users u $searchWhere ORDER BY FIELD(role, 'courier', 'user'), u.created_at DESC");
$users->execute($params);
$users = $users->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-topbar">
    <h1>Manage Users & Couriers</h1>
    <div class="admin-topbar-right">
        <button class="btn btn-primary btn-sm" data-modal="addCourierModal">
            <i class="fas fa-plus"></i> Add Courier
        </button>
    </div>
</div>

<div class="admin-filters">
    <form method="GET" style="display: flex; gap: 8px;">
        <input type="text" name="search" class="form-control" placeholder="Search name, email, role..." value="<?= sanitize($search) ?>">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
    </form>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3>All Accounts (<?= count($users) ?>)</h3>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Role</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Area</th>
                <th>Orders</th>
                <th>Stamps</th>
                <th>Status</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><strong><?= sanitize($u['name']) ?></strong></td>
                <td>
                    <span class="badge <?= $u['role'] === 'courier' ? 'badge-primary' : 'badge-secondary' ?>">
                        <?= ucfirst($u['role']) ?>
                    </span>
                </td>
                <td><?= sanitize($u['email']) ?></td>
                <td><?= sanitize($u['phone']) ?: '-' ?></td>
                <td><span class="badge badge-info"><?= $u['area'] ? sanitize($u['area']) : '-' ?></span></td>
                <td><?= $u['total_orders'] ?></td>
                <td>
                    <span style="color: #fbbf24;"><i class="fas fa-star"></i></span>
                    <?= $u['loyalty_stamp'] ?>/10
                </td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="toggle_user" value="1">
                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                        <input type="hidden" name="is_active" value="<?= $u['is_active'] ? 0 : 1 ?>">
                        <label class="toggle-switch">
                            <input type="checkbox" <?= $u['is_active'] ? 'checked' : '' ?> onchange="this.form.submit()">
                            <span class="toggle-slider"></span>
                        </label>
                    </form>
                </td>
                <td><small><?= formatDate($u['created_at']) ?></small></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?>
            <tr><td colspan="9" style="text-align: center; padding: 30px; color: var(--text-muted);">No accounts found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Courier Modal -->
<div class="modal-overlay" id="addCourierModal">
    <div class="modal" style="max-width: 450px;">
        <div class="modal-header">
            <h3>Register New Courier</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST" action="" style="padding-top: 20px;">
            <input type="hidden" name="add_courier" value="1">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama Kurir" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@kurir.com" required>
            </div>
            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxx" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required minlength="6">
            </div>
            <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 24px;">
                <i class="fas fa-info-circle"></i> Kurir akan dapat login menggunakan email dan password ini.
            </p>
            <button type="submit" class="btn btn-primary btn-block">Add Courier</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('[data-modal]').forEach(btn => {
    btn.onclick = () => {
        const modal = document.getElementById(btn.dataset.modal);
        if (modal) modal.classList.add('active');
    };
});
document.querySelectorAll('.modal-close, .modal-overlay').forEach(el => {
    el.onclick = (e) => {
        if (e.target === el || el.classList.contains('modal-close')) {
            document.querySelectorAll('.modal-overlay').forEach(m => m.classList.remove('active'));
        }
    };
});
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
