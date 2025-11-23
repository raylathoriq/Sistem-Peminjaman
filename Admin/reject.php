<?php
require 'function/function.php';
session_start();


function sendWA($number, $message) {
    $token = "Cu7mcr5bs5ZxKuogKkuR";
    $number = preg_replace('/\D/', '', $number);
    if (empty($number)) return ['success' => false, 'error' => 'Nomor WA kosong'];

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode([
            'target'  => $number,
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
        return ['success' => false, 'error' => $error];
    }
    curl_close($curl);
    return ['success' => true, 'response' => $response];
}


$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$alasan = isset($_POST['alasan']) ? trim($_POST['alasan']) : '';

if ($id <= 0 || empty($alasan)) {
    header("Location: data_peminjaman.php?error=invalid-input");
    exit();
}


$query = "
    SELECT 
        p.id_peminjaman,
        u.nama,
        u.no_hp
    FROM peminjaman p
    JOIN user u USING(id_user)
    WHERE p.id_peminjaman = '$id'
";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
if (!$data) {
    header("Location: data_peminjaman.php?error=data-not-found");
    exit();
}


mysqli_query($conn, "UPDATE peminjaman SET status='Ditolak' WHERE id_peminjaman='$id'");


$message = "Halo *{$data['nama']}* 👋\n\n"
         . "Pengajuan peminjaman Anda dengan ID *P-{$id}* *DITOLAK*.\n\n"
         . "Alasan:\n{$alasan}\n\n"
         . "Silakan lengkapi data kembali.";


$waResult = sendWA($data['no_hp'], $message);


if ($waResult['success']) {
    header("Location: data_peminjaman.php?success=reject");
} else {
    header("Location: data_peminjaman.php?error=" . urlencode($waResult['error']));
}
exit();
?>
