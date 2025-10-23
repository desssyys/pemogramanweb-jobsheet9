<?php
include "koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = "SELECT * FROM \"users\" WHERE username='$username' and password='$password'";
$result = pg_query($connect, $query);
$cek = pg_num_rows($result);

if ($cek) {
    echo "Anda berhasil login. silahkan menuju "; ?>
    <a href="homeAdmin.html">Halaman HOME</a>
<?php
} else {
    echo "Anda gagal login. silahkan "; ?>
    <a href="loginForm.html">Login kembali</a>
<?php
}
?>
