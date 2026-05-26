<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan | SMK Negeri 1 SAYUNG</title>
</head>
<body>
   <h2><center>Aplikasi Perpustakaan</center></h2>
    <h2><center>SMK Negeri 1 SAYUNG</center></h2>

    <?php
    if (isset($_GET['pesan'])) {
        if($_GET['pesan'] == 'gagal') {
            echo "Gagal login! username dan password salah!.";
        }else{
            if($_GET['pesan'] == 'logout') {
                echo "Anda telah berhasil logout";
            }else if($_GET['pesan'] == 'belum_login') {
                    echo "Anda harus login untuk mengakses halaman admin";
                }
        }

        } 
    ?>
    <form action="login_aksi.php" method="post">
        <table align='center'>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" placeholder="Masukkan Username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password" placeholder="Masukkan Password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tombollogin" value="Login"></td>
            </tr>

        </table>
</body>
</html>