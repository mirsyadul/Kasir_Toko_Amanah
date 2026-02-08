<?php
require_once __DIR__ . '/session.php';
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/kasir_toko_amanah/pages/dashboard.php">
            <i class="fas fa-store"></i> Toko Amanah
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <?php if (is_logged_in()): ?>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/kasir_toko_amanah/pages/dashboard.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="/kasir_toko_amanah/pages/produk/index.php">
                        <i class="fas fa-box"></i> Data Produk
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="/kasir_toko_amanah/pages/pelanggan/index.php">
                        <i class="fas fa-users"></i> Data Pelanggan
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="/kasir_toko_amanah/pages/penjualan/index.php">
                        <i class="fas fa-shopping-cart"></i> Penjualan
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="/kasir_toko_amanah/pages/stok/index.php">
                        <i class="fas fa-warehouse"></i> Stok Barang
                    </a>
                </li>
                
                <?php if (is_admin()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-shield"></i> Admin
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="/kasir_toko_amanah/auth/register.php">
                                <i class="fas fa-user-plus"></i> Registrasi User
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="/kasir_toko_amanah/admin/manage_users.php">
                                <i class="fas fa-users-cog"></i> Kelola User
                            </a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
            
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user"></i> <?php echo get_username(); ?> 
                        <span class="badge bg-light text-dark"><?php echo get_user_role(); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-user-circle"></i> Profile
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="/kasir_toko_amanah/auth/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</nav>