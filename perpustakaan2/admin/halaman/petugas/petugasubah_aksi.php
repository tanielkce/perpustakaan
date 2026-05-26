<?php
    include "../../../koneksi.php"; 
    if(isset($_POST['tombolubah'])){
    $idpetugas = $_POST['idpetugas'];
    $nama = $_POST['namapetugas'];
    $hp = $_POST['hp'];
    $username = $_POST['username'];
    $password = $_POST['password'];

$update = mysqli_query($db, "UPDATE tbl_petugas SET namapetugas='$nama', hp='$hp', username='$username', password='$password' WHERE idpetugas='$idpetugas'");

 if($query){
        header('Location:../../index.php?page=petugas&status=sukses');
    }else{
        header('Location:../../index.php?page=petugas&status=gagal');
    }
}else{
    die("Akses dilarang...!!!");
}
?>