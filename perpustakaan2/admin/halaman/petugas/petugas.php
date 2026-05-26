<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3><center>Daftar Petugas</center></h3>
    <p></p>
    <h3><center>SMK N 1 Sayung</center></h3>
    <a href="index.php?page=petugastambah">Tambah Petugas</a>
    <table align="center" border="1">
        <tr>
            <td width="5%" align="center">No</td>
            <td width="10%" align="center">Id Petugas</td>
            <td width="30%" align="center">Nama petugas</td>
            <td width="10%" align="center">hp</td>
            <td width="25%" align="center">username</td>
            <td width="20%" align="center">Password</td>
            <td width="20%" align="center">Aksi</td>
        </tr>
         <?php
            include ("../koneksi.php");
            $sql = mysqli_query($db, "SELECT * FROM tbl_petugas");

            $nomor =1;

            while($datapetugas = mysqli_fetch_array($sql)){
                echo "<tr>";

                    echo "<td>".$nomor++."</td>";
                    echo "<td>".$datapetugas['idpetugas']."</td>";
                    echo "<td>".$datapetugas['namapetugas']."</td>";
                    echo "<td>".$datapetugas['hp']."</td>";
                    echo "<td>".$datapetugas['username']."</td>";
                    echo "<td>".$datapetugas['password']."</td>";
                
                    echo "<td>";
                    echo "<a href='index.php?page=petugasubah&idpetugas=".$datapetugas['idpetugas']."'> Edit </a> | ";
                    echo "<a href='halaman/petugas/petugashapus.php?idpetugas=".$datapetugas['idpetugas']."'> Hapus </a> ";
                    echo "</td>";


                echo "</tr>";
            }
            ?>
    </table>
</body>
</html>