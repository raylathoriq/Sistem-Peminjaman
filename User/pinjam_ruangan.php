<?php
require 'function/function.php';

$alert_message = '';
$alert_type = '';
$form_data = [];

// Ambil data gedung
$k = mysqli_query($conn,"SELECT * FROM gedung WHERE id_gedung = 1");
$khd = mysqli_fetch_assoc($k);

$d = mysqli_query($conn,"SELECT * FROM gedung WHERE id_gedung = 2");
$ds = mysqli_fetch_assoc($d);

// Pilihan gedung
$gedungDipilih = isset($_GET['gedung']) ? $_GET['gedung'] : 1; 
$ruangan = mysqli_query($conn, "SELECT * FROM ruangan WHERE id_gedung = $gedungDipilih");

// Cek apakah user sudah memilih ruangan
$id_ruangan = isset($_GET["id"]) ? $_GET["id"] : null;

$r = null;
$bookedDatesJS = [];
if ($id_ruangan) {
    $bookedDatesJS = getBookedDates($id_ruangan);
}

if ($id_ruangan) {
    $q = mysqli_query($conn,"SELECT * FROM ruangan WHERE id_ruangan = $id_ruangan");
    $r = mysqli_fetch_assoc($q);
    $bookedDates = getBookedDates($id_ruangan);
}

// Handle submit
if (isset($_POST["submit"])) {

    // Simpan data form
    $form_data = $_POST;

    // Ambil tanggal dari form
    $tgl_pinjam  = $_POST['tanggal_pinjam'];
    $tgl_kembali = $_POST['tanggal_kembali'];

    // Hari ini
    $hariIni = date('Y-m-d');

    // Maksimal 2 bulan dari hari ini
    $maxTanggal = date('Y-m-d', strtotime('+2 months'));

    // Validasi 1: tanggal tidak boleh di masa lalu
    if ($tgl_pinjam < $hariIni || $tgl_kembali < $hariIni) {
        $alert_message = 'Tanggal tidak boleh sebelum hari ini!';
        $alert_type = 'warning';
    }
    // Validasi 2: tanggal tidak boleh lebih dari 2 bulan dari hari ini
    elseif ($tgl_pinjam > $maxTanggal || $tgl_kembali > $maxTanggal) {
        $alert_message = 'Tanggal hanya boleh dipilih dalam 2 bulan ke depan!';
        $alert_type = 'warning';
    }
    // Validasi 3: tanggal kembali harus setelah tanggal pinjam
    elseif ($tgl_kembali < $tgl_pinjam) {
        $alert_message = 'Tanggal kembali tidak boleh sebelum tanggal pinjam!';
        $alert_type = 'warning';
    }
    else {
        // === Jika semua valid, lanjutkan proses simpan ===
        $result = tambahPeminjaman($_POST);

        if ($result == -1) {
            $alert_message = 'Tanggal bentrok! Silakan pilih tanggal lain.';
            $alert_type = 'danger';
        }
        elseif ($result == -3) {
            // Error validasi user
            if (isset($_SESSION['error_message'])) {
                $alert_message = $_SESSION['error_message'];
                unset($_SESSION['error_message']);
            } else {
                $alert_message = 'Data user tidak valid. Silakan periksa kembali NIM, Nama, dan No HP Anda.';
            }
            $alert_type = 'danger';
        }
        elseif ($result > 0) {
            $alert_message = 'Peminjaman berhasil diajukan!';
            $alert_type = 'success';
            $form_data = []; // Reset form
            // Redirect setelah 2 detik
            header("refresh:2;url=pinjam_ruangan.php");
        } else {
            $alert_message = 'Gagal mengajukan peminjaman!';
            $alert_type = 'danger';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Ruangan - FIK UPNVJ</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <?php include 'component/navbar.php'?>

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
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">Pinjam Ruangan</li>
                    </ol>
                </nav>
                <h2 class="fw-bold text-dark">
                    Peminjaman Ruangan
                </h2>
                <p class="text-muted">Pilih ruangan yang tersedia dan ajukan peminjaman</p>
            </div>
        </div>

        <!-- Filter Gedung -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <span class="fw-semibold text-dark">Pilih Gedung:</span>
                    <div class="btn-group" role="group">
                        <a href="?gedung=1" class="btn <?= $gedungDipilih == 1 ? 'btn-primary' : 'btn-outline-primary' ?>">
                            <?= $khd['nama_gedung']; ?>
                        </a>
                        <a href="?gedung=2" class="btn <?= $gedungDipilih == 2 ? 'btn-primary' : 'btn-outline-primary' ?>">
                            <?= $ds['nama_gedung']; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- List Ruangan -->
        <div class="row g-4">
            <?php foreach($ruangan as $rgn):?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <!-- Card Image -->
                    <img src="assets/img/lab.jpg" 
                         class="card-img-top" 
                         alt="<?= $rgn['nama_ruangan'] ?>"
                         style="height: 200px; object-fit: cover;">
                    
                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold mb-2"><?= $rgn['nama_ruangan'] ?></h5>
                        <p class="text-muted mb-3">
                            
                            Kapasitas: <strong><?= $rgn['kapasitas'] ?> Orang</strong>
                        </p>
                        <p class="text-muted small mb-0">
                            
                            <?= $gedungDipilih == 1 ? $khd['nama_gedung'] : $ds['nama_gedung'] ?>
                        </p>
                    </div>
                    
                    <!-- Card Footer -->
                    <div class="card-footer bg-white border-0 pt-0">
                        <button class="btn btn-primary w-100" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalRuangan"
                                data-id="<?= $rgn['id_ruangan'] ?>"
                                data-nama="<?= $rgn['nama_ruangan'] ?>"
                                data-kapasitas="<?= $rgn['kapasitas'] ?>">
                            <i class="bi bi-calendar-check me-2"></i>Ajukan Peminjaman
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach;?>
        </div>

    </div>

    <!-- MODAL -->
    <div class="modal fade" id="modalRuangan" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="modalTitle">
                        Form Peminjaman Ruangan
                    </h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">

                    <!-- Alert Notification in Modal -->
                    <?php if($alert_message && !empty($form_data)): ?>
                    <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show" role="alert">
                        <i class="bi bi-<?= $alert_type == 'success' ? 'check-circle' : ($alert_type == 'warning' ? 'exclamation-triangle' : 'x-circle') ?>-fill me-2"></i>
                        <strong><?= $alert_type == 'success' ? 'Berhasil!' : ($alert_type == 'warning' ? 'Perhatian!' : 'Gagal!') ?></strong> <?= $alert_message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                        <i class="bi bi-info-circle fs-5 me-2"></i>
                        <div>
                            <strong>Informasi:</strong> Tanggal yang berwarna merah sudah dipesan. Pilih tanggal lain.
                        </div>
                    </div>

                    <form id="formPinjam" method="post" enctype="multipart/form-data">
                        <!-- Hidden input untuk id_ruangan -->
                        <input type="hidden" name="id_ruangan" id="modalIdRuangan" value="">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    NIM/NIP
                                </label>
                                <input type="text" class="form-control" name="nim" placeholder="Masukkan NIM" value="<?= htmlspecialchars($form_data['nim'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                   Nama Lengkap
                                </label>
                                <input type="text" class="form-control" name="nama" placeholder="Masukkan nama lengkap" value="<?= htmlspecialchars($form_data['nama'] ?? '') ?>" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    No Handphone
                                </label>
                                <input type="number" class="form-control" id="noHp" name="no_hp" placeholder="628xxxxxxxxxx" value="<?= htmlspecialchars($form_data['no_hp'] ?? '') ?>" required>
                                <small class="text-muted">Format: 628xxxxxxxxxx</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Tanggal Peminjaman
                                </label>
                                <input type="text" class="form-control" id="tanggalPinjam" name="tanggal_pinjam" placeholder="Pilih tanggal" value="<?= htmlspecialchars($form_data['tanggal_pinjam'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Tanggal Kembali
                                </label>
                                <input type="text" class="form-control" id="tanggalKembali" name="tanggal_kembali" placeholder="Pilih tanggal" value="<?= htmlspecialchars($form_data['tanggal_kembali'] ?? '') ?>" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Jenis Kegiatan
                                </label>
                                <select class="form-select" name="jenis_kegiatan" id="jenisKegiatan" required>
                                    <option value="">Pilih Jenis Kegiatan</option>
                                    <option value="Kelas Pengganti" <?= (isset($form_data['jenis_kegiatan']) && $form_data['jenis_kegiatan'] == 'Kelas Pengganti') ? 'selected' : '' ?>>Kelas Pengganti</option>
                                    <option value="Acara Ormawa" <?= (isset($form_data['jenis_kegiatan']) && $form_data['jenis_kegiatan'] == 'Acara Ormawa') ? 'selected' : '' ?>>Acara Ormawa</option>
                                </select>
                            </div>

                            <div class="col-12" id="roleField" style="display: none;">
                                <label class="form-label fw-semibold">
                                    Role
                                </label>
                                <select class="form-select" name="role" id="roleSelect">
                                    <option value="">Pilih Role</option>
                                    <option value="Dosen" <?= (isset($form_data['role']) && $form_data['role'] == 'Dosen') ? 'selected' : '' ?>>Dosen</option>
                                    <option value="Mahasiswa" <?= (isset($form_data['role']) && $form_data['role'] == 'Mahasiswa') ? 'selected' : '' ?>>Mahasiswa</option>
                                </select>
                            </div>

                            <div class="col-md-6" id="jamMulaiField" style="display: none;">
                                <label class="form-label fw-semibold">
                                    Jam Mulai
                                </label>
                                <input type="time" class="form-control" name="jam_peminjaman" id="jamPeminjaman" value="<?= htmlspecialchars($form_data['jam_peminjaman'] ?? '') ?>">
                                <small class="text-muted">Contoh: 08:00</small>
                            </div>

                            <div class="col-md-6" id="jamSelesaiField" style="display: none;">
                                <label class="form-label fw-semibold">
                                    Jam Selesai
                                </label>
                                <input type="time" class="form-control" name="jam_selesai" id="jamSelesai" value="<?= htmlspecialchars($form_data['jam_selesai'] ?? '') ?>">
                                <small class="text-muted">Contoh: 10:00</small>
                            </div>

                            <div class="col-12" id="buktiFile" style="display: none;">
                                <label class="form-label fw-semibold">
                                   Upload KAK
                                </label>
                                <input type="file" class="form-control" name="file">
                                <small class="text-muted">Format: PDF, JPG, PNG (Max 2MB)</small>
                            </div>

                            <!-- Hidden role for Ormawa -->
                            <input type="hidden" name="role_ormawa" id="roleOrmawa" value="">
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button class="btn btn-primary btn-lg" name="submit">
                                Ajukan Peminjaman
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        // Siapkan data bookedDates untuk setiap ruangan
        const roomBookedDates = {};

        <?php foreach($ruangan as $rgn): ?>
            roomBookedDates[<?= $rgn['id_ruangan'] ?>] = <?= json_encode(getBookedDates($rgn['id_ruangan'])) ?>;
        <?php endforeach; ?>

        document.querySelectorAll('[data-bs-target="#modalRuangan"]').forEach(btn => {
            btn.addEventListener('click', () => {

                const id = btn.dataset.id;
                const nama = btn.dataset.nama;
                const kapasitas = btn.dataset.kapasitas;

                // Isi id_ruangan ke input hidden
                document.getElementById("modalIdRuangan").value = id;
                document.getElementById("modalTitle").innerHTML = `<i class="bi bi-door-open me-2"></i>${nama}`;

                // Destroy sebelumnya
                if (window.fp1) window.fp1.destroy();
                if (window.fp2) window.fp2.destroy();

                // Ambil booked dates dari variabel JavaScript
                const bookedDates = roomBookedDates[id] || [];

                // Tanggal Pinjam
                window.fp1 = flatpickr("#tanggalPinjam", {
                    dateFormat: "Y-m-d",
                    minDate: "today",
                    maxDate: new Date().fp_incr(60),
                    disable: bookedDates,
                    onDayCreate(_, __, ___, day) {
                        const y = day.dateObj.getFullYear();
                        const m = ("0" + (day.dateObj.getMonth() + 1)).slice(-2);
                        const d = ("0" + day.dateObj.getDate()).slice(-2);
                        const str = `${y}-${m}-${d}`;

                        if (bookedDates.includes(str)) {
                            day.classList.add("bg-danger", "text-white");
                            day.title = "Tanggal sudah dipesan";
                        }
                    }
                });

                // Tanggal kembali
                window.fp2 = flatpickr("#tanggalKembali", {
                    dateFormat: "Y-m-d",
                    minDate: "today",
                    maxDate: new Date().fp_incr(60),
                    disable: bookedDates,
                    onDayCreate(_, __, ___, day) {
                        const y = day.dateObj.getFullYear();
                        const m = ("0" + (day.dateObj.getMonth() + 1)).slice(-2);
                        const d = ("0" + day.dateObj.getDate()).slice(-2);
                        const str = `${y}-${m}-${d}`;

                        if (bookedDates.includes(str)) {
                            day.classList.add("bg-danger", "text-white");
                            day.title = "Tanggal sudah dipesan";
                        }
                    }
                });

                // Handle jenis kegiatan change
                document.getElementById("jenisKegiatan").onchange = function() {
                    const jenisKegiatan = this.value;
                    const roleField = document.getElementById("roleField");
                    const roleSelect = document.getElementById("roleSelect");
                    const jamMulaiField = document.getElementById("jamMulaiField");
                    const jamSelesaiField = document.getElementById("jamSelesaiField");
                    const jamMulaiInput = document.getElementById("jamPeminjaman");
                    const jamSelesaiInput = document.getElementById("jamSelesai");
                    const buktiFileDiv = document.getElementById("buktiFile");
                    const fileInput = buktiFileDiv.querySelector('input[type="file"]');
                    const roleOrmawa = document.getElementById("roleOrmawa");

                    if (jenisKegiatan === "Kelas Pengganti") {
                        // Tampilkan role dan jam
                        roleField.style.display = "block";
                        roleSelect.setAttribute('required', '');
                        jamMulaiField.style.display = "block";
                        jamMulaiInput.setAttribute('required', '');
                        jamSelesaiField.style.display = "block";
                        jamSelesaiInput.setAttribute('required', '');
                        
                        // Sembunyikan upload file
                        buktiFileDiv.style.display = "none";
                        fileInput.removeAttribute('required');
                        
                        // Reset role ormawa
                        roleOrmawa.value = "";
                    } 
                    else if (jenisKegiatan === "Acara Ormawa") {
                        // Sembunyikan role dan jam
                        roleField.style.display = "none";
                        roleSelect.removeAttribute('required');
                        jamMulaiField.style.display = "none";
                        jamMulaiInput.removeAttribute('required');
                        jamSelesaiField.style.display = "none";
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
                        jamMulaiField.style.display = "none";
                        jamMulaiInput.removeAttribute('required');
                        jamSelesaiField.style.display = "none";
                        jamSelesaiInput.removeAttribute('required');
                        buktiFileDiv.style.display = "none";
                        fileInput.removeAttribute('required');
                        roleOrmawa.value = "";
                    }
                };
            });
        });

        // NO HP auto ubah ke format 62
        document.addEventListener("DOMContentLoaded", function () {
            const inputHP = document.getElementById("noHp");

            if (inputHP) {
                inputHP.addEventListener("input", function () {
                    let nomor = inputHP.value;

                    nomor = nomor.replace(/[^0-9]/g, "");

                    if (nomor.startsWith("0")) {
                        nomor = "62" + nomor.substring(1);
                    }

                    if (nomor.length > 15) {
                        nomor = nomor.substring(0, 15);
                    }

                    inputHP.value = nomor;
                });
            }

            // Auto show fields based on jenis kegiatan on page load
            const jenisKegiatan = document.getElementById("jenisKegiatan");
            
            if (jenisKegiatan && jenisKegiatan.value) {
                // Trigger change event to show appropriate fields
                jenisKegiatan.dispatchEvent(new Event('change'));
            }
        });

        <?php if(!empty($form_data)): ?>
        // Auto open modal if there's form data (validation error)
        document.addEventListener("DOMContentLoaded", function() {
            // Find the room that was selected
            const idRuangan = "<?= $form_data['id_ruangan'] ?? '' ?>";
            if (idRuangan) {
                const roomCard = document.querySelector(`[data-id="${idRuangan}"]`);
                if (roomCard) {
                    roomCard.click();
                }
            }
        });
        <?php endif; ?>

    </script>

</body>
</html>
