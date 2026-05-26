<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Form Tambah Buku</h3>
    <form action="halaman/buku/bukutambah_aksi.php" method="post">
    <table>
        <tr>
            <td>Id Buku</td>
            <td><input type="text" name="idbuku" placeholder="Masuka ID Buku"></td>
        </tr>
        <tr>
            <td>Judul</td>
            <td><input type="text" name="judul" placeholder="Masuka Judul Buku"></td>
        </tr>
        <tr>
            <td>Pengarang</td>
            <td><input type="text" name="pengarang" placeholder="Masuka Nama pengarang"></td>
        </tr>
        <tr>
            <td>Penerbit</td>
            <td><input type="text" name="penerbit" placeholder="Masuka Nama Penerbit"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="tomboltambah" placeholder="Tambah"></td>
        </tr>
    </table>
</form>
</body>
</html>