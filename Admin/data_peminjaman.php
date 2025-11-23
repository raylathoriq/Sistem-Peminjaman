<?php
require 'function/function.php';
session_start();

$activePage = 'peminjaman';

// ===== Pagination & Search & Filter =====
$limit = 10;
$pageRuangan = isset($_GET['pageRuangan']) ? (int)$_GET['pageRuangan'] : 1;
$pageSarpras = isset($_GET['pageSarpras']) ? (int)$_GET['pageSarpras'] : 1;
$startRuangan = ($pageRuangan - 1) * $limit;
$startSarpras = ($pageSarpras - 1) * $limit;

$searchRuangan = isset($_GET['searchRuangan']) ? mysqli_real_escape_string($conn, $_GET['searchRuangan']) : '';
$searchSarpras = isset($_GET['searchSarpras']) ? mysqli_real_escape_string($conn, $_GET['searchSarpras']) : '';

// Filter tanggal
$filterTanggal = isset($_GET['filterTanggal']) ? mysqli_real_escape_string($conn, $_GET['filterTanggal']) : '';

// ===== Count RUANGAN =====
$countQueryRuangan = "
    SELECT COUNT(*) as total
    FROM peminjaman p
    LEFT JOIN user u ON p.id_user = u.id_user
    LEFT JOIN ruangan r ON p.id_ruangan = r.id_ruangan
    LEFT JOIN gedung g ON r.id_gedung = g.id_gedung
    WHERE p.id_ruangan IS NOT NULL
";
if ($searchRuangan != '') {
    $countQueryRuangan .= " AND (u.nama LIKE '%$searchRuangan%' OR u.nim LIKE '%$searchRuangan%' OR r.nama_ruangan LIKE '%$searchRuangan%' OR g.nama_gedung LIKE '%$searchRuangan%' OR p.status LIKE '%$searchRuangan%')";
}
$countResultRuangan = mysqli_query($conn, $countQueryRuangan);
$totalRuangan = mysqli_fetch_assoc($countResultRuangan)['total'];
$totalPagesRuangan = ceil($totalRuangan / $limit);

// ===== Ambil data peminjaman RUANGAN =====
$queryRuangan = "
    SELECT 
        p.id_peminjaman,
        p.tgl_pinjam,
        p.tgl_kembali,
        p.status,
        p.file,
        p.jenis_kegiatan,
        p.jam_peminjaman,
        p.jam_selesai,
        p.created_at,
        u.nama AS nama_user,
        u.nim AS nim_user,
        u.no_hp AS no_hp_user,
        r.nama_ruangan,
        r.kapasitas,
        g.nama_gedung
    FROM peminjaman p
    LEFT JOIN user u ON p.id_user = u.id_user
    LEFT JOIN ruangan r ON p.id_ruangan = r.id_ruangan
    LEFT JOIN gedung g ON r.id_gedung = g.id_gedung
    WHERE p.id_ruangan IS NOT NULL
";
if ($searchRuangan != '') {
    $queryRuangan .= " AND (u.nama LIKE '%$searchRuangan%' OR u.nim LIKE '%$searchRuangan%' OR r.nama_ruangan LIKE '%$searchRuangan%' OR g.nama_gedung LIKE '%$searchRuangan%' OR p.status LIKE '%$searchRuangan%')";
}
if ($filterTanggal != '') {
    $queryRuangan .= " AND DATE(p.tgl_pinjam) = '$filterTanggal'";
}
$queryRuangan .= " ORDER BY p.id_peminjaman ASC LIMIT $startRuangan, $limit";
$resultRuangan = mysqli_query($conn, $queryRuangan);
$peminjamanRuangan = mysqli_fetch_all($resultRuangan, MYSQLI_ASSOC);

// ===== Count SARPRAS =====
$countQuerySarpras = "
    SELECT COUNT(DISTINCT p.id_peminjaman) as total
    FROM peminjaman p
    LEFT JOIN user u ON p.id_user = u.id_user
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    LEFT JOIN sarpras s ON dp.id_sarpras = s.id_sarpras
    WHERE p.id_ruangan IS NULL
