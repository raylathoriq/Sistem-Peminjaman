<?php
require "function/function.php";
$id = $_GET['id'];

if(deleteSarpras($id)>0){
    echo"<script>
         alert('berhasil dihapus');
         document.location.href = 'sarpras.php';
         </script>";
}else{
    echo"<script>
         alert('gagal dihapus');
         document.location.href = 'sarpras.php';
         </script>";
}


?>