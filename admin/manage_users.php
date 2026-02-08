<?php
require_once __DIR__ . '/../includes/session.php';

// Cek login dan role admin
require_admin();

$page_title = "Kelola User";

// Ambil semua user
$users = fetch_all("SELECT * FROM users ORDER BY created_at DESC");
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-users-cog"></i> Kelola User
        </h2>
        <a href="/kasir_toko_amanah/auth/register.php" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Tambah User
        </a>
    </div>

    <?php echo display_flash_message(); ?>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover datatable">
                    <thead class="table-primary">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Username</th>
                            <th width="15%">Role</th>
                            <th width="20%">Dibuat</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($users as $user): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                <?php if ($user['id'] == get_user_id()): ?>
                                <span class="badge bg-info">You</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($user['role'] === 'admin'): ?>
                                <span class="badge bg-danger">
                                    <i class="fas fa-user-shield"></i> Admin
                                </span>
                                <?php else: ?>
                                <span class="badge bg-primary">
                                    <i class="fas fa-user"></i> Petugas
                                </span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo format_tanggal($user['created_at']); ?></td>
                            <td>
                                <?php if ($user['id'] != get_user_id()): ?>
                                <button type="button" class="btn btn-sm btn-warning" 
                                        onclick="editUser(<?php echo htmlspecialchars(json_encode($user)); ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                                <?php else: ?>
                                <span class="text-muted">
                                    <i class="fas fa-lock"></i> Tidak dapat diedit
                                </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit User (SATU modal saja, di luar loop) -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit"></i> Edit User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="process_user.php" method="POST" id="formEditUser">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="username" id="edit_username" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select" name="role" id="edit_role" required>
                            <option value="admin">Admin</option>
                            <option value="petugas">Petugas</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="new_password" id="edit_password"
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                            <button class="btn btn-outline-secondary" type="button" id="toggleEditPassword">
                                <i class="bi bi-eye-fill" id="eyeIconEdit"></i>
                            </button>
                        </div>
                        <small class="text-muted">Minimal 6 karakter (opsional)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning" data-custom-handler="true">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Form hidden untuk delete -->
<form id="deleteForm" action="process_user.php" method="POST" style="display: none;">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="user_id" id="deleteUserId">
</form>

<script>
// Function edit user - populate modal
function editUser(user) {
    document.getElementById('edit_user_id').value = user.id;
    document.getElementById('edit_username').value = user.username;
    document.getElementById('edit_role').value = user.role;
    document.getElementById('edit_password').value = '';
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
    modal.show();
}

// Toggle password visibility di modal edit
document.getElementById('toggleEditPassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('edit_password');
    const eyeIcon = document.getElementById('eyeIconEdit');
    
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    
    if (type === 'password') {
        eyeIcon.classList.remove('bi-eye-slash-fill');
        eyeIcon.classList.add('bi-eye-fill');
    } else {
        eyeIcon.classList.remove('bi-eye-fill');
        eyeIcon.classList.add('bi-eye-slash-fill');
    }
});

// Function confirm delete
function confirmDelete(userId, username) {
    if (confirm('Apakah Anda yakin ingin menghapus user "' + username + '"?\n\nTindakan ini tidak dapat dibatalkan!')) {
        document.getElementById('deleteUserId').value = userId;
        document.getElementById('deleteForm').submit();
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>