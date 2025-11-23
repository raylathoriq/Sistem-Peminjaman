<?php
require 'function/function.php';

session_start();

$activePage = 'sarpras'; 


// Pagination & Search
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Count total
$countQuery = "SELECT COUNT(*) as total FROM sarpras";
if ($search != '') {
    $countQuery .= " WHERE nama_sarpras LIKE '%$search%'";
}
$countResult = mysqli_query($conn, $countQuery);
$totalData = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalData / $limit);

// Get data
$querySarpras = "SELECT * FROM sarpras";
if ($search != '') {
    $querySarpras .= " WHERE nama_sarpras LIKE '%$search%'";
}
$querySarpras .= " ORDER BY id_sarpras ASC LIMIT $start, $limit";
$sarpras = mysqli_query($conn, $querySarpras);

  if(isset($_POST['simpan'])) {
    $hasil = tambahSarpras($_POST);

    if ($hasil > 0) {
        echo "<script>
                alert('Berhasil ditambahkan!');
                document.location.href = 'sarpras.php';
              </script>";
    } else if ($hasil == -1) {
        echo "<script>
                alert('Nama sarpras sudah ada! Gunakan nama lain');
                history.back();
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambahkan!');
                document.location.href = 'sarpras.php';
              </script>";
    }
}

  if(isset($_POST['edit'])){
      if(updateSarpras($_POST)>0){
          echo"
              <script>
              alert('berhasil diperbarui')
              document.location.href = 'sarpras.php';
              </script>
          ";
      }else{
          echo"
              <script>
              alert('gagal diperbarui')
              document.location.href = 'ruangan.php';
              </script>
          ";
      }
  }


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

    <title>Tables - Basic Tables | Sneat - Bootstrap 5 HTML Admin Template - Pro</title>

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

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="assets/js/config.js"></script>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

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
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Daftar Sarana dan Prasarana FIK</h4>
              
              <div class="tambah-ruangan text-end">
                <button class="btn btn-info mb-3" data-bs-toggle="modal" data-bs-target="#SarprasModal">
                  Tambah Sarpras + 
                  </button>
              </div>

                <div class="card">
                <h5 class="card-header">Daftar Sarpras</h5>
                <div class="card-body">
                  <!-- Search Bar -->
                  <form method="GET" class="mb-3">
                    <div class="row">
                      <div class="col-md-10">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama sarpras..." 
                               value="<?= htmlspecialchars($search) ?>">
                      </div>
                      <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                          <i class="bx bx-search"></i> Cari
                        </button>
                      </div>
                    </div>
                    <?php if ($search != ''): ?>
                      <div class="mt-2">
                        <a href="sarpras.php" class="btn btn-sm btn-secondary">
                          <i class="bx bx-x"></i> Reset
                        </a>
                      </div>
                    <?php endif; ?>
                  </form>
                </div>
                <div class="table-responsive text-nowrap">
                  <table class="table table-striped text-center">
                    <thead>
                      <tr>
                        <th>NO</th>
                        <th>Nama Sarpras</th>
                        <th>Jumlah</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <?php $i = $start + 1;?>
                      <?php foreach($sarpras as $sr) :?>
                      <tr>
                        <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong><?= $i++ ?></strong></td>
                        <td><?= $sr['nama_sarpras'] ?></td>
                        <td><?= $sr['jumlah'] ?> Unit</td>
                        <td>
                          <button class="btn btn-warning"  data-bs-toggle="modal" data-bs-target="#UpdateSarpras<?=$sr['id_sarpras'];?>">Update</button>
                          <a href="delete_sarpras.php?id=<?= $sr['id_sarpras'] ?>" class="btn btn-danger" onclick="return confirm('yakin menghapus data ini?')">Delete</a>
                        </td>
                      </tr>
                       <!-- Modal Update -->
                      <div class="modal fade" id="UpdateSarpras<?= $sr['id_sarpras'] ?>" tabindex="-1" aria-labelledby="SarprasModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                          <div class="modal-content">
                            
                            <div class="modal-header">
                              <h5 class="modal-title" id="SarprasModalLabel">Edit Sarana dan Prasarana</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                              <form action="" method="POST">

                                <input type="hidden" name="id_sarpras" value="<?= $sr['id_sarpras'] ?>">
                              
                                <div class="mb-3">
                                  <label class="form-label">Nama Ruangan</label>
                                  <input type="text" class="form-control" name="nama_sarpras" value="<?= $sr['nama_sarpras'] ?>" required>
                                </div>

                                
                                <div class="mb-3">
                                  <label class="form-label">Jumlah</label>
                                  <input type="number" class="form-control" name="jumlah" min=1  value="<?= $sr['jumlah'] ?>" required>
                                </div>

                                

                                <div class="text-end">
                                  <button type="submit" class="btn btn-primary" name="edit">Simpan</button>
                                </div>

                              </form>
                            </div>

                          </div>
                        </div>
                      </div>
                      <?php endforeach;?>
                    </tbody>
                  </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="card-footer">
                  <nav>
                    <ul class="pagination justify-content-center">
                      <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>">
                          <i class="bx bx-chevron-left"></i>
                        </a>
                      </li>
                      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                          <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>"><?= $i ?></a>
                        </li>
                      <?php endfor; ?>
                      <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>">
                          <i class="bx bx-chevron-right"></i>
                        </a>
                      </li>
                    </ul>
                    <p class="text-center text-muted">Halaman <?= $page ?> dari <?= $totalPages ?> (Total: <?= $totalData ?> sarpras)</p>
                  </nav>
                </div>
                <?php endif; ?>
              </div>

              <!--/ Responsive Table -->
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

    <!-- Modal Insert -->
        <div class="modal fade" id="SarprasModal" tabindex="-1" aria-labelledby="SarprasModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title" id="SarprasModalLabel">Tambah Sarana dan Prasarana</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="" method="POST">

                
                <div class="mb-3">
                    <label class="form-label">Nama Sarpas</label>
                    <input type="text" class="form-control" name="nama_sarpras" required>
                </div>

                
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="jumlah" min=1  required>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary" name="simpan">Simpan</button>
                </div>

                </form>
            </div>

        </div>
      </div>
    </div>

   

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
