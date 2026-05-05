<?php
$pageTitle = 'Manage Promos';
require_once __DIR__ . '/../config/app.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $stmt = $db->prepare("INSERT INTO promos (title, code, description, discount, discount_type, start_date, end_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            sanitize($_POST['title']),
            strtoupper(sanitize($_POST['code'])),
            sanitize($_POST['description']),
            floatval($_POST['discount']),
            sanitize($_POST['discount_type']),
            $_POST['start_date'],
            $_POST['end_date']
        ]);
        flash('success', 'Promo berhasil ditambahkan');
    } elseif ($action === 'edit') {
        $stmt = $db->prepare("UPDATE promos SET title = ?, code = ?, description = ?, discount = ?, discount_type = ?, start_date = ?, end_date = ? WHERE id = ?");
        $stmt->execute([
            sanitize($_POST['title']),
            strtoupper(sanitize($_POST['code'])),
            sanitize($_POST['description']),
            floatval($_POST['discount']),
            sanitize($_POST['discount_type']),
            $_POST['start_date'],
            $_POST['end_date'],
            intval($_POST['id'])
        ]);
        flash('success', 'Promo berhasil diupdate');
    } elseif ($action === 'delete') {
        $db->prepare("DELETE FROM promos WHERE id = ?")->execute([intval($_POST['id'])]);
        flash('success', 'Promo berhasil dihapus');
    }
    redirect('/admin/promos.php');
}

$promos = $db->query("SELECT * FROM promos ORDER BY created_at DESC")->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3>All Promos (<?= count($promos) ?>)</h3>
        <button class="btn btn-primary btn-sm" data-modal="addPromoModal"><i class="fas fa-plus"></i> Add Promo</button>
    </div>
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Code</th>
                    <th>Discount</th>
                    <th>Period</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($promos as $p): 
                    $isExpired = strtotime($p['end_date']) < time();
                ?>
                <tr>
                    <td>
                        <strong><?= sanitize($p['title']) ?></strong>
                        <br><small style="color: var(--text-muted);"><?= sanitize(substr($p['description'], 0, 60)) ?>...</small>
                    </td>
                    <td><span class="badge" style="background: var(--bg-hover); color: var(--text-primary); border: 1px dashed var(--border-color);"><?= sanitize($p['code']) ?></span></td>
                    <td>
                        <?php if ($p['discount_type'] == 'percentage'): ?>
                            <span class="badge badge-primary"><?= intval($p['discount']) ?>%</span>
                        <?php else: ?>
                            <span class="badge badge-primary"><?= formatRupiah($p['discount']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?= formatDate($p['start_date']) ?> — <?= formatDate($p['end_date']) ?>
                    </td>
                    <td>
                        <?php if ($isExpired): ?>
                            <span class="badge badge-secondary">Expired</span>
                        <?php else: ?>
                            <span class="badge badge-success">Active</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <button onclick="editPromo(<?= $p['id'] ?>, '<?= addslashes($p['title']) ?>', '<?= addslashes($p['code']) ?>', '<?= addslashes($p['description']) ?>', <?= $p['discount'] ?>, '<?= $p['discount_type'] ?>', '<?= $p['start_date'] ?>', '<?= $p['end_date'] ?>')">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus promo ini?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Promo Modal -->
<div class="modal-overlay" id="addPromoModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Add New Promo</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-row">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Promo Code</label>
                    <input type="text" name="code" class="form-control" placeholder="E.g. LEBARAN15" style="text-transform: uppercase;" required>
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Discount</label>
                    <input type="number" name="discount" class="form-control" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="discount_type" class="form-control">
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed (Rp)</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Add Promo</button>
        </form>
    </div>
</div>

<!-- Edit Promo Modal -->
<div class="modal-overlay" id="editPromoModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Promo</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_promo_id">
            <div class="form-row">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" id="edit_promo_title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Promo Code</label>
                    <input type="text" name="code" id="edit_promo_code" class="form-control" style="text-transform: uppercase;" required>
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="edit_promo_description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Discount</label>
                    <input type="number" name="discount" id="edit_promo_discount" class="form-control" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="discount_type" id="edit_promo_discount_type" class="form-control">
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed (Rp)</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" id="edit_promo_start_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" id="edit_promo_end_date" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Update Promo</button>
        </form>
    </div>
</div>

<script>
function editPromo(id, title, code, desc, discount, type, startDate, endDate) {
    document.getElementById('edit_promo_id').value = id;
    document.getElementById('edit_promo_title').value = title;
    document.getElementById('edit_promo_code').value = code;
    document.getElementById('edit_promo_description').value = desc;
    document.getElementById('edit_promo_discount').value = discount;
    document.getElementById('edit_promo_discount_type').value = type;
    document.getElementById('edit_promo_start_date').value = startDate;
    document.getElementById('edit_promo_end_date').value = endDate;
    document.getElementById('editPromoModal').classList.add('active');
}
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
