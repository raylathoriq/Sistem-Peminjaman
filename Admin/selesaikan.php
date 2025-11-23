<?php
session_start();
require 'config/config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    echo "
        <script>
        alert('Harus login terlebih dahulu');
        document.location.href = 'auth/login.php';
        </script>
    ";
    exit;
}

// Cek apakah ada parameter id
if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('ID peminjaman tidak ditemukan');
        document.location.href = 'data_peminjaman.php';
        </script>
    ";
    exit;
}

$id_peminjaman = $_GET['id'];

// Cek status peminjaman saat ini
$cek = mysqli_query($conn, "SELECT status FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'");
$data = mysqli_fetch_assoc($cek);

if (!$data) {
    echo "
        <script>
        alert('Data peminjaman tidak ditemukan');
        document.location.href = 'data_peminjaman.php';
        </script>
    ";
    exit;
}

// Hanya bisa update jika status adalah 'Diterima'
if ($data['status'] != 'Diterima') {
    echo "
        <script>
        alert('Status peminjaman harus Diterima untuk bisa diselesaikan');
        document.location.href = 'data_peminjaman.php';
        </script>
    ";
    exit;
}

// Update status menjadi Selesai
$update = mysqli_query($conn, "UPDATE peminjaman SET status = 'Selesai' WHERE id_peminjaman = '$id_peminjaman'");

if ($update) {
    // Kembalikan stok sarpras yang dipinjam
    $detail = mysqli_query($conn, "
        SELECT id_sarpras, jumlah_pinjam 
        FROM detail_peminjaman 
        WHERE id_peminjaman = '$id_peminjaman'
    ");

    while ($row = mysqli_fetch_assoc($detail)) {
        $id_sarpras = $row['id_sarpras'];
        $jumlah = $row['jumlah_pinjam'];
        
        // Tambahkan kembali stok sarpras
        mysqli_query($conn, "
            UPDATE sarpras 
            SET jumlah = jumlah + $jumlah 
            WHERE id_sarpras = '$id_sarpras'
        ");
    }

    echo "
        <script>
        alert('Peminjaman berhasil diselesaikan');
        document.location.href = 'data_peminjaman.php';
        </script>
    ";
} else {
    echo "
        <script>
        alert('Gagal menyelesaikan peminjaman');
        document.location.href = 'data_peminjaman.php';
        </script>
    ";
}
?>
