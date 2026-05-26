<?php
include("../koneksi.php");

if(!isset($_GET['idpetugas'])){
    header('location: index.php?page=petugas');
    exit;
}
$idpetugas = $_GET['idpetugas'];

$sql = "SELECT *FROM tbl_petugas WHERE idpetugas=$idpetugas";
$query = mysqli_query($db, $sql);
$petugas =  mysqli_fetch_assoc($query);

if(mysqli_num_rows($query)<1){
    die("data tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit Buku</title>
</head>
<body>
    <header>
        <h3>Form Edit petugas</h3>
    </header>
     <form action="halaman/petugas/petugasubah_aksi.php" method="post">
    <table>
        <tr>
            <td>ID petugas</td>
            <td><input type="text" name="idpetugas" readonly value="<?php echo $petugas['idpetugas'] ?>" ></td>
        </tr>
        <tr>
            <td>Nama petugas</td>
            <td><input type="text" name="namapetugas" value="<?php echo $petugas['namapetugas'] ?>" ></td>
        </tr>
        <tr>
            <td>no hp</td>
            <td><input type="text" name="hp" value="<?php echo $petugas['hp'] ?>" ></td>
        </tr>
        <tr>
            <td>username</td>
            <td><input type="text" name="username" value="<?php echo $petugas['username'] ?>" ></td>
        </tr>
         <tr>
            <td>password</td>
            <td><input type="text" name="password" value="<?php echo $petugas['password'] ?>" ></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="tombolubah" value="Simpan"></td>
        </tr>
    </table>
    </form>
</body>
</html>