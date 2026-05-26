<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Form Edit Buku</h3>
    <a href="index.php?page=buku">Kembali ke data Buku</a>
<br/><br/>
<?php
    include "../koneksi.php";
    $idbuku = $_GET['idbuku'];
    $ambildata = mysqli_query($koneksi, "select * from tbl_buku where idbuku='$idbuku'");
    while ($tampildata = mysqli_fetch_array($ambildata)) {
?>
    <form action="halaman/buku/bukuubah_aksi.php" method="post" name="formubah">
        <table>
            <tr>
                <td>ID Buku</td>
                <td><input type="text" name="idbuku" readonly value="<?php echo $tampildata['idbuku'] ?>"></td>
            </tr>
            <tr>
                <td>Judul</td>
                <td><input type="text" name="judul" value="<?php echo $tampildata['judul'] ?>"></td>
            </tr>
            <tr>
                <td>Pengarang</td>
                <td><input type="text" name="pengarang" value="<?php echo $tampildata['pengarang'] ?>"></td>
            </tr>
            <tr>
                <td>Penerbit</td>
                <td><input type="text" name="penerbit" value="<?php echo $tampildata['penerbit'] ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tombolubah" value="Ubah" onclick="return confirm('Apa Anda yakin akan mengubah data buku?')"></td>
            </tr>
        </table>
    </form>

    <?php
    }
    ?>
</body>
</html>
