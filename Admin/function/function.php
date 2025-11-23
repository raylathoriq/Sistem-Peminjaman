<?php
    require 'config/config.php';
    
        function tambahRuangan($data){
            global $conn;

            $nama_ruangan = htmlspecialchars($data['nama_ruangan']);
            $kapasitas    = htmlspecialchars($data['kapasitas']);
            $gedung       = htmlspecialchars($data['gedung']);

            
            $queryCek = "SELECT * FROM ruangan 
                        WHERE nama_ruangan = '$nama_ruangan' 
                        AND id_gedung = '$gedung'";

            $result = mysqli_query($conn, $queryCek);

            if (mysqli_num_rows($result) > 0) {
            
                echo "<script>alert('Nama ruangan sudah ada di gedung ini!');</script>";
                return 0; 
            }

            
            mysqli_query($conn, 
                "INSERT INTO ruangan VALUES('', '$gedung', '$nama_ruangan', '$kapasitas')"
            );

            return mysqli_affected_rows($conn);
        }


        function updateRuangan($data){
            global $conn;
            $nama_ruangan = htmlspecialchars($data['nama_ruangan']);
            $kapasitas = htmlspecialchars($data['kapasitas']);

            mysqli_query($conn,"UPDATE ruangan set nama_ruangan ='$nama_ruangan',kapasitas ='$kapasitas' WHERE id_ruangan = '$_POST[id_ruangan]'");

            return mysqli_affected_rows($conn);
        }

        function deleteRuangan($id){
            global $conn;
            mysqli_query($conn,"DELETE FROM ruangan WHERE id_ruangan = '$id'");

            return mysqli_affected_rows($conn);
        }

        function tambahSarpras($data){
            global $conn; 

            $nama_sarpras = htmlspecialchars($data['nama_sarpras']);
            $jumlah       = htmlspecialchars($data['jumlah']);

            $nama_lower = strtolower($nama_sarpras);

            $cek = mysqli_query($conn, 
                "SELECT * FROM sarpras WHERE LOWER(nama_sarpras) = '$nama_lower'"
            );

            if (mysqli_num_rows($cek) > 0) {
                return -1; 
            }

            
            mysqli_query($conn,"INSERT INTO sarpras (nama_sarpras, jumlah) 
                                VALUES ('$nama_sarpras', '$jumlah')");

            return mysqli_affected_rows($conn);
        }


        function updateSarpras($data){
            global $conn;
            $nama_sarpras = htmlspecialchars($data['nama_sarpras']);
            $jumlah = htmlspecialchars($data['jumlah']);

            mysqli_query($conn,"UPDATE sarpras set nama_sarpras ='$nama_sarpras',jumlah ='$jumlah' WHERE id_sarpras = '$_POST[id_sarpras]'");

            return mysqli_affected_rows($conn);
        }

        function deleteSarpras($id){
            global $conn;
            mysqli_query($conn,"DELETE FROM sarpras WHERE id_sarpras = '$id'");

            return mysqli_affected_rows($conn);
        }


?>