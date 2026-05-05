// ============================================
// WASHOE - Admin JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Sidebar toggle (mobile)
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.admin-sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    }

    // Modal open/close
    document.querySelectorAll('[data-modal]').forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById(btn.dataset.modal);
            if (modal) modal.classList.add('active');
        });
    });

    document.querySelectorAll('.modal-close, .modal-cancel').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.closest('.modal-overlay').classList.remove('active');
        });
    });

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.classList.remove('active');
        });
    });

    // Status update via AJAX
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const orderId = this.dataset.orderId;
            const status = this.value;
            
            fetch(getBaseUrl() + '/api/update_order_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ order_id: orderId, status: status })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('Status berhasil diupdate', 'success');
                } else {
                    showToast('Gagal mengupdate status', 'error');
                }
            })
            .catch(() => showToast('Terjadi kesalahan', 'error'));
        });
    });

    // Delete confirmation
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Apakah kamu yakin ingin menghapus?')) {
                e.preventDefault();
            }
        });
    });

    // Toggle user active/inactive
    document.querySelectorAll('.toggle-user').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const userId = this.dataset.userId;
            const isActive = this.checked ? 1 : 0;
            
            fetch(getBaseUrl() + '/api/toggle_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId, is_active: isActive })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('Status user berhasil diupdate', 'success');
                } else {
                    showToast('Gagal mengupdate status user', 'error');
                }
            })
            .catch(() => showToast('Terjadi kesalahan', 'error'));
        });
    });
});

function getBaseUrl() {
    return '/washoe2';
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'error'}`;
    toast.style.position = 'fixed';
    toast.style.top = '20px';
    toast.style.right = '20px';
    toast.style.left = 'auto';
    toast.style.transform = 'none';
    toast.style.zIndex = '9999';
    toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}`;
    document.body.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Edit modal populate
function editService(id, name, price, description, duration, features) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_duration').value = duration;
    document.getElementById('edit_features').value = features;
    document.getElementById('editModal').classList.add('active');
}

function editPromo(id, title, description, discount, discountType, startDate, endDate) {
    document.getElementById('edit_promo_id').value = id;
    document.getElementById('edit_promo_title').value = title;
    document.getElementById('edit_promo_description').value = description;
    document.getElementById('edit_promo_discount').value = discount;
    document.getElementById('edit_promo_discount_type').value = discountType;
    document.getElementById('edit_promo_start_date').value = startDate;
    document.getElementById('edit_promo_end_date').value = endDate;
    document.getElementById('editPromoModal').classList.add('active');
}
