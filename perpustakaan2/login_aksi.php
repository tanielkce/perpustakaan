<?php
session_start();

include "koneksi.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$ambildata = mysqli_query($db, "SELECT * FROM tbl_petugas
        WHERE username = '$username'");
$cek = mysqli_num_rows($ambildata);
if ($cek>0) {
    $_SESSION['usernama'] = $username;
    $_SESSION['status'] = "login";
    header("Location: admin/index.php");
} else {
   header("Location: index.php?pesan=gagal");
}

?>