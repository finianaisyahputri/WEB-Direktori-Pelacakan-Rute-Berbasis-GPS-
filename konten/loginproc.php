<?php
if (!session_id()) {
    session_start();
}
include "koneksi/koneksi.php";

$login = mysql_query("Select * from register where (username='".$_POST['username']."') and (password= '".$_POST['password']."')");
$rowcount = mysql_num_rows($login);
if($rowcount==1) {
    $_SESSION['username'] = $_POST['username'];
    $_SESSION['password'] = $_POST['password'];
    echo"<script>alert('Anda berhasil masuk'); window.location.href='?module=indexuser#pos';</script>";
} else {
    echo"<script>alert('Anda gagal masuk'); window.location.href='?module=kontak#pos';</script>";
}
?>