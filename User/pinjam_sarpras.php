<?php
session_start();
require 'function/function.php';

$alert_message = '';
$alert_type = '';
$form_data = [];

// ======================= PROSES SUBMIT ======================= //
if (isset($_POST['submit_peminjaman'])) {

    // Simpan data form untuk dipertahankan jika error
    $form_data = $_POST;

    // Validasi: Harus memilih minimal 1 sarpras
    if (!isset($_POST['sarpras_id']) || empty($_POST['sarpras_id'])) {
        $alert_message = 'Anda harus memilih minimal satu sarpras!';
        $alert_type = 'warning';
    }
    // Validasi: Tanggal kembali tidak boleh sebelum tanggal pinjam
    elseif ($_POST['tanggal_kembali'] < $_POST['tanggal_pinjam']) {
        $alert_message = 'Tanggal kembali tidak boleh sebelum tanggal pinjam!';
        $alert_type = 'warning';
    }
    else {
        $data_peminjaman = [
            'nim' => $_POST['nim'],
            'nama' => $_POST['nama'],
            'no_hp' => $_POST['no_hp'],
            'id_ruangan' => null,
            'tanggal_pinjam' => $_POST['tanggal_pinjam'],
            'tanggal_kembali' => $_POST['tanggal_kembali'],
            'jenis_kegiatan' => $_POST['jenis_kegiatan'],
            'file' => $_FILES['file']
        ];

        if (isset($_POST['sarpras_id'])) {
            $data_peminjaman['sarpras_id'] = $_POST['sarpras_id'];

            foreach ($_POST['sarpras_id'] as $id) {
                $key = "jumlah_$id";
                $data_peminjaman[$key] = $_POST[$key] ?? 0;
            }
        }

        $result = tambahPeminjaman($data_peminjaman);

        if ($result > 0) {
            $alert_message = 'Peminjaman berhasil diajukan!';
            $alert_type = 'success';
            $form_data = []; // Reset form data jika berhasil
            // Redirect setelah 2 detik
            header("refresh:2;url=pinjam_sarpras.php");
        } elseif ($result == -3) {
            // Error validasi user (NIM sudah terdaftar dengan data berbeda)
            if (isset($_SESSION['error_message'])) {
                $alert_message = $_SESSION['error_message'];
                unset($_SESSION['error_message']);
            } else {
                $alert_message = 'Data user tidak valid. Silakan periksa kembali NIM, Nama, dan No HP Anda.';
            }
            $alert_type = 'danger';
        } else {
            $alert_message = 'Gagal mengajukan peminjaman. Silakan coba lagi.';
            $alert_type = 'danger';
        }
    }
}

