<?php
$pending = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM peminjaman WHERE status='Menunggu'");
$pendingCount = mysqli_fetch_assoc($pending)['jml'];
?>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="index.html" class="app-brand-link">
      <img src="assets/img/logo.png" alt="" width="40">
      <span class="app-brand-text demo menu-text fw-bolder ms-2" style="text-transform: uppercase;">FIK UPNVJ</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item <?= ($activePage =='dashboard'? 'active' :'') ?> ">
      <a href="index.php" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div data-i18n="Analytics">Dashboard</div>
      </a>
    </li>

    
    <!-- Ruangan -->
    <li class="menu-item <?= ($activePage =='ruangan'? 'active' :'') ?>">
      <a href="ruangan.php" class="menu-link">
        <i class="menu-icon tf-icons bx bx-door-open"></i>
        <div data-i18n="Tables">Ruangan</div>
      </a>
    </li>

    <!-- Sarpras -->
    <li class="menu-item <?= ($activePage =='sarpras'? 'active' :'') ?>">
      <a href="sarpras.php" class="menu-link">
        <i class="menu-icon tf-icons bx bx-package"></i>
        <div data-i18n="Tables">Sarpras</div>
      </a>
    </li>

    <!-- Data Peminjaman -->
    <li class="menu-item <?= ($activePage =='peminjaman'? 'active' :'') ?>">
      <a href="data_peminjaman.php" class="menu-link">
        <i class="menu-icon tf-icons bx bx-clipboard"></i>
        <div data-i18n="Tables">Data Peminjaman</div>

        <?php if ($pendingCount > 0): ?>
        <span class="badge bg-danger ms-2"><?= $pendingCount ?></span>
      <?php endif; ?>
      </a>
    </li>

   

  </ul>
</aside>
