<?php
require_once __DIR__ . '/../includes/session.php';

// Hanya admin yang bisa akses halaman ini
require_admin();

$page_title = "Registrasi User";
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-plus"></i> Registrasi User Baru
                    </h5>
                </div>
                <div class="card-body">
                    <?php echo display_flash_message(); ?>

                    <form action="process_auth.php" method="POST" id="registerForm">
                        <input type="hidden" name="action" value="register">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">
                                Username <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="username" name="username" 
                                   placeholder="Masukkan username" required minlength="4">
                            <small class="text-muted">Minimal 4 karakter</small>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Masukkan password" required minlength="6">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye-fill" id="eyeIcon"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">
                                Konfirmasi Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_password" 
                                       name="confirm_password" placeholder="Ulangi password" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                    <i class="bi bi-eye-fill" id="eyeIconConfirm"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">
                                Role <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="petugas">Petugas</option>
                            </select>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Perbedaan Role:</strong>
                            <ul class="mb-0 mt-2">
                                <li><strong>Admin:</strong> Akses penuh termasuk registrasi user baru</li>
                                <li><strong>Petugas:</strong> Tidak bisa registrasi user baru</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/kasir_toko_amanah/admin/manage_users.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle show/hide password
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');
const eyeIcon = document.getElementById('eyeIcon');

togglePassword.addEventListener('click', function() {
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

// Toggle show/hide confirm password
const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
const confirmPasswordInput = document.getElementById('confirm_password');
const eyeIconConfirm = document.getElementById('eyeIconConfirm');

toggleConfirmPassword.addEventListener('click', function() {
    const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    confirmPasswordInput.setAttribute('type', type);
    
    if (type === 'password') {
        eyeIconConfirm.classList.remove('bi-eye-slash-fill');
        eyeIconConfirm.classList.add('bi-eye-fill');
    } else {
        eyeIconConfirm.classList.remove('bi-eye-fill');
        eyeIconConfirm.classList.add('bi-eye-slash-fill');
    }
});

// Validasi password match
document.getElementById('registerForm').addEventListener('submit', function(e) {
    var password = document.getElementById('password').value;
    var confirm = document.getElementById('confirm_password').value;
    
    if (password !== confirm) {
        e.preventDefault();
        alert('Password dan Konfirmasi Password tidak sama!');
        document.getElementById('confirm_password').focus();
        return false;
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>