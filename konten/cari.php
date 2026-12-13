<h2>Cari member</h2>
<form action="index.php" method="get">
  <input type="hidden" name="module" value="cari" />
  <input type="text" name="username" placeholder="ketikan username" value="<?php echo isset($_GET['username']) ? $_GET['username'] : ''; ?>" />
  <input type="submit" value="cari"/>
</form><br />

<?php
// Tampilkan hasil pencarian hanya jika tombol cari sudah diklik (ada input username)
if (isset($_GET['username'])) {
    if (file_exists("koneksi/koneksi.php")) {
        include "koneksi/koneksi.php";
    } else {
        include "../koneksi/koneksi.php";
    }

    $username = $_GET['username'];
    $select = "SELECT * FROM register WHERE username LIKE '%$username%'";
    $hasil = mysql_query($select);
?>
    <h2>Hasil Pencarian</h2><br />
    <table width="100%" border="1" cellpadding="3" cellspacing="0" style="font-size: 13px;">
    <tr>
    <td width="30">id</td>
    <td width="85">nama depan</td>
    <td width="99">nama belakang</td>
    <td width="82">username</td>
    <td width="87">password</td>
    <td width="41">usia</td>
    <td width="41">jk</td>
    <td width="128">ttl</td>
    <td width="182">email</td>
    <td width="152">notel</td>
    <td colspan="2" align="center">aksi</td>
    </tr>
    <?php
    if ($hasil && mysql_num_rows($hasil) > 0) {
        while ($buff = mysql_fetch_array($hasil)) {
    ?>
    <tr>
    <td><?php echo $buff['id']; ?></td>
    <td><?php echo $buff['namadep']; ?></td>
    <td><?php echo $buff['namabel']; ?></td>
    <td><?php echo $buff['username']; ?></td>
    <td><?php echo $buff['password']; ?></td>
    <td><?php echo $buff['usia']; ?></td>
    <td><?php echo $buff['jk']; ?></td>
    <td><?php echo $buff['ttl']; ?></td>
    <td><?php echo $buff['email']; ?></td>
    <td><?php echo $buff['notel']; ?></td>
    <td width="50" align="center"><a href="index.php?module=edit&id=<?php echo $buff['id']; ?>">edit</a></td>
    <td width="50" align="center"><a href="konten/hapus.php?id=<?php echo $buff['id']; ?>" onclick="return confirm('Yakin hapus data ini?');">hapus</a></td>
    </tr>
    <?php
        }
    } else {
        echo "<tr><td colspan='12' align='center'>Data tidak ditemukan</td></tr>";
    }
    mysql_close();
    ?>
    </table><br />
    <a href="index.php?module=lihat">< kembali ke daftar member</a>
<?php
}
?>