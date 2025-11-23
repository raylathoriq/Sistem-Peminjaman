<?php
require 'config/config.php'; // Pastikan ini benar

function getStokTersedia($id_sarpras) {
    global $conn;

    // Ambil jumlah total dari tabel sarpras
    $query_total = "SELECT jumlah FROM sarpras WHERE id_sarpras = '$id_sarpras'";
    $result_total = mysqli_query($conn, $query_total);
    $row_total = mysqli_fetch_assoc($result_total);
    $jumlah_total = $row_total['jumlah'];

    // Hitung jumlah yang sedang dipinjam (status Menunggu atau Diterima)
    $query_dipinjam = "
        SELECT SUM(dp.jumlah_pinjam) as jumlah_dipinjam
        FROM detail_peminjaman dp
        JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman
        WHERE dp.id_sarpras = '$id_sarpras' AND p.status IN ('Menunggu', 'Diterima')
    ";
    $result_dipinjam = mysqli_query($conn, $query_dipinjam);
    $row_dipinjam = mysqli_fetch_assoc($result_dipinjam);
    $jumlah_dipinjam = $row_dipinjam['jumlah_dipinjam'] ?? 0;

    // Hitung stok tersedia
    $stok_tersedia = $jumlah_total - $jumlah_dipinjam;

    return max(0, $stok_tersedia); // Pastikan tidak negatif
}

function getOrCreateUser($data, $role = null) {
    global $conn;

    // Cek apakah data user datang dari form POST
    if (isset($data['nim']) && isset($data['nama']) && isset($data['no_hp'])) {
        $nim   = htmlspecialchars($data['nim']);
        $nama  = htmlspecialchars($data['nama']);
        $no_hp = htmlspecialchars($data['no_hp']);
    }
    // Jika tidak, coba ambil dari session
    elseif (isset($_SESSION['user_data'])) {
        $nim   = htmlspecialchars($_SESSION['user_data']['nim']);
        $nama  = htmlspecialchars($_SESSION['user_data']['nama']);
        $no_hp = htmlspecialchars($_SESSION['user_data']['no_hp']);
    } else {
        // Jika tidak ada data di POST maupun session
        return false;
    }

    if (!$nim || !$nama || !$no_hp) {
        return false;
    }

    $cek = mysqli_query($conn, "SELECT id_user, nama, no_hp, role FROM user WHERE nim = '$nim'");

    if (mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);

        // Validasi: Nama dan No HP harus cocok dengan database
        if ($row['nama'] !== $nama || $row['no_hp'] !== $no_hp) {
            // Set error message in session
            $_SESSION['error_message'] = "NIM $nim sudah terdaftar atas nama \"{$row['nama']}\" dengan No HP \"{$row['no_hp']}\". Silakan gunakan data yang benar.";
            return false;
        }

        // Update role jika berbeda
        if ($role && $row['role'] !== $role) {
            mysqli_query($conn, "UPDATE user SET role = '$role' WHERE id_user = '{$row['id_user']}'");
        }

        // Jika cocok, kembalikan id_user milik NIM tersebut
        return $row['id_user'];
    } else {
        // User tidak ditemukan -> Buat user baru dengan data yang diberikan
        $role_sql = $role ? "'$role'" : "'Mahasiswa'"; // Default mahasiswa jika tidak ada role
        mysqli_query($conn, "INSERT INTO user (nim, nama, no_hp, role) VALUES ('$nim', '$nama', '$no_hp', $role_sql)");
        return mysqli_insert_id($conn);
    }
}



