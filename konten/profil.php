<?php
if (!session_id()) {
    session_start();
}
include "koneksi/koneksi.php";

if (!isset($_SESSION['username'])) {
    echo "<h3>Akses Ditolak</h3>";
    echo "<p>Silakan login terlebih dahulu di kolom sebelah kiri.</p>";
} else {
    $username = $_SESSION['username'];
    $query = mysql_query("SELECT * FROM register WHERE username = '$username'");
    $data  = mysql_fetch_array($query);

    $foto = !empty($data['foto']) ? "uploads/" . $data['foto'] : "images/himti.png";
?>

    <h2>Profil Pengguna</h2>
    <hr />

    <div style="margin-top: 15px; margin-bottom: 15px;">
        <img src="<?php echo $foto; ?>" alt="Foto Profil" width="140" height="140" style="object-fit: cover; border: 2px solid #0000ff; border-radius: 8px;" />
    </div>

    <table border="0" cellpadding="6" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td><strong>Nama Lengkap</strong></td>
            <td>: <?php echo $data['namadep'] . " " . $data['namabel']; ?></td>
        </tr>
        <tr>
            <td><strong>Username</strong></td>
            <td>: <?php echo $data['username']; ?></td>
        </tr>
        <tr>
            <td><strong>Usia</strong></td>
            <td>: <?php echo $data['usia']; ?></td>
        </tr>
        <tr>
            <td><strong>Jenis Kelamin</strong></td>
            <td>: <?php echo $data['jk']; ?></td>
        </tr>
        <tr>
            <td><strong>TTL</strong></td>
            <td>: <?php echo $data['ttl']; ?></td>
        </tr>
        <tr>
            <td><strong>Email</strong></td>
            <td>: <?php echo $data['email']; ?></td>
        </tr>
        <tr>
            <td><strong>No. Telepon</strong></td>
            <td>: <?php echo $data['notel']; ?></td>
        </tr>
    </table>

    <br />
    <hr />
    <h3>Upload / Ubah Foto Profil</h3>
    <form action="?module=upload_profil#pos" method="post" enctype="multipart/form-data">
        <p style="font-size: 12px;">Pilih file foto (JPG, JPEG, atau PNG - Maksimal 2MB):</p>
        <input type="file" name="foto" accept="image/png, image/jpeg, image/jpg" required />
        <br /><br />
        <input type="submit" name="upload" value="Unggah Foto" style="cursor: pointer;" />
    </form>

<?php
}
?>