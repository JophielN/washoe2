<?php
$pageTitle = 'Manage Services';
require_once __DIR__ . '/../config/app.php';

$db = getDB();

// Handle add/edit/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $stmt = $db->prepare("INSERT INTO services (name, price, description, duration, features, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            sanitize($_POST['name']),
            floatval($_POST['price']),
            sanitize($_POST['description']),
            sanitize($_POST['duration']),
            sanitize($_POST['features']),
            ''
        ]);
        flash('success', 'Service berhasil ditambahkan');
    } elseif ($action === 'edit') {
        $stmt = $db->prepare("UPDATE services SET name = ?, price = ?, description = ?, duration = ?, features = ? WHERE id = ?");
        $stmt->execute([
            sanitize($_POST['name']),
            floatval($_POST['price']),
            sanitize($_POST['description']),
            sanitize($_POST['duration']),
            sanitize($_POST['features']),
            intval($_POST['id'])
        ]);
        flash('success', 'Service berhasil diupdate');
    } elseif ($action === 'delete') {
        $db->prepare("UPDATE services SET is_active = 0 WHERE id = ?")->execute([intval($_POST['id'])]);
        flash('success', 'Service berhasil dihapus');
    }
    redirect('/admin/services.php');
}

$services = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY price ASC")->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3>All Services</h3>
        <button class="btn btn-primary btn-sm" data-modal="addModal"><i class="fas fa-plus"></i> Add Service</button>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Features</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($services as $s): ?>
            <tr>
                <td><strong><?= sanitize($s['name']) ?></strong></td>
                <td><?= formatRupiah($s['price']) ?></td>
                <td><?= sanitize($s['duration']) ?></td>
                <td><small style="color: var(--text-muted);"><?= count(explode('|', $s['features'])) ?> items</small></td>
                <td class="actions">
                    <button onclick="editService(<?= $s['id'] ?>, '<?= addslashes($s['name']) ?>', <?= $s['price'] ?>, '<?= addslashes($s['description']) ?>', '<?= addslashes($s['duration']) ?>', '<?= addslashes($s['features']) ?>')">
                        <i class="fas fa-edit"></i>
                    </button>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus service ini?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $s['id'] ?>">
                        <button type="submit" class="btn-delete"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Add New Service</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label>Service Name</label>
                <input type="text" name="name" class="form-control" required placeholder="E.g. Premium Clean">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Price (Rp)</label>
                    <input type="number" name="price" class="form-control" required placeholder="30000">
                </div>
                <div class="form-group">
                    <label>Duration</label>
                    <input type="text" name="duration" class="form-control" required placeholder="2-3 hari kerja">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Features (pisahkan dengan |)</label>
                <textarea name="features" class="form-control" rows="3" placeholder="Upper cleaning|Midsole cleaning|..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Add Service</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Service</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-group">
                <label>Service Name</label>
                <input type="text" name="name" id="edit_name" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Price (Rp)</label>
                    <input type="number" name="price" id="edit_price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Duration</label>
                    <input type="text" name="duration" id="edit_duration" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="edit_description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Features (pisahkan dengan |)</label>
                <textarea name="features" id="edit_features" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Update Service</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
