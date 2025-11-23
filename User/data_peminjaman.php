<?php
session_start();
require 'function/function.php';

// Filter berdasarkan tipe (ruangan atau sarpras)
$tipe = isset($_GET['tipe']) ? $_GET['tipe'] : 'ruangan';

// Filter tanggal
$filterTanggal = isset($_GET['filterTanggal']) ? mysqli_real_escape_string($conn, $_GET['filterTanggal']) : '';

// Query untuk peminjaman ruangan
$query_ruangan = "
    SELECT 
        p.id_peminjaman,
        p.tgl_pinjam,
        p.tgl_kembali,
        p.status,
        p.file,
        p.jenis_kegiatan,
        p.created_at,
        u.nama AS nama_user,
        u.nim AS nim_user,
        u.no_hp AS no_hp_user,
        r.nama_ruangan,
        g.nama_gedung
    FROM peminjaman p
    JOIN user u ON p.id_user = u.id_user
    LEFT JOIN ruangan r ON p.id_ruangan = r.id_ruangan
    LEFT JOIN gedung g ON r.id_gedung = g.id_gedung
    WHERE p.id_ruangan IS NOT NULL";
if ($filterTanggal != '') {
    $query_ruangan .= " AND DATE(p.tgl_pinjam) = '$filterTanggal'";
}
$query_ruangan .= " ORDER BY p.id_peminjaman ASC";

$result_ruangan = mysqli_query($conn, $query_ruangan);
$peminjaman_ruangan = mysqli_fetch_all($result_ruangan, MYSQLI_ASSOC);

// Query untuk peminjaman sarpras
$query_sarpras = "
    SELECT 
        p.id_peminjaman,
        p.tgl_pinjam,
        p.tgl_kembali,
        p.status,
        p.file,
        p.jenis_kegiatan,
        p.created_at,
        u.nama AS nama_user,
        u.nim AS nim_user,
        u.no_hp AS no_hp_user,
        GROUP_CONCAT(
            CONCAT(s.nama_sarpras, ' (', dp.jumlah_pinjam, ')') 
            SEPARATOR ', '
        ) AS barang_dipinjam
    FROM peminjaman p
    JOIN user u ON p.id_user = u.id_user
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    LEFT JOIN sarpras s ON dp.id_sarpras = s.id_sarpras
    WHERE p.id_ruangan IS NULL";
if ($filterTanggal != '') {
    $query_sarpras .= " AND DATE(p.tgl_pinjam) = '$filterTanggal'";
}
$query_sarpras .= " GROUP BY p.id_peminjaman ORDER BY p.id_peminjaman ASC";

$result_sarpras = mysqli_query($conn, $query_sarpras);
$peminjaman_sarpras = mysqli_fetch_all($result_sarpras, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - FIK UPN Veteran Jakarta</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <?php include 'component/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container" style="margin-top: 100px; margin-bottom: 50px;">
        
        <!-- Header -->
        <div class="row mb-4">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">Data Peminjaman</li>
                    </ol>
                </nav>
                <h2 class="fw-bold text-dark">
                    Data Peminjaman 
                </h2>
                <p class="text-muted">Lihat riwayat dan status peminjaman </p>
            </div>
        </div>

        <!-- Filter Tanggal -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="row align-items-end g-3">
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
                </form>
            </div>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $tipe == 'ruangan' ? 'active' : '' ?>" 
                        data-bs-toggle="tab" 
                        data-bs-target="#ruangan" 
                        type="button">
                    Peminjaman Ruangan
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $tipe == 'sarpras' ? 'active' : '' ?>" 
                        data-bs-toggle="tab" 
                        data-bs-target="#sarpras" 
                        type="button">
                    Peminjaman Sarpras
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            
            <!-- Tab Ruangan -->
            <div class="tab-pane fade <?= $tipe == 'ruangan' ? 'show active' : '' ?>" id="ruangan">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            Riwayat Peminjaman Ruangan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tableRuangan" class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Peminjam</th>
                                        <th>Ruangan</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Jenis Kegiatan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach($peminjaman_ruangan as $p): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <div>
                                                <strong><?= $p['nama_user'] ?></strong><br>
                                                <small class="text-muted">NIM: <?= $p['nim_user'] ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?= $p['nama_gedung'] ?></strong><br>
                                                <small class="text-muted"><?= $p['nama_ruangan'] ?></small>
                                            </div>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($p['tgl_pinjam'])) ?></td>
                                        <td><?= date('d/m/Y', strtotime($p['tgl_kembali'])) ?></td>
                                        <td><?= $p['jenis_kegiatan'] ?></td>
                                        <td>
                                            <?php 
                                                $color = [
                                                    'Menunggu' => 'warning',
                                                    'Ditolak' => 'danger',
                                                    'Diterima' => 'success',
                                                    'Selesai' => 'primary',
                                                ][$p['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $color ?>">
                                                <?= ucfirst($p['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Sarpras -->
            <div class="tab-pane fade <?= $tipe == 'sarpras' ? 'show active' : '' ?>" id="sarpras">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            Riwayat Peminjaman Sarpras
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tableSarpras" class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Peminjam</th>
                                        <th>Barang</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Jenis Kegiatan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach($peminjaman_sarpras as $p): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <div>
                                                <strong><?= $p['nama_user'] ?></strong><br>
                                                <small class="text-muted">NIM: <?= $p['nim_user'] ?></small>
                                            </div>
                                        </td>
                                        <td><?= $p['barang_dipinjam'] ?: '-' ?></td>
                                        <td><?= date('d/m/Y', strtotime($p['tgl_pinjam'])) ?></td>
                                        <td><?= date('d/m/Y', strtotime($p['tgl_kembali'])) ?></td>
                                        <td><?= $p['jenis_kegiatan'] ?></td>
                                        <td>
                                            <?php 
                                                $color = [
                                                    'Menunggu' => 'warning',
                                                    'Ditolak' => 'danger',
                                                    'Diterima' => 'success',
                                                    'Selesai' => 'primary',
                                                ][$p['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $color ?>">
                                                <?= ucfirst($p['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // Initialize DataTables
        $(document).ready(function() {
            $('#tableRuangan').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                },
                pageLength: 10,
                order: [[0, 'asc']]
            });

            $('#tableSarpras').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                },
                pageLength: 10,
                order: [[0, 'asc']]
            });
        });
    </script>

</body>
</html>
