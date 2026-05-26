<?php
$server = "localhost";
$user = "root";
$pass = "";
$database = "perpustakaan2";

$db = mysqli_connect($server, $user, $pass, $database);

if(!$db) {
    die("Gagal terhubung ke server : " . mysqli_connect_error());
}
?>