";
if ($searchSarpras != '') {
    $countQuerySarpras .= " AND (u.nama LIKE '%$searchSarpras%' OR u.nim LIKE '%$searchSarpras%' OR s.nama_sarpras LIKE '%$searchSarpras%' OR p.status LIKE '%$searchSarpras%')";
}
$countResultSarpras = mysqli_query($conn, $countQuerySarpras);
$totalSarpras = mysqli_fetch_assoc($countResultSarpras)['total'];
$totalPagesSarpras = ceil($totalSarpras / $limit);

// ===== Ambil data peminjaman SARPRAS =====
$querySarpras = "
    SELECT 
        p.id_peminjaman,
        p.tgl_pinjam,
        p.tgl_kembali,
        p.status,
        p.file,
        p.jenis_kegiatan,
        p.jam_peminjaman,
        p.jam_selesai,
        p.created_at,
        u.nama AS nama_user,
        u.nim AS nim_user,
        u.no_hp AS no_hp_user,
        GROUP_CONCAT(
            CONCAT(s.nama_sarpras, ' (', dp.jumlah_pinjam, ')') 
            SEPARATOR ', '
        ) AS barang_dipinjam
    FROM peminjaman p
    LEFT JOIN user u ON p.id_user = u.id_user
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    LEFT JOIN sarpras s ON dp.id_sarpras = s.id_sarpras
    WHERE p.id_ruangan IS NULL
";
if ($searchSarpras != '') {
    $querySarpras .= " AND (u.nama LIKE '%$searchSarpras%' OR u.nim LIKE '%$searchSarpras%' OR s.nama_sarpras LIKE '%$searchSarpras%' OR p.status LIKE '%$searchSarpras%')";
}
if ($filterTanggal != '') {
    $querySarpras .= " AND DATE(p.tgl_pinjam) = '$filterTanggal'";
}
$querySarpras .= " GROUP BY p.id_peminjaman ORDER BY p.id_peminjaman ASC LIMIT $startSarpras, $limit";
$resultSarpras = mysqli_query($conn, $querySarpras);
$peminjamanSarpras = mysqli_fetch_all($resultSarpras, MYSQLI_ASSOC);

// Gabungkan semua peminjaman untuk modal
$allPeminjaman = array_merge($peminjamanRuangan, $peminjamanSarpras);
?>

