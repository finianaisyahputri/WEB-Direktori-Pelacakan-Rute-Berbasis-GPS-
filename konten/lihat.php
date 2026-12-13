<style>
    /* Styling Navigasi Pagination & Info Data */
    .pagination-info {
        margin-top: 10px;
        margin-bottom: 8px;
        font-size: 12px;
        color: #333;
    }

    .pagination-wrapper {
        display: flex;
        gap: 5px;
        align-items: center;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .pagination-wrapper a, 
    .pagination-wrapper span {
        padding: 4px 8px;
        border: 1px solid #003366;
        text-decoration: none;
        color: #003366;
        background-color: #fff;
    }

    .pagination-wrapper a:hover {
        background-color: #99ccff;
    }

    .pagination-wrapper a.active {
        background-color: #003366;
        color: #eecc99;
        font-weight: bold;
    }

    .pagination-wrapper span.disabled {
        color: #888;
        border-color: #ccc;
        background-color: #f9f9f9;
    }
</style>

<h2>Daftar Member</h2>

<?php
if (file_exists("koneksi/koneksi.php")) {
    include "koneksi/koneksi.php";
} else {
    include "../koneksi/koneksi.php";
}

// LOGIKA PAGINATION
$jumlahDataPerHalaman = 5;

$queryTotal = mysql_query("SELECT COUNT(*) AS total FROM register");
$dataTotal = mysql_fetch_array($queryTotal);
$totalData = $dataTotal['total'];

$totalHalaman = ceil($totalData / $jumlahDataPerHalaman);

$halamanAktif = (isset($_GET['halaman'])) ? (int)$_GET['halaman'] : 1;
if ($halamanAktif < 1) $halamanAktif = 1;
if ($halamanAktif > $totalHalaman && $totalHalaman > 0) $halamanAktif = $totalHalaman;

$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

$dataMulai = ($totalData > 0) ? $awalData + 1 : 0;
$dataSelesai = min($awalData + $jumlahDataPerHalaman, $totalData);

// Gabungkan tabel register dengan data_rumah berdasarkan id_member
$select = "SELECT register.*, data_rumah.alamat_lengkap, data_rumah.latitude, data_rumah.longitude 
           FROM register 
           LEFT JOIN data_rumah ON register.id = data_rumah.id_member 
           LIMIT $awalData, $jumlahDataPerHalaman";
$hasil = mysql_query($select);
?>

<!-- INFORMASI JUMLAH DATA -->
<div class="pagination-info">
    Menampilkan <b><?php echo $dataMulai; ?></b> - <b><?php echo $dataSelesai; ?></b> dari total <b><?php echo $totalData; ?></b> data
</div>

<div style="overflow-x: auto;">
<table width="100%" border="1" cellpadding="3" cellspacing="0" style="font-size: 12px;">
<tr>
    <td>id</td>
    <td>nama depan</td>
    <td>nama belakang</td>
    <td>username</td>
    <td>usia</td>
    <td>jk</td>
    <td>email</td>
    <td>notel</td>
    <td>alamat rumah</td>
    <td>link rute</td>
    <td colspan="2" align="center">aksi</td>
</tr>
<?php
if ($hasil) {
    while ($buff = mysql_fetch_array($hasil)) {
?>
<tr>
    <td><?php echo $buff['id']; ?></td>
    <td><?php echo $buff['namadep']; ?></td>
    <td><?php echo $buff['namabel']; ?></td>
    <td><?php echo $buff['username']; ?></td>
    <td><?php echo $buff['usia']; ?></td>
    <td><?php echo $buff['jk']; ?></td>
    <td><?php echo $buff['email']; ?></td>
    <td><?php echo $buff['notel']; ?></td>
    <td>
        <?php echo !empty($buff['alamat_lengkap']) ? htmlspecialchars($buff['alamat_lengkap']) : "<i style='color:#888;'>Belum diisi</i>"; ?>
    </td>
    <td align="center">
        <?php if (!empty($buff['latitude']) && !empty($buff['longitude'])) { ?>
            <a href="index.php?module=rumah&tujuan_id=<?php echo $buff['id']; ?>#pos" style="color: green; font-weight: bold;">Lihat Rute</a>
        <?php } else { ?>
            <a href="index.php?module=rumah#pos" style="color: #666;">+ Isi Alamat</a>
        <?php } ?>
    </td>
    <td align="center"><a href="index.php?module=edit&id=<?php echo $buff['id']; ?>">edit</a></td>
    <td align="center"><a href="konten/hapus.php?id=<?php echo $buff['id']; ?>" onclick="return confirm('Yakin hapus data ini?');">hapus</a></td>
</tr>
<?php
    }
}
mysql_close();
?>
</table>
</div>
<br />

<!-- NAVIGASI PAGINATION -->
<div class="pagination-wrapper">
    <?php if ($halamanAktif > 1) : ?>
        <a href="index.php?module=lihat&halaman=<?php echo $halamanAktif - 1; ?>">&laquo; Previous</a>
    <?php else : ?>
        <span class="disabled">&laquo; Previous</span>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalHalaman; $i++) : ?>
        <?php if ($i == $halamanAktif) : ?>
            <a href="index.php?module=lihat&halaman=<?php echo $i; ?>" class="active"><?php echo $i; ?></a>
        <?php else : ?>
            <a href="index.php?module=lihat&halaman=<?php echo $i; ?>"><?php echo $i; ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($halamanAktif < $totalHalaman) : ?>
        <a href="index.php?module=lihat&halaman=<?php echo $halamanAktif + 1; ?>">Next &raquo;</a>
    <?php else : ?>
        <span class="disabled">Next &raquo;</span>
    <?php endif; ?>
</div>

<a href="index.php">< kembali ke index </a>