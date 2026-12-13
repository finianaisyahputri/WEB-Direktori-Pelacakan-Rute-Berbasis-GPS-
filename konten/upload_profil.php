<?php
if (!session_id()) {
    session_start();
}
include "koneksi/koneksi.php";

if (isset($_POST['upload']) && isset($_SESSION['username'])) {
    $username    = $_SESSION['username'];
    $nama_file   = $_FILES['foto']['name'];
    $ukuran_file = $_FILES['foto']['size'];
    $tmp_file    = $_FILES['foto']['tmp_name'];

    $ekstensi_valid = array('jpg', 'jpeg', 'png');
    $pecah_nama     = explode('.', $nama_file);
    $ekstensi_file  = strtolower(end($pecah_nama));

    if (!in_array($ekstensi_file, $ekstensi_valid)) {
        echo "<script>alert('Format file harus JPG, JPEG, atau PNG!'); window.location.href='?module=profil#pos';</script>";
        exit;
    }

    if ($ukuran_file > 2000000) {
        echo "<script>alert('Ukuran file maksimal 2MB!'); window.location.href='?module=profil#pos';</script>";
        exit;
    }

    $nama_file_baru = $username . "_" . time() . "." . $ekstensi_file;
    $tujuan_upload  = "uploads/" . $nama_file_baru;

    if (move_uploaded_file($tmp_file, $tujuan_upload)) {
        $update = mysql_query("UPDATE register SET foto = '$nama_file_baru' WHERE username = '$username'");

        if ($update) {
            echo "<script>alert('Foto profil berhasil diunggah!'); window.location.href='?module=profil#pos';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan nama foto ke database!'); window.location.href='?module=profil#pos';</script>";
        }
    } else {
        echo "<script>alert('Gagal mengunggah file ke folder uploads!'); window.location.href='?module=profil#pos';</script>";
    }
} else {
    echo "<script>window.location.href='?module=profil#pos';</script>";
}
?>