<!DOCTYPE html>
<html lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="assets/"
  data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Data Peminjaman - Admin FIK UPNVJ</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <style>
        /* Hapus background untuk semua tab */
        .nav-tabs .nav-link {
            background-color: transparent !important;
            border: none !important;
            color: #6c757d;
        }
        
        /* Tab aktif hanya ubah warna teks */
        .nav-tabs .nav-link.active {
            background-color: transparent !important;
            color: #696cff !important;
            font-weight: 600;
            border-bottom: 2px solid #696cff !important;
        }
        
        /* Hover effect */
        .nav-tabs .nav-link:hover {
            color: #696cff;
        }
    </style>
    <script src="assets/vendor/js/helpers.js"></script>
    <script src="assets/js/config.js"></script>
  </head>

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <?php require 'component/_sidebar.php'; ?>

        <div class="layout-page">
            <?php require 'component/_topbar.php'; ?>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <h4 class="fw-bold py-3 mb-4">
                        <span class="text-muted fw-light"> Peminjaman /</span> Data Peminjaman
                    </h4>

                    <div class="card">
                        <h5 class="card-header">Data Peminjaman</h5>
                        
                        <div class="card-body">
                            <!-- Filter Tanggal -->
                            <form method="GET" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Cari Berdasarkan Tanggal Pinjam
                                        </label>
                                        <input type="date" name="filterTanggal" class="form-control" value="<?= htmlspecialchars($filterTanggal) ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary w-100">
                                           Filter
                                        </button>
                                    </div>
                                    <?php if ($filterTanggal != ''): ?>
                                    <div class="col-md-2">
                                        <a href="data_peminjaman.php" class="btn btn-secondary w-100">
                                            Reset
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                            </form>
                            <hr>
                        </div>
                        
                        <div class="card-body">
                            <!-- Nav Tabs -->
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#ruangan" aria-controls="ruangan" aria-selected="true">
                                         Peminjaman Ruangan
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link " role="tab" data-bs-toggle="tab" data-bs-target="#sarpras" aria-controls="sarpras" aria-selected="false">
                                         Peminjaman Sarpras
                                    </button>
                                </li>
                            </ul>

                            <!-- Tab Content -->
                            <div class="tab-content mt-3">
                                <!-- Tab Ruangan -->
                                <div class="tab-pane fade show active" id="ruangan" role="tabpanel">
                                    <!-- Search Bar Ruangan -->
                                    <form method="GET" class="mb-3">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input type="text" name="searchRuangan" class="form-control" 
                                                       placeholder="Cari peminjam, NIM, ruangan, atau status..." 
                                                       value="<?= htmlspecialchars($searchRuangan) ?>">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="bx bx-search"></i> Cari
                                                </button>
                                            </div>
                                        </div>
                                        <?php if ($searchRuangan != ''): ?>
                                            <div class="mt-2">
                                                <a href="?pageRuangan=1" class="btn btn-sm btn-secondary">
                                                    <i class="bx bx-x"></i> Reset
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </form>

                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-striped table-hover text-center">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Peminjam (NIM/NIP)</th>
                                                    <th>Ruangan</th>
                                                    <th>Tanggal</th>
                                                    <th>Jam</th>
                                                    <th>Jenis Kegiatan</th>
                                                    <th>Bukti File</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no = $startRuangan + 1; ?>
                                                <?php foreach ($peminjamanRuangan as $p): ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $p['nama_user'] ?> (<?= $p['nim_user'] ?>)</td>
                                                    <td><?= $p['nama_gedung'] ?> - <?= $p['nama_ruangan'] ?></td>
                                                    <td><?= date('d/m/Y', strtotime($p['tgl_pinjam'])) ?> s/d <?= date('d/m/Y', strtotime($p['tgl_kembali'])) ?></td>
                                                    <td>
                                                        <?php if ($p['jam_peminjaman'] && $p['jam_selesai']): ?>
                                                            <?= date('H:i', strtotime($p['jam_peminjaman'])) ?> - <?= date('H:i', strtotime($p['jam_selesai'])) ?>
                                                        <?php elseif ($p['jam_peminjaman']): ?>
                                                            <?= date('H:i', strtotime($p['jam_peminjaman'])) ?>
                                                        <?php else: ?>
                                                            -
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= $p['jenis_kegiatan'] ?></td>
                                                    <td>
                                                        <?php if ($p['file']): ?>
                                                            <a href="../User/upload/<?= $p['file'] ?>" target="_blank" class="btn btn-sm btn-info" title="Lihat">
                                                                <i class="bx bx-show"></i>
                                                            </a>
                                                            <a href="../User/upload/<?= $p['file'] ?>" download class="btn btn-sm btn-success" title="Download">
                                                                <i class="bx bx-download"></i>
                                                            </a>
                                                        <?php else: ?>
                                                            -
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                            $color = [
                                                                'Menunggu' => 'warning',
                                                                'Ditolak' => 'danger',
                                                                'Diterima' => 'success',
                                                                'Selesai' => 'primary',
                                                            ][$p['status']] ?? 'secondary';
                                                        ?>
                                                        <span class="badge bg-<?= $color ?>"><?= $p['status'] ?></span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-info btn-sm" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#Detail<?= $p['id_peminjaman'] ?>">
                                                            Detail
                                                        </button>

                                                        <?php if ($p['status'] == 'Menunggu'): ?>
                                                            <a href="approve.php?id=<?= $p['id_peminjaman'] ?>" 
                                                               class="btn btn-success btn-sm"
                                                               onclick="return confirm('Setujui peminjaman ini?')">
                                                                Setujui
                                                            </a>
                                                            <button class="btn btn-danger btn-sm" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#Reject<?= $p['id_peminjaman'] ?>">
                                                                Tolak
                                                            </button>
                                                        <?php elseif ($p['status'] == 'Diterima'): ?>
                                                            <a href="selesaikan.php?id=<?= $p['id_peminjaman'] ?>" 
                                                               class="btn btn-primary btn-sm"
                                                               onclick="return confirm('Selesaikan peminjaman ini?')">
                                                                Selesaikan
                                                            </a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination Ruangan -->
                                    <?php if ($totalPagesRuangan > 1): ?>
                                    <nav class="mt-3">
                                        <ul class="pagination justify-content-center">
                                            <li class="page-item <?= ($pageRuangan <= 1) ? 'disabled' : '' ?>">
                                                <a class="page-link" href="?pageRuangan=<?= $pageRuangan - 1 ?><?= $searchRuangan ? '&searchRuangan=' . urlencode($searchRuangan) : '' ?>">
                                                    <i class="bx bx-chevron-left"></i>
                                                </a>
                                            </li>
                                            <?php for ($i = 1; $i <= $totalPagesRuangan; $i++): ?>
                                                <li class="page-item <?= ($i == $pageRuangan) ? 'active' : '' ?>">
                                                    <a class="page-link" href="?pageRuangan=<?= $i ?><?= $searchRuangan ? '&searchRuangan=' . urlencode($searchRuangan) : '' ?>"><?= $i ?></a>
                                                </li>
                                            <?php endfor; ?>
                                            <li class="page-item <?= ($pageRuangan >= $totalPagesRuangan) ? 'disabled' : '' ?>">
                                                <a class="page-link" href="?pageRuangan=<?= $pageRuangan + 1 ?><?= $searchRuangan ? '&searchRuangan=' . urlencode($searchRuangan) : '' ?>">
                                                    <i class="bx bx-chevron-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                        <p class="text-center text-muted">Halaman <?= $pageRuangan ?> dari <?= $totalPagesRuangan ?> (Total: <?= $totalRuangan ?> data)</p>
                                    </nav>
                                    <?php endif; ?>
                                </div>

                                <!-- Tab Sarpras -->
                                <div class="tab-pane fade" id="sarpras" role="tabpanel">
                                    <!-- Search Bar Sarpras -->
                                    <form method="GET" class="mb-3">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input type="text" name="searchSarpras" class="form-control" 
                                                       placeholder="Cari peminjam, NIM, barang, atau status..." 
                                                       value="<?= htmlspecialchars($searchSarpras) ?>">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="bx bx-search"></i> Cari
                                                </button>
                                            </div>
                                        </div>
                                        <?php if ($searchSarpras != ''): ?>
                                            <div class="mt-2">
                                                <a href="?pageSarpras=1" class="btn btn-sm btn-secondary">
                                                    <i class="bx bx-x"></i> Reset
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </form>

                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-striped table-hover text-center">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Peminjam (NIM)</th>
                                                    <th>Barang</th>
                                                    <th>Tanggal</th>
                                                    <th>Jam</th>
                                                    <th>Jenis Kegiatan</th>
                                                    <th>Bukti File</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no = $startSarpras + 1; ?>
                                                <?php foreach ($peminjamanSarpras as $p): ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $p['nama_user'] ?> (<?= $p['nim_user'] ?>)</td>
                                                    <td><?= $p['barang_dipinjam'] ?></td>
                                                    <td><?= date('d/m/Y', strtotime($p['tgl_pinjam'])) ?> s/d <?= date('d/m/Y', strtotime($p['tgl_kembali'])) ?></td>
                                                    <td>
                                                        <?php if ($p['jam_peminjaman'] && $p['jam_selesai']): ?>
                                                            <?= date('H:i', strtotime($p['jam_peminjaman'])) ?> - <?= date('H:i', strtotime($p['jam_selesai'])) ?>
                                                        <?php elseif ($p['jam_peminjaman']): ?>
                                                            <?= date('H:i', strtotime($p['jam_peminjaman'])) ?>
                                                        <?php else: ?>
                                                            -
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= $p['jenis_kegiatan'] ?></td>
                                                    <td>
                                                        <?php if ($p['file']): ?>
                                                            <a href="../User/upload/<?= $p['file'] ?>" target="_blank" class="btn btn-sm btn-info" title="Lihat">
                                                                <i class="bx bx-show"></i>
                                                            </a>
                                                            <a href="../User/upload/<?= $p['file'] ?>" download class="btn btn-sm btn-success" title="Download">
                                                                <i class="bx bx-download"></i>
                                                            </a>
                                                        <?php else: ?>
                                                            -
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                            $color = [
                                                                'Menunggu' => 'warning',
                                                                'Ditolak' => 'danger',
                                                                'Diterima' => 'success',
                                                                'Selesai' => 'primary',
                                                            ][$p['status']] ?? 'secondary';
                                                        ?>
                                                        <span class="badge bg-<?= $color ?>"><?= $p['status'] ?></span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-info btn-sm" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#Detail<?= $p['id_peminjaman'] ?>">
                                                            Detail
                                                        </button>

                                                        <?php if ($p['status'] == 'Menunggu'): ?>
                                                            <a href="approve.php?id=<?= $p['id_peminjaman'] ?>" 
                                                               class="btn btn-success btn-sm"
                                                               onclick="return confirm('Setujui peminjaman ini?')">
                                                                Setujui
                                                            </a>
                                                            <button class="btn btn-danger btn-sm" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#Reject<?= $p['id_peminjaman'] ?>">
                                                                Tolak
                                                            </button>
                                                        <?php elseif ($p['status'] == 'Diterima'): ?>
                                                            <a href="selesaikan.php?id=<?= $p['id_peminjaman'] ?>" 
                                                               class="btn btn-primary btn-sm"
                                                               onclick="return confirm('Selesaikan peminjaman ini?')">
                                                                Selesaikan
                                                            </a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination Sarpras -->
                                    <?php if ($totalPagesSarpras > 1): ?>
                                    <nav class="mt-3">
                                        <ul class="pagination justify-content-center">
                                            <li class="page-item <?= ($pageSarpras <= 1) ? 'disabled' : '' ?>">
                                                <a class="page-link" href="?pageSarpras=<?= $pageSarpras - 1 ?><?= $searchSarpras ? '&searchSarpras=' . urlencode($searchSarpras) : '' ?>">
                                                    <i class="bx bx-chevron-left"></i>
                                                </a>
                                            </li>
                                            <?php for ($i = 1; $i <= $totalPagesSarpras; $i++): ?>
                                                <li class="page-item <?= ($i == $pageSarpras) ? 'active' : '' ?>">
                                                    <a class="page-link" href="?pageSarpras=<?= $i ?><?= $searchSarpras ? '&searchSarpras=' . urlencode($searchSarpras) : '' ?>"><?= $i ?></a>
                                                </li>
                                            <?php endfor; ?>
                                            <li class="page-item <?= ($pageSarpras >= $totalPagesSarpras) ? 'disabled' : '' ?>">
                                                <a class="page-link" href="?pageSarpras=<?= $pageSarpras + 1 ?><?= $searchSarpras ? '&searchSarpras=' . urlencode($searchSarpras) : '' ?>">
                                                    <i class="bx bx-chevron-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                        <p class="text-center text-muted">Halaman <?= $pageSarpras ?> dari <?= $totalPagesSarpras ?> (Total: <?= $totalSarpras ?> data)</p>
                                    </nav>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL REJECT -->
                    <?php foreach ($allPeminjaman as $p): ?>
                        <div class="modal fade" id="Reject<?= $p['id_peminjaman'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="reject.php" method="POST" class="modal-content">
                                    <input type="hidden" name="id" value="<?= $p['id_peminjaman'] ?>">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Tolak Peminjaman #<?= $p['id_peminjaman'] ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <label>Alasan penolakan:</label>
                                        <textarea name="alasan" class="form-control" rows="3" required></textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">Tolak</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- MODAL DETAIL -->
                    <?php foreach ($allPeminjaman as $p): ?>
                        <div class="modal fade" id="Detail<?= $p['id_peminjaman'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Peminjaman #<?= $p['id_peminjaman'] ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="30%">ID Peminjaman</th>
                                                <td><?= $p['id_peminjaman'] ?></td>
                                            </tr>
                                            <tr>
                                                <th>Peminjam</th>
                                                <td><?= $p['nama_user'] ?> (NIM/NIP: <?= $p['nim_user'] ?>)</td>
                                            </tr>
                                            <tr>
                                                <th>No HP</th>
                                                <td><?= $p['no_hp_user'] ?></td>
                                            </tr>
                                            <?php if (isset($p['nama_ruangan'])): ?>
                                            <tr>
                                                <th>Ruangan</th>
                                                <td><?= $p['nama_gedung'] ?> - <?= $p['nama_ruangan'] ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <?php if (isset($p['barang_dipinjam'])): ?>
                                            <tr>
                                                <th>Barang</th>
                                                <td><?= $p['barang_dipinjam'] ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <th>Tanggal Pinjam</th>
                                                <td><?= date('d/m/Y', strtotime($p['tgl_pinjam'])) ?></td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal Kembali</th>
                                                <td><?= date('d/m/Y', strtotime($p['tgl_kembali'])) ?></td>
                                            </tr>
                                            <?php if ($p['jam_peminjaman'] || $p['jam_selesai']): ?>
                                            <tr>
                                                <th>Jam Peminjaman</th>
                                                <td>
                                                    <?php if ($p['jam_peminjaman'] && $p['jam_selesai']): ?>
                                                        <?= date('H:i', strtotime($p['jam_peminjaman'])) ?> - <?= date('H:i', strtotime($p['jam_selesai'])) ?>
                                                    <?php elseif ($p['jam_peminjaman']): ?>
                                                        <?= date('H:i', strtotime($p['jam_peminjaman'])) ?>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <th>Jenis Kegiatan</th>
                                                <td><?= $p['jenis_kegiatan'] ?></td>
                                            </tr>
                                            <tr>
                                                <th>Status</th>
                                                <td>
                                                    <?php 
                                                        $color = [
                                                            'Menunggu' => 'warning',
                                                            'Ditolak' => 'danger',
                                                            'Diterima' => 'success',
                                                            'Selesai' => 'primary',
                                                        ][$p['status']] ?? 'secondary';
                                                    ?>
                                                    <span class="badge bg-<?= $color ?>"><?= $p['status'] ?></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Waktu Diajukan</th>
                                                <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                                            </tr>
                                            <tr>
                                                <th>Bukti File</th>
                                                <td>
                                                    <?php if ($p['file']): ?>
                                                        <a href="../User/upload/<?= $p['file'] ?>" target="_blank" class="btn btn-sm btn-info">
                                                            <i class="bx bx-download"></i> Lihat File
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted">Tidak ada file</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>

                <footer class="content-footer footer bg-footer-theme">
                    <div class="container-xxl text-center py-2">
                        © <?= date('Y') ?> - Inventaris
                    </div>
                </footer>

            </div>
        </div>
    </div>

    <div class="layout-overlay layout-menu-toggle"></div>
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
    <script>
        // Remember active tab menggunakan localStorage
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil tab yang tersimpan
            const activeTab = localStorage.getItem('activeTabPeminjaman') || '#ruangan';
            
            // Aktifkan tab yang tersimpan menggunakan Bootstrap Tab API
            const tabButton = document.querySelector(`button[data-bs-target="${activeTab}"]`);
            if (tabButton) {
                const tab = new bootstrap.Tab(tabButton);
                tab.show();
            }
            
            // Simpan tab yang diklik
            document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(button => {
                button.addEventListener('shown.bs.tab', function(e) {
                    const target = e.target.getAttribute('data-bs-target');
                    localStorage.setItem('activeTabPeminjaman', target);
                });
            });
        });
    </script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>
</html>