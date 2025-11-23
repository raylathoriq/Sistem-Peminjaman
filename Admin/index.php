<?php
    session_start();
    $activePage = 'dashboard';

    require'config/config.php';

    if(!isset($_SESSION['login'])){
        echo"
            <script>
            alert('harus login terlebih dahulu')
            document.location.href ='auth/login.php'
            </script>
        ";
    }

    // Hitung statistik
    $gedung = mysqli_query($conn,"SELECT COUNT(*) as total FROM gedung");
    $totalGedung = mysqli_fetch_assoc($gedung)['total'];

    $ruangan = mysqli_query($conn,"SELECT COUNT(*) as total FROM ruangan");
    $totalRuangan = mysqli_fetch_assoc($ruangan)['total'];

    $sarpras = mysqli_query($conn,"SELECT COUNT(*) as total FROM sarpras");
    $totalSarpras = mysqli_fetch_assoc($sarpras)['total'];

    $user = mysqli_query($conn,"SELECT COUNT(DISTINCT id_user) as total FROM peminjaman");
    $totalUser = mysqli_fetch_assoc($user)['total'];
?>

<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Dashboard</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>
    <script src="assets/js/config.js"></script>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        <?php require 'component/_sidebar.php'?>
        
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
          <?php require 'component/_topbar.php'?>
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4">Dashboard - Statistik Sistem Peminjaman</h4>
              
              <div class="row">
                <!-- Card Gedung -->
                <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                  <div class="card">
                    <div class="card-body">
                      <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                          <span class="avatar-initial rounded bg-label-primary">
                            <i class="bx bx-building text-primary" style="font-size: 24px;"></i>
                          </span>
                        </div>
                      </div>
                      <span class="fw-semibold d-block mb-1">Total Gedung</span>
                      <h3 class="card-title mb-2"><?= $totalGedung ?></h3>
                      <small class="text-muted">Gedung tersedia</small>
                    </div>
                  </div>
                </div>

                <!-- Card Ruangan -->
                <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                  <div class="card">
                    <div class="card-body">
                      <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                          <span class="avatar-initial rounded bg-label-success">
                            <i class="bx bx-door-open text-success" style="font-size: 24px;"></i>
                          </span>
                        </div>
                      </div>
                      <span class="fw-semibold d-block mb-1">Total Ruangan</span>
                      <h3 class="card-title mb-2"><?= $totalRuangan ?></h3>
                      <small class="text-muted">Ruangan tersedia</small>
                    </div>
                  </div>
                </div>

                <!-- Card Sarpras -->
                <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                  <div class="card">
                    <div class="card-body">
                      <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                          <span class="avatar-initial rounded bg-label-info">
                            <i class="bx bx-package text-info" style="font-size: 24px;"></i>
                          </span>
                        </div>
                      </div>
                      <span class="fw-semibold d-block mb-1">Total Sarpras</span>
                      <h3 class="card-title mb-2"><?= $totalSarpras ?></h3>
                      <small class="text-muted">Item sarpras</small>
                    </div>
                  </div>
                </div>

                <!-- Card User -->
                <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                  <div class="card">
                    <div class="card-body">
                      <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                          <span class="avatar-initial rounded bg-label-warning">
                            <i class="bx bx-user text-warning" style="font-size: 24px;"></i>
                          </span>
                        </div>
                      </div>
                      <span class="fw-semibold d-block mb-1">Total User</span>
                      <h3 class="card-title mb-2"><?= $totalUser ?></h3>
                      <small class="text-muted">User aktif</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- / Content -->

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
                <div class="container-xxl text-center py-2">
                    © <?= date('Y') ?> - Inventaris
                </div>
            </footer>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="assets/vendor/js/menu.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>
  </body>
</html>