// ======================= AMBIL DATA SARPRAS ======================= //
$sarpras_list = [];
$sarpras_query = mysqli_query($conn, "SELECT * FROM sarpras ORDER BY nama_sarpras");
while ($s = mysqli_fetch_assoc($sarpras_query)) {
    $s['jumlah_tersedia'] = getStokTersedia($s['id_sarpras']);
    $sarpras_list[] = $s;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Sarpras - FIK UPN Veteran Jakarta</title>
    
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
        
        <!-- Alert Success (only show outside modal if success) -->
        <?php if($alert_message && $alert_type == 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Berhasil!</strong> <?= $alert_message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-md-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">Pinjam Sarpras</li>
                    </ol>
                </nav>
                <h2 class="fw-bold text-dark">
                   Peminjaman Sarana Prasarana
                </h2>
                <p class="text-muted">Pilih sarpras yang ingin Anda pinjam dari daftar di bawah ini</p>
            </div>
            <div class="col-md-4 text-md-end d-flex align-items-end justify-content-md-end">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPeminjaman">
                    Ajukan Peminjaman
                </button>
            </div>
        </div>
        
        <!-- Info Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 me-3">
                                <i class="bi bi-box-seam fs-2"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1">Total Sarpras</h6>
                                <h3 class="mb-0 fw-bold"><?= count($sarpras_list) ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 me-3">
                                <i class="bi bi-check-circle fs-2"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1">Tersedia</h6>
                                <h3 class="mb-0 fw-bold">
                                    <?php 
                                        $tersedia = 0;
                                        foreach($sarpras_list as $s) {
                                            if($s['jumlah_tersedia'] > 0) $tersedia++;
                                        }
                                        echo $tersedia;
                                    ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3 me-3">
                                <i class="bi bi-x-circle fs-2"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1">Tidak Tersedia</h6>
                                <h3 class="mb-0 fw-bold"><?= count($sarpras_list) - $tersedia ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-table me-2"></i>Daftar Sarana Prasarana
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="sarprasTable" class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Sarpras</th>
                                <th>Jumlah Total</th>
                                <th>Jumlah Tersedia</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($sarpras_list as $s): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="fw-semibold"><?= $s['nama_sarpras'] ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-secondary"><?= $s['jumlah'] ?></span></td>
                                    <td><span class="badge bg-info"><?= $s['jumlah_tersedia'] ?></span></td>
                                    <td>
                                        <?php if($s['jumlah_tersedia'] > 0): ?>
                                            <span class="badge bg-success">
                                                Tersedia
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                               Habis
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

    <!-- Modal Form Peminjaman -->
    <div class="modal fade" id="modalPeminjaman" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content" style="max-height: 90vh; overflow-y: auto;">
                <form method="post" enctype="multipart/form-data">
                    
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="bi bi-clipboard-check me-2"></i>Form Peminjaman Sarpras
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        
                        <!-- Alert Notification in Modal -->
                        <?php if($alert_message && !empty($form_data)): ?>
                        <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show" role="alert">
                            <i class="bi bi-<?= $alert_type == 'success' ? 'check-circle' : ($alert_type == 'warning' ? 'exclamation-triangle' : 'x-circle') ?>-fill me-2"></i>
                            <strong><?= $alert_type == 'success' ? 'Berhasil!' : ($alert_type == 'warning' ? 'Perhatian!' : 'Gagal!') ?></strong> <?= $alert_message ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Data Peminjam -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-primary mb-3">
                                Data Peminjam
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
                                    <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" value="<?= htmlspecialchars($form_data['nim'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama" value="<?= htmlspecialchars($form_data['nama'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">No HP <span class="text-danger">*</span></label>
                                    <input type="number" name="no_hp" id="noHp" class="form-control" placeholder="62xxxxxxxxxx" value="<?= htmlspecialchars($form_data['no_hp'] ?? '') ?>" required>
                                    <small class="text-muted">Format: 628xxxxxxxxx</small>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Peminjaman -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-primary mb-3">
                                Detail Peminjaman
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Pinjam <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_pinjam" class="form-control" value="<?= htmlspecialchars($form_data['tanggal_pinjam'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Kembali <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_kembali" class="form-control" value="<?= htmlspecialchars($form_data['tanggal_kembali'] ?? '') ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Jenis Kegiatan <span class="text-danger">*</span></label>
                            <select name="jenis_kegiatan" id="jenisKegiatan" class="form-select" required>
                                <option value="">Pilih Jenis Kegiatan</option>
                                <option value="Kelas Pengganti" <?= (isset($form_data['jenis_kegiatan']) && $form_data['jenis_kegiatan'] == 'Kelas Pengganti') ? 'selected' : '' ?>>Kelas Pengganti</option>
                                <option value="Acara Ormawa" <?= (isset($form_data['jenis_kegiatan']) && $form_data['jenis_kegiatan'] == 'Acara Ormawa') ? 'selected' : '' ?>>Acara Ormawa</option>
                            </select>
                        </div>

                        <div class="mb-4" id="roleField" style="display: none;">
                            <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                            <select name="role" id="roleSelect" class="form-select">
                                <option value="">Pilih Role</option>
                                <option value="Dosen" <?= (isset($form_data['role']) && $form_data['role'] == 'Dosen') ? 'selected' : '' ?>>Dosen</option>
                                <option value="Mahasiswa" <?= (isset($form_data['role']) && $form_data['role'] == 'Mahasiswa') ? 'selected' : '' ?>>Mahasiswa</option>
                            </select>
                        </div>

                        <div class="row mb-4" id="jamFields" style="display: none;">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" name="jam_peminjaman" id="jamPeminjaman" class="form-control" value="<?= htmlspecialchars($form_data['jam_peminjaman'] ?? '') ?>">
                                <small class="text-muted">Contoh: 08:00</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" name="jam_selesai" id="jamSelesai" class="form-control" value="<?= htmlspecialchars($form_data['jam_selesai'] ?? '') ?>">
                                <small class="text-muted">Contoh: 10:00</small>
                            </div>
                        </div>

                        <div class="mb-4" id="buktiFile" style="display: none;">
                            <label class="form-label fw-semibold">Upload KAK <span class="text-danger">*</span></label>
                            <input type="file" name="file" class="form-control">
                            <small class="text-muted">Format: PDF, JPG, PNG (Max 2MB)</small>
                        </div>

                        <!-- Hidden role for Ormawa -->
                        <input type="hidden" name="role_ormawa" id="roleOrmawa" value="">

                        <!-- Pilih Sarpras -->
                        <div>
                            <h6 class="fw-bold text-primary mb-3">
                                Pilih Sarpras
                            </h6>
                            
                            <div class="mb-3">
                                <input type="text" id="searchSarpras" class="form-control form-control-lg" placeholder="Cari sarpras...">
                            </div>

                            <div id="sarprasContainer" class="border rounded p-3 bg-light" style="max-height: 350px; overflow-y: auto;">
                                <?php foreach ($sarpras_list as $s): 
                                    $is_checked = isset($form_data['sarpras_id']) && in_array($s['id_sarpras'], $form_data['sarpras_id']);
                                    $jumlah_value = isset($form_data['jumlah_'.$s['id_sarpras']]) ? $form_data['jumlah_'.$s['id_sarpras']] : 1;
                                ?>
                                    <div class="card mb-2 sarpras-item <?= ($s['jumlah_tersedia'] <= 0 ? 'opacity-50' : '') ?>" 
                                         data-name="<?= strtolower($s['nama_sarpras']) ?>">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-start">
                                                <div class="form-check me-3">
                                                    <input 
                                                        class="form-check-input" 
                                                        type="checkbox" 
                                                        name="sarpras_id[]" 
                                                        value="<?= $s['id_sarpras'] ?>"
                                                        id="sarpras<?= $s['id_sarpras'] ?>"
                                                        <?= ($s['jumlah_tersedia'] <= 0 ? "disabled" : "") ?>
                                                        <?= $is_checked ? 'checked' : '' ?>
                                                    >
                                                </div>
                                                <div class="flex-grow-1">
                                                    <label class="form-check-label fw-semibold" for="sarpras<?= $s['id_sarpras'] ?>">
                                                        <?= $s['nama_sarpras'] ?>
                                                    </label>
                                                    
                                                    <?php if ($s['jumlah_tersedia'] <= 0): ?>
                                                        <span class="badge bg-danger ms-2">Habis</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success ms-2">Tersedia: <?= $s['jumlah_tersedia'] ?></span>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($s['jumlah_tersedia'] > 0): ?>
                                                        <div class="mt-2">
                                                            <label class="form-label small mb-1">Jumlah:</label>
                                                            <input type="number"
                                                                name="jumlah_<?= $s['id_sarpras'] ?>"
                                                                class="form-control form-control-sm"
                                                                style="width:100px"
                                                                min="1"
                                                                max="<?= $s['jumlah_tersedia'] ?>"
                                                                value="<?= $jumlah_value ?>"
                                                            >
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" name="submit_peminjaman" class="btn btn-primary">
                           Ajukan Peminjaman
                        </button>
                    </div>

                </form>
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
        // Initialize DataTable
        $(document).ready(function() {
            $('#sarprasTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                },
                pageLength: 10,
                order: [[1, 'asc']],
                columnDefs: [
                    { orderable: false, targets: 0 }
                ]
            });
        });

        // Search Sarpras in Modal
        document.getElementById("searchSarpras").addEventListener("keyup", function() {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll(".sarpras-item").forEach(item => {
                const name = item.getAttribute("data-name");
                item.style.display = name.includes(keyword) ? "" : "none";
            });
        });

        // Validation: Must select at least one sarpras and date validation
        document.querySelector("form").addEventListener("submit", function(e) {
            // Remove previous alerts
            const existingAlerts = document.querySelectorAll('#modalPeminjaman .modal-body .alert');
            existingAlerts.forEach(alert => alert.remove());

            const checked = document.querySelectorAll("input[name='sarpras_id[]']:checked");
            const tanggalPinjam = document.querySelector("input[name='tanggal_pinjam']").value;
            const tanggalKembali = document.querySelector("input[name='tanggal_kembali']").value;
            
            let errorMessage = '';

            // Validasi checkbox
            if (checked.length === 0) {
                errorMessage = 'Anda harus memilih minimal satu sarpras.';
            }
            // Validasi tanggal
            else if (tanggalKembali < tanggalPinjam) {
                errorMessage = 'Tanggal kembali tidak boleh sebelum tanggal pinjam.';
            }

            if (errorMessage) {
                e.preventDefault();
                
                // Show Bootstrap alert
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-warning alert-dismissible fade show';
                alertDiv.innerHTML = `
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Perhatian!</strong> ${errorMessage}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                const modalBody = document.querySelector('#modalPeminjaman .modal-body');
                modalBody.insertBefore(alertDiv, modalBody.firstChild);
                
                // Scroll to top of modal
                document.querySelector('#modalPeminjaman .modal-content').scrollTop = 0;
                
                return false;
            }
        });

        <?php if($alert_type == 'danger' && !empty($form_data)): ?>
        // Auto open modal if there's an error to show retained form data
        var myModal = new bootstrap.Modal(document.getElementById('modalPeminjaman'));
        myModal.show();
        <?php endif; ?>

        // NO HP auto ubah ke format 62
        document.addEventListener("DOMContentLoaded", function () {
            const inputHP = document.getElementById("noHp");

            if (inputHP) {
                inputHP.addEventListener("input", function () {
                    let nomor = inputHP.value;

                    // Hapus semua karakter non-digit
                    nomor = nomor.replace(/[^0-9]/g, "");

                    // Jika dimulai dengan 0, ganti dengan 62
                    if (nomor.startsWith("0")) {
                        nomor = "62" + nomor.substring(1);
                    }

                    // Maksimal 15 digit
                    if (nomor.length > 15) {
                        nomor = nomor.substring(0, 15);
                    }

                    inputHP.value = nomor;
                });
            }

            // Handle jenis kegiatan change
            const jenisKegiatan = document.getElementById("jenisKegiatan");
            const roleField = document.getElementById("roleField");
            const roleSelect = document.getElementById("roleSelect");
            const jamField = document.getElementById("jamField");
            const jamInput = document.getElementById("jamPeminjaman");
            const buktiFileDiv = document.getElementById("buktiFile");
            const fileInput = buktiFileDiv.querySelector('input[type="file"]');
            const roleOrmawa = document.getElementById("roleOrmawa");

            // Check on page load if form data exists
            if (jenisKegiatan.value) {
                handleJenisKegiatanChange(jenisKegiatan.value);
            }

            function handleJenisKegiatanChange(value) {
                const jamFields = document.getElementById("jamFields");
                const jamMulaiInput = document.getElementById("jamPeminjaman");
                const jamSelesaiInput = document.getElementById("jamSelesai");
                
                if (value === "Kelas Pengganti") {
                    // Tampilkan role dan jam
                    roleField.style.display = "block";
                    roleSelect.setAttribute('required', '');
                    jamFields.style.display = "block";
                    jamMulaiInput.setAttribute('required', '');
                    jamSelesaiInput.setAttribute('required', '');
                    
                    // Sembunyikan upload file
                    buktiFileDiv.style.display = "none";
                    fileInput.removeAttribute('required');
                    
                    // Reset role ormawa
                    roleOrmawa.value = "";
                } 
                else if (value === "Acara Ormawa") {
                    // Sembunyikan role dan jam
                    roleField.style.display = "none";
                    roleSelect.removeAttribute('required');
                    jamFields.style.display = "none";
                    jamMulaiInput.removeAttribute('required');
                    jamSelesaiInput.removeAttribute('required');
                    
                    // Tampilkan upload file
                    buktiFileDiv.style.display = "block";
                    fileInput.setAttribute('required', '');
                    
                    // Set role otomatis mahasiswa
                    roleOrmawa.value = "Mahasiswa";
                }
                else {
                    // Reset semua
                    roleField.style.display = "none";
                    roleSelect.removeAttribute('required');
                    jamFields.style.display = "none";
                    jamMulaiInput.removeAttribute('required');
                    jamSelesaiInput.removeAttribute('required');
                    buktiFileDiv.style.display = "none";
                    fileInput.removeAttribute('required');
                    roleOrmawa.value = "";
                }
            }

            // Event listener untuk perubahan jenis kegiatan
            jenisKegiatan.addEventListener('change', function() {
                handleJenisKegiatanChange(this.value);
            });

            jenisKegiatan.addEventListener("change", function() {
                if (this.value === "Acara Ormawa") {
                    buktiFileDiv.style.display = "block";
                    fileInput.setAttribute('required', '');
                } else {
                    buktiFileDiv.style.display = "none";
                    fileInput.removeAttribute('required');
                }
            });
        });
    </script>

</body>
</html>
