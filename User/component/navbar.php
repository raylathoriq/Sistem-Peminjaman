<?php
// Detect current page
$current_page = basename($_SERVER['PHP_SELF']);
$is_home = ($current_page == 'index.php');
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <img src="assets/img/logo.png" alt="Logo" width="40" class="me-2 rounded-circle">
                <span class="text-dark">FIK UPNVJ</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if($is_home): ?>
                        <!-- Menu untuk halaman home -->
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="#features">Fitur</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="#panduan">Panduan</a>
                        </li>
                    <?php else: ?>
                        <!-- Menu untuk halaman lain -->
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="index.php">
                                </i> Home
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Dropdown Peminjaman -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Peminjaman
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item <?= $current_page == 'pinjam_ruangan.php' ? 'active' : '' ?>" href="pinjam_ruangan.php">
                                     Pinjam Ruangan
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= $current_page == 'pinjam_sarpras.php' ? 'active' : '' ?>" href="pinjam_sarpras.php">
                                     Pinjam Sarpras
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <!-- Data Peminjaman -->
                    <li class="nav-item">
                        <a class="nav-link fw-semibold <?= $current_page == 'data_peminjaman.php' ? 'active' : '' ?>" href="data_peminjaman.php">
                            </i> Data Peminjaman
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>