function tambahPeminjaman($data) {
    global $conn;

    // Ambil data dari POST
    $id_ruangan = isset($data['id_ruangan']) && !empty($data['id_ruangan']) ? $data['id_ruangan'] : null;
    $tgl_pinjam = $data['tanggal_pinjam'];
    $tgl_kembali = $data['tanggal_kembali'];
    $jenis_kegiatan = isset($data['jenis_kegiatan']) ? htmlspecialchars($data['jenis_kegiatan']) : 'Peminjaman Sarpras';
    
    // Ambil role dan jam peminjaman
    $role = null;
    $jam_peminjaman = null;
    $jam_selesai = null;
    
    if ($jenis_kegiatan === 'Kelas Pengganti') {
        $role = isset($data['role']) ? htmlspecialchars($data['role']) : null;
        $jam_peminjaman = isset($data['jam_peminjaman']) && !empty($data['jam_peminjaman']) ? $data['jam_peminjaman'] : null;
        $jam_selesai = isset($data['jam_selesai']) && !empty($data['jam_selesai']) ? $data['jam_selesai'] : null;
    } elseif ($jenis_kegiatan === 'Acara Ormawa') {
        $role = 'Mahasiswa'; // Otomatis mahasiswa untuk ormawa
    }

    // Ambil atau buat user dengan role
    $id_user = getOrCreateUser($data, $role);
    
    // Jika getOrCreateUser return false, berarti ada error
    if ($id_user === false) {
        return -3; // Error validasi user
    }

    // Cek bentrok hanya jika id_ruangan disediakan
    if ($id_ruangan && cekBentrok($id_ruangan, $tgl_pinjam, $tgl_kembali)) {
        return -1; // Bentrok
    }

    $namaFile = uploadFile();
    if ($namaFile === false) {
        return -2; // Error upload file
    }

    $created_at = date('Y-m-d H:i:s');

    // 1. Simpan ke tabel peminjaman
    $id_ruangan_sql = $id_ruangan ? "'$id_ruangan'" : 'NULL';
    $jam_peminjaman_sql = $jam_peminjaman ? "'$jam_peminjaman'" : 'NULL';
    $jam_selesai_sql = $jam_selesai ? "'$jam_selesai'" : 'NULL';

    $query_peminjaman = "INSERT INTO peminjaman 
                        (id_user, id_ruangan, tgl_pinjam, tgl_kembali, jenis_kegiatan, jam_peminjaman, jam_selesai, status, file, created_at)
                        VALUES 
                        ('$id_user', $id_ruangan_sql, '$tgl_pinjam', '$tgl_kembali', 
                         '$jenis_kegiatan', $jam_peminjaman_sql, $jam_selesai_sql, 'Menunggu', '$namaFile', '$created_at')";

    mysqli_query($conn, $query_peminjaman);

    // Ambil id_peminjaman yang baru saja dibuat
    $id_peminjaman = mysqli_insert_id($conn);

    // 2. Simpan detail peminjaman sarpras
    if (isset($data['sarpras_id']) && is_array($data['sarpras_id']) && count($data['sarpras_id']) > 0) {
        foreach ($data['sarpras_id'] as $id_sarpras) {
            $jumlah_key = 'jumlah_' . $id_sarpras;
            $jumlah = isset($data[$jumlah_key]) ? intval($data[$jumlah_key]) : 0;

            if ($jumlah > 0) {
                $query_detail = "INSERT INTO detail_peminjaman (id_peminjaman, id_sarpras, jumlah_pinjam)
                                 VALUES ('$id_peminjaman', '$id_sarpras', '$jumlah')";
                mysqli_query($conn, $query_detail);
            }
        }
    }

    return mysqli_affected_rows($conn);
}

// Fungsi lainnya (cekBentrok, uploadFile, getBookedDates) tetap seperti sebelumnya
// Pastikan fungsi-fungsi ini juga mengandung global $conn jika perlu

function cekBentrok($id_ruangan, $tgl_pinjam, $tgl_kembali) {
    global $conn;

    $query = "SELECT * FROM peminjaman 
              WHERE id_ruangan = '$id_ruangan'
              AND status IN ('Menunggu','Diterima')
              AND (
                    ('$tgl_pinjam' BETWEEN tgl_pinjam AND tgl_kembali)
                    OR ('$tgl_kembali' BETWEEN tgl_pinjam AND tgl_kembali)
                    OR (tgl_pinjam BETWEEN '$tgl_pinjam' AND '$tgl_kembali')
                  )";

    $result = mysqli_query($conn, $query);

    return mysqli_num_rows($result) > 0 ? true : false;
}

function uploadFile() {
    $uploadDir = "upload/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $namaFile = $_FILES['file']['name'] ?? '';
    $tmpName  = $_FILES['file']['tmp_name'] ?? '';
    $error    = $_FILES['file']['error'] ?? 4;

    if ($error === 4 || $namaFile === "") {
        return "";
    }

    $extValid = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ext, $extValid)) {
        return false;
    }

    $namaBaru = "KAK_" . time() . "." . $ext;

    if (move_uploaded_file($tmpName, $uploadDir . $namaBaru)) {
        return $namaBaru;
    } else {
        return false;
    }
}

function getBookedDates($id_ruangan) {
    global $conn;

    $query = "SELECT tgl_pinjam, tgl_kembali 
              FROM peminjaman
              WHERE id_ruangan = '$id_ruangan'
              AND status IN ('Menunggu','Diterima')";

    $result = mysqli_query($conn, $query);

    $booked = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $start = strtotime($row['tgl_pinjam']);
        $end   = strtotime($row['tgl_kembali']);

        while ($start <= $end) {
            $booked[] = date("Y-m-d", $start);
            $start = strtotime("+1 day", $start);
        }
    }

    return $booked; 
}




?>