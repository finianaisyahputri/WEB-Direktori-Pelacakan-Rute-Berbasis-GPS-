<?php
if (file_exists("koneksi/koneksi.php")) {
    include "koneksi/koneksi.php";
} else {
    include "../koneksi/koneksi.php";
}

$id = $_GET['id'];
$hapus = "DELETE FROM register WHERE id='$id'";
$hasil = mysql_query($hapus);

if ($hasil) {
    echo "<script>alert('data berhasil di hapus'); window.location.href='../index.php?module=lihat';</script>";
} else {
    echo "Gagal menghapus data: " . mysql_error();
}
?>