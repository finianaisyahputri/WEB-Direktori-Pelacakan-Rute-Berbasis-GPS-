<?php
// Cek lokasi file koneksi
if (file_exists("koneksi/koneksi.php")) {
    include "koneksi/koneksi.php";
} else {
    include "../koneksi/koneksi.php";
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $namadep = $_POST['namadep'];
    $namabel = $_POST['namabel'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $usia = $_POST['usia'];
    $jk = $_POST['jk'];
    $ttl = $_POST['ttl'];
    $email = $_POST['email'];
    $notel = $_POST['notel'];

    $edit = "UPDATE register SET 
            namadep='$namadep', 
            namabel='$namabel', 
            username='$username', 
            password='$password', 
            usia='$usia', 
            jk='$jk', 
            ttl='$ttl', 
            email='$email', 
            notel='$notel' 
            WHERE id='$id'";

    $hasil = mysql_query($edit);

    if ($hasil) {
        echo "<script>alert('data berhasil diedit'); window.location.href='../index.php?module=lihat';</script>";
    } else {
        echo "Gagal mengedit data: " . mysql_error();
    }
}
?>