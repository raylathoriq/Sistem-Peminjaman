<?php
require 'function/function.php';
session_start();


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("ID peminjaman tidak valid.");
}


mysqli_query($conn, "UPDATE peminjaman SET status='Diterima' WHERE id_peminjaman='$id'");


$query = "
    SELECT 
        p.id_peminjaman,
        p.tgl_pinjam,
        p.tgl_kembali,
        u.nama,
        u.no_hp
    FROM peminjaman p
    JOIN user u USING(id_user)
    WHERE p.id_peminjaman = '$id'
";
$result = mysqli_query($conn, $query);
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data peminjaman tidak ditemukan.");
}


$wa = preg_replace('/\D/', '', $data['no_hp']); 
$deviceNumber = "6289533207105";

if ($wa == $deviceNumber) {
    header("Location: data_peminjaman.php?warning=same-number");
    exit();
}


$message = "Halo *{$data['nama']}* 👋\n\n"
         . "Peminjaman Anda dengan ID *P-#{$id}* telah *DISETUJUI*.\n\n"
         . "Tanggal:\n📅 {$data['tgl_pinjam']} s/d {$data['tgl_kembali']}\n\n"
         . "*Mohon untuk mengirimkan bukti foto pengembalian ruangan/sarpras ke nomor ini*.\n\n"
         . "Terima kasih.";


$token = "Cu7mcr5bs5ZxKuogKkuR";


$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.fonnte.com/send",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode([
        'target'  => $wa,
        'message' => $message
    ]),
    CURLOPT_HTTPHEADER => [
        "Authorization: $token",
        "Content-Type: application/json"
    ],
]);

$response = curl_exec($curl);
if ($response === false) {
    $error = curl_error($curl);
    curl_close($curl);
    die("cURL Error: $error");
}

curl_close($curl);


header("Location: data_peminjaman.php?success=1");
exit();
?>
