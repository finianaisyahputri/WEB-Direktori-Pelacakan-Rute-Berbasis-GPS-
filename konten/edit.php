<h2>Edit Data</h2><br />
<?php
// Cek lokasi file koneksi
if (file_exists("koneksi/koneksi.php")) {
    include "koneksi/koneksi.php";
} else {
    include "../koneksi/koneksi.php";
}

$id = $_GET['id'];
$select = "SELECT * FROM register WHERE id='$id'";
$hasil = mysql_query($select);

while ($buff = mysql_fetch_array($hasil)) {
?>
<form action="konten/edit2.php" method="post">
<input type="hidden" name="id" value="<?php echo $buff['id']; ?>" />
<table width="487" border="0" cellpadding="3">
<tr>
<td width="150">nama depan</td>
<td width="327"><input type="text" name="namadep" value="<?php echo $buff['namadep']; ?>" /></td>
</tr>
<tr>
<td>nama belakang</td>
<td><input type="text" name="namabel" value="<?php echo $buff['namabel']; ?>" /></td>
</tr>
<tr>
<td>username</td>
<td><input type="text" name="username" value="<?php echo $buff['username']; ?>" /></td>
</tr>
<tr>
<td>password</td>
<td><input type="password" name="password" value="<?php echo $buff['password']; ?>" /></td>
</tr>
<tr>
<td>usia</td>
<td><input type="text" name="usia" value="<?php echo $buff['usia']; ?>" /></td>
</tr>
<tr>
<td>jenis kelamin</td>
<td><input type="text" name="jk" value="<?php echo $buff['jk']; ?>" /></td>
</tr>
<tr>
<td>tempat tanggal lahir</td>
<td><input type="text" name="ttl" value="<?php echo $buff['ttl']; ?>" /></td>
</tr>
<tr>
<td>email</td>
<td><input type="text" name="email" value="<?php echo $buff['email']; ?>" /></td>
</tr>
<tr>
<td>no telp</td>
<td><input type="text" name="notel" value="<?php echo $buff['notel']; ?>" /></td>
</tr>
<tr>
<td height="68" align="right"><input type="reset" value="reset" /></td>
<td><input type="submit" value="submit" /></td>
</tr>
</table>
</form>
<?php
}
mysql_close();
?>