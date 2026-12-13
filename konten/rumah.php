<?php
if (!session_id()) {
    session_start();
}
include "koneksi/koneksi.php";

if (!isset($_SESSION['username'])) {
    echo "<h3>Akses Ditolak</h3>";
    echo "<p>Silakan login terlebih dahulu melalui form di sidebar kiri.</p>";
} else {

    // 1. Proses Simpan / Update Data Rumah Member
    if (isset($_POST['simpan_rumah'])) {
        $id_member      = (int) $_POST['id_member'];
        $alamat_lengkap = mysql_real_escape_string($_POST['alamat_lengkap']);
        $latitude       = mysql_real_escape_string($_POST['latitude']);
        $longitude      = mysql_real_escape_string($_POST['longitude']);

        // Ambil nama lengkap dari tabel register berdasarkan id_member
        $q_member   = mysql_query("SELECT namadep, namabel FROM register WHERE id = '$id_member'");
        $d_member   = mysql_fetch_assoc($q_member);
        $nama_pemilik = mysql_real_escape_string($d_member['namadep'] . " " . $d_member['namabel']);

        // Cek apakah member ini sudah punya data rumah (jika sudah ada, update; jika belum, insert)
        $cek = mysql_query("SELECT id_rumah FROM data_rumah WHERE id_member = '$id_member'");
        if (mysql_num_rows($cek) > 0) {
            $query_simpan = mysql_query("UPDATE data_rumah SET 
                                            nama_pemilik = '$nama_pemilik',
                                            alamat_lengkap = '$alamat_lengkap',
                                            latitude = '$latitude',
                                            longitude = '$longitude'
                                         WHERE id_member = '$id_member'");
        } else {
            $query_simpan = mysql_query("INSERT INTO data_rumah (id_member, nama_pemilik, alamat_lengkap, latitude, longitude) 
                                         VALUES ('$id_member', '$nama_pemilik', '$alamat_lengkap', '$latitude', '$longitude')");
        }

        if ($query_simpan) {
            echo "<script>alert('Data alamat rumah member berhasil disimpan!'); window.location.href='?module=rumah#pos';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data rumah!');</script>";
        }
    }

    // 2. Proses Hapus Data Rumah
    if (isset($_GET['hapus_id'])) {
        $id_hapus = (int) $_GET['hapus_id'];
        mysql_query("DELETE FROM data_rumah WHERE id_rumah = '$id_hapus'");
        echo "<script>alert('Data rumah berhasil dihapus!'); window.location.href='?module=rumah#pos';</script>";
    }

    // 3. Ambil daftar semua member dari tabel register untuk dropdown
    $list_member = array();
    $q_all_member = mysql_query("SELECT id, namadep, namabel, username FROM register ORDER BY namadep ASC");
    while ($m = mysql_fetch_assoc($q_all_member)) {
        $list_member[] = $m;
    }

    // 4. Ambil semua data rumah yang terhubung ke tabel register
    $daftar_rumah = array();
    $query_ambil  = mysql_query("SELECT data_rumah.*, register.username 
                                 FROM data_rumah 
                                 LEFT JOIN register ON data_rumah.id_member = register.id 
                                 ORDER BY data_rumah.id_rumah DESC");
    while ($row = mysql_fetch_assoc($query_ambil)) {
        $daftar_rumah[] = $row;
    }

    // Cek apakah halaman dibuka dari link rute di tabel lihat.php
    $tujuan_awal_id = isset($_GET['tujuan_id']) ? (int) $_GET['tujuan_id'] : 0;
?>

<!-- Load Leaflet & Leaflet Routing Machine (untuk jalur rute A ke B) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<h2>Data Alamat Rumah Member & Pelacakan Rute</h2>
<hr />

<!-- FORM INPUT DATA RUMAH TERHUBUNG KE MEMBER -->
<form action="?module=rumah#pos" method="post" style="margin-top: 10px; margin-bottom: 20px;">
    <table border="0" cellpadding="5" cellspacing="0" style="font-size: 13px; width: 100%;">
        <tr>
            <td width="150"><strong>Pilih Pemilik (Member)</strong></td>
            <td>
                <select name="id_member" required style="width: 92%; padding: 4px;">
                    <option value="">-- Pilih Member dari Tabel Register --</option>
                    <?php foreach ($list_member as $m) { ?>
                        <option value="<?php echo $m['id']; ?>">
                            [ID: <?php echo $m['id']; ?>] <?php echo htmlspecialchars($m['namadep'] . " " . $m['namabel'] . " (" . $m['username'] . ")"); ?>
                        </option>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <tr>
            <td valign="top"><strong>Alamat Lengkap</strong></td>
            <td><textarea name="alamat_lengkap" rows="2" required style="width: 90%; padding: 4px;" placeholder="Masukkan alamat lengkap rumah member..."></textarea></td>
        </tr>
        <tr>
            <td><strong>Koordinat GPS</strong></td>
            <td>
                <button type="button" onclick="ambilLokasiGPS()" style="cursor: pointer; padding: 4px 10px; background: #003366; color: #fff; border: none; border-radius: 4px;">
                    Ambil GPS Saya Saat Ini
                </button>
                <span id="status_gps" style="font-size: 11px; color: green; margin-left: 8px;">(Atau klik langsung titik rumah pada peta)</span>
            </td>
        </tr>
        <tr>
            <td><strong>Latitude</strong></td>
            <td><input type="text" id="latitude" name="latitude" required style="width: 90%; padding: 4px;" placeholder="-6.346123" /></td>
        </tr>
        <tr>
            <td><strong>Longitude</strong></td>
            <td><input type="text" id="longitude" name="longitude" required style="width: 90%; padding: 4px;" placeholder="106.691234" /></td>
        </tr>
        <tr>
            <td></td>
            <td>
                <input type="submit" name="simpan_rumah" value="Simpan Alamat Rumah" style="cursor: pointer; padding: 5px 12px;" />
            </td>
        </tr>
    </table>
</form>

<hr />

<!-- PANEL TRACKING RUTE JALUR A KE B -->
<h3>Lacak Jalur / Rute Perjalanan (Titik A ke Titik B)</h3>
<div style="background: #eef4fa; padding: 10px; border: 1px solid #003366; border-radius: 5px; margin-bottom: 12px; font-size: 12px;">
    <table border="0" cellpadding="4" cellspacing="0" width="100%">
        <tr>
            <td width="110"><strong>Titik Awal (A):</strong></td>
            <td>
                <select id="titik_asal" style="width: 95%; padding: 4px;">
                    <option value="gps">-- Posisi GPS Saya Saat Ini --</option>
                    <?php foreach ($daftar_rumah as $rmh) { ?>
                        <option value="<?php echo $rmh['latitude'] . ',' . $rmh['longitude']; ?>">
                            Rumah <?php echo htmlspecialchars($rmh['nama_pemilik']); ?>
                        </option>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <tr>
            <td><strong>Titik Tujuan (B):</strong></td>
            <td>
                <select id="titik_tujuan" style="width: 95%; padding: 4px;">
                    <option value="">-- Pilih Rumah Member Tujuan --</option>
                    <?php foreach ($daftar_rumah as $rmh) { 
                        $selected = ($tujuan_awal_id > 0 && $rmh['id_member'] == $tujuan_awal_id) ? "selected" : "";
                    ?>
                        <option value="<?php echo $rmh['latitude'] . ',' . $rmh['longitude']; ?>" <?php echo $selected; ?>>
                            Rumah <?php echo htmlspecialchars($rmh['nama_pemilik']); ?> - <?php echo htmlspecialchars($rmh['alamat_lengkap']); ?>
                        </option>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td>
                <button type="button" onclick="tampilkanRute()" style="cursor: pointer; padding: 5px 12px; background: #006600; color: #fff; border: none; border-radius: 4px;">
                    Tampilkan Jalur Rute
                </button>
                <button type="button" onclick="hapusRute()" style="cursor: pointer; padding: 5px 10px; margin-left: 5px;">
                    Reset Rute
                </button>
                <span id="status_rute" style="margin-left: 8px; color: #003366; font-weight: bold;"></span>
            </td>
        </tr>
    </table>
</div>

<!-- PETA DIGITAL OPENSTREETMAP -->
<div id="peta_rumah" style="width: 100%; height: 380px; border: 2px solid #003366; border-radius: 6px; margin-bottom: 20px;"></div>

<hr />

<!-- TABEL DAFTAR DATA RUMAH MEMBER -->
<h3>Daftar Alamat Rumah Member</h3>
<table border="1" cellpadding="5" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 12px;">
    <tr style="background-color: #dce6f1; text-align: left;">
        <th>No</th>
        <th>ID Member</th>
        <th>Nama Pemilik</th>
        <th>Alamat Lengkap</th>
        <th>Koordinat</th>
        <th>Aksi</th>
    </tr>
    <?php if (count($daftar_rumah) == 0) { ?>
        <tr>
            <td colspan="6" align="center">Belum ada data rumah member yang tersimpan.</td>
        </tr>
    <?php } else { 
        $no = 1;
        foreach ($daftar_rumah as $rmh) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($rmh['id_member']); ?></td>
            <td><?php echo htmlspecialchars($rmh['nama_pemilik']); ?></td>
            <td><?php echo htmlspecialchars($rmh['alamat_lengkap']); ?></td>
            <td><?php echo htmlspecialchars($rmh['latitude'] . ", " . $rmh['longitude']); ?></td>
            <td>
                <a href="javascript:void(0);" onclick="pilihTujuanLangsung('<?php echo $rmh['latitude'] . ',' . $rmh['longitude']; ?>')" style="color: green; font-weight: bold;">Lacak Rute</a> |
                <a href="?module=rumah&hapus_id=<?php echo $rmh['id_rumah']; ?>#pos" onclick="return confirm('Yakin hapus data rumah ini?');" style="color: red;">Hapus</a>
            </td>
        </tr>
    <?php } } ?>
</table>

<script>
    var map = L.map('peta_rumah').setView([-6.3460, 106.6915], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var dataRumah = <?php echo json_encode($daftar_rumah); ?>;
    var bounds = [];
    var routingControl = null;

    // Pasang marker semua rumah member di peta
    dataRumah.forEach(function(item) {
        var lat = parseFloat(item.latitude);
        var lng = parseFloat(item.longitude);

        if (!isNaN(lat) && !isNaN(lng)) {
            var marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup(
                "<b>Pemilik:</b> " + item.nama_pemilik + "<br>" +
                "<b>Alamat:</b> " + item.alamat_lengkap + "<br>" +
                "<a href='javascript:void(0);' onclick=\"pilihTujuanLangsung('" + lat + "," + lng + "')\">Rute ke Sini</a>"
            );
            bounds.push([lat, lng]);
        }
    });

    if (bounds.length > 0) {
        map.fitBounds(bounds, { padding: [30, 30] });
    }

    // Klik peta untuk mengisi input koordinat form
    map.on('click', function(e) {
        document.getElementById('latitude').value = e.latlng.lat.toFixed(6);
        document.getElementById('longitude').value = e.latlng.lng.toFixed(6);
        document.getElementById('status_gps').innerText = "Koordinat diisi dari klik peta!";
    });

    function ambilLokasiGPS() {
        var status = document.getElementById('status_gps');
        if (navigator.geolocation) {
            status.innerText = "Mendeteksi lokasi GPS...";
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude.toFixed(6);
                var lng = position.coords.longitude.toFixed(6);
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
                status.innerText = "Lokasi GPS ditemukan!";
                map.setView([lat, lng], 16);
            }, function(err) {
                status.innerText = "GPS gagal (" + err.message + "). Klik titik di peta.";
            });
        }
    }

    function pilihTujuanLangsung(koordinatTujuan) {
        document.getElementById('titik_tujuan').value = koordinatTujuan;
        tampilkanRute();
    }

    function hapusRute() {
        if (routingControl !== null) {
            map.removeControl(routingControl);
            routingControl = null;
        }
        document.getElementById('status_rute').innerText = "";
    }

    // Gambar jalur rute jalan raya dari Titik A ke Titik B
    function tampilkanRute() {
        var asalVal   = document.getElementById('titik_asal').value;
        var tujuanVal = document.getElementById('titik_tujuan').value;
        var status    = document.getElementById('status_rute');

        if (!tujuanVal) {
            alert("Pilih rumah member tujuan (Titik B) terlebih dahulu!");
            return;
        }

        var tujuanArr = tujuanVal.split(',');
        var tujuanLatLng = L.latLng(parseFloat(tujuanArr[0]), parseFloat(tujuanArr[1]));

        if (asalVal === "gps") {
            if (!navigator.geolocation) {
                alert("Browser tidak mendukung GPS. Pilih titik awal dari daftar rumah member.");
                return;
            }
            status.innerText = "Mengambil lokasi GPS Anda untuk membuat jalur...";
            navigator.geolocation.getCurrentPosition(function(pos) {
                var asalLatLng = L.latLng(pos.coords.latitude, pos.coords.longitude);
                gambarJalur(asalLatLng, tujuanLatLng);
            }, function(err) {
                status.innerText = "";
                alert("Gagal membaca GPS (" + err.message + "). Ubah Titik Awal (A) ke salah satu rumah member.");
            });
        } else {
            var asalArr = asalVal.split(',');
            var asalLatLng = L.latLng(parseFloat(asalArr[0]), parseFloat(asalArr[1]));
            gambarJalur(asalLatLng, tujuanLatLng);
        }
    }

    function gambarJalur(asalLatLng, tujuanLatLng) {
        hapusRute();
        document.getElementById('status_rute').innerText = "Jalur rute ditampilkan!";

        routingControl = L.Routing.control({
            waypoints: [asalLatLng, tujuanLatLng],
            routeWhileDragging: false,
            showAlternatives: false,
            lineOptions: {
                styles: [{ color: 'blue', opacity: 0.8, weight: 5 }]
            }
        }).addTo(map);
    }

    // Jika halaman dibuka langsung dari link di tabel lihat.php (?module=rumah&tujuan_id=...)
    window.onload = function() {
        var tujuanOtomatis = document.getElementById('titik_tujuan').value;
        if (tujuanOtomatis !== "") {
            tampilkanRute();
        }
    };
</script>

<?php
}
?>