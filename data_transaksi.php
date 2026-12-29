<?php
session_start();
require_once 'koneksi.php';

$nama_user = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "Admin";
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";
$filter_status = isset($_GET["status"]) ? trim($_GET["status"]) : "";
$pesan = isset($_GET["pesan"]) ? $_GET["pesan"] : "";

// Otomatis ubah pesanan aktif yang tanggal pengantarannya sudah lewat menjadi Selesai
mysqli_query($koneksi, "UPDATE transaksi SET status_pesanan = 'Selesai' WHERE status_pesanan = 'Aktif' AND tanggal_pengantaran < CURDATE()");

$sql_dasar = "SELECT t.id, t.tanggal, t.tanggal_pengantaran, t.jam_pengantaran,
                     t.total, t.status_pembayaran, t.status_pesanan,
                     p.nama_pelanggan, p.no_hp
              FROM transaksi t
              JOIN pelanggan p ON t.id_pelanggan = p.id";

if ($cari !== "") {
    $kata = "%" . $cari . "%";
    $sql = $sql_dasar . " WHERE p.nama_pelanggan LIKE ? OR p.no_hp LIKE ? ORDER BY t.id DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $kata, $kata);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} elseif ($filter_status === "Lunas" || $filter_status === "DP") {
    $sql = $sql_dasar . " WHERE t.status_pembayaran = ? ORDER BY t.id DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "s", $filter_status);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $sql = $sql_dasar . " ORDER BY t.id DESC";
    $hasil = mysqli_query($koneksi, $sql);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Catering Berkah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar no-print">
        <div class="navbar-logo">
            <img src="img/logo.jpg" alt="Logo Catering Berkah">
            <span>Catering Berkah</span>
        </div>

        <nav>
            <ul class="menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="form_transaksi.php">Buat Pesanan</a></li>
                <li><a href="data_menu.php">Data Menu</a></li>
                <li><a href="data_transaksi.php" class="aktif">Riwayat Pesanan</a></li>
                <li><a href="laporan.php">Laporan</a></li>
            </ul>
        </nav>

        <div class="navbar-user">
            <span>Halo, <b><?php echo htmlspecialchars($nama_user); ?></b></span>
            <form action="logout.php" method="post" class="form-inline-btn" onsubmit="return confirm('Yakin ingin logout?');">
                <button type="submit" class="btn btn-merah btn-sm">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        <section class="kartu">
            <div class="baris-judul">
                <div>
                    <h1>Riwayat Pesanan</h1>
                    <p>Daftar seluruh pesanan catering.</p>
                </div>
                <a href="form_transaksi.php" class="btn">+ Buat Pesanan</a>
            </div>

            <?php if ($pesan === "sukses") { ?>
                <p class="sukses">Pesanan berhasil disimpan.</p>
            <?php } elseif ($pesan === "lunas") { ?>
                <p class="sukses">Pelunasan berhasil dicatat.</p>
            <?php } elseif ($pesan === "selesai") { ?>
                <p class="sukses">Status pesanan berhasil diperbarui menjadi Selesai.</p>
            <?php } elseif ($pesan === "dibatalkan") { ?>
                <p class="sukses">Pesanan berhasil dibatalkan.</p>
            <?php } ?>

            <form action="data_transaksi.php" method="get" class="form-cari">
                <input type="text" name="cari" value="<?php echo htmlspecialchars($cari); ?>" placeholder="Cari nama pelanggan atau no. HP...">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="DP" <?php echo $filter_status === "DP" ? "selected" : ""; ?>>DP (Belum Lunas)</option>
                    <option value="Lunas" <?php echo $filter_status === "Lunas" ? "selected" : ""; ?>>Lunas</option>
                </select>
                <button type="submit" class="btn">Filter</button>
                <?php if ($cari !== "" || $filter_status !== "") { ?>
                    <a href="data_transaksi.php" class="btn btn-abu">Reset</a>
                <?php } ?>
            </form>

            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Waktu Pesan</th>
                            <th>Pelanggan</th>
                            <th>Jadwal Antar</th>
                            <th>Total</th>
                            <th class="kolom-kecil">Pembayaran</th>
                            <th class="kolom-kecil">Status</th>
                            <th class="kolom-kecil">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$hasil || mysqli_num_rows($hasil) === 0) { ?>
                            <tr>
                                <td colspan="8" class="teks-tengah">Belum ada data pesanan yang sesuai.</td>
                            </tr>
                        <?php } else { ?>
                            <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
                            <tr>
                                <td>#<?php echo (int) $row["id"]; ?></td>
                                <td><?php echo htmlspecialchars($row["tanggal"]); ?></td>
                                <td>
                                    <b><?php echo htmlspecialchars($row["nama_pelanggan"]); ?></b><br>
                                    <?php echo htmlspecialchars($row["no_hp"]); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($row["tanggal_pengantaran"]); ?><br>
                                    Pukul <?php echo htmlspecialchars($row["jam_pengantaran"]); ?>
                                </td>
                                <td>Rp <?php echo number_format((float) $row["total"], 0, ",", "."); ?></td>
                                <td class="kolom-kecil">
                                    <?php if ($row["status_pembayaran"] === "Lunas") { ?>
                                        <span class="label-hijau">Lunas</span>
                                    <?php } else { ?>
                                        <span class="label-kuning">DP</span>
                                    <?php } ?>
                                </td>
                                <td class="kolom-kecil">
                                    <?php if ($row["status_pesanan"] === "Selesai") { ?>
                                        <span class="label-hijau">Selesai</span>
                                    <?php } elseif ($row["status_pesanan"] === "Dibatalkan") { ?>
                                        <span class="label-merah">Dibatalkan</span>
                                    <?php } else { ?>
                                        <span class="label-kuning">Aktif</span>
                                    <?php } ?>
                                </td>
                                <td class="kolom-kecil">
                                    <a href="detail_transaksi.php?id=<?php echo (int) $row["id"]; ?>" class="btn btn-abu btn-sm">Detail</a>
                                    <a href="cetak_struk.php?id=<?php echo (int) $row["id"]; ?>" class="btn btn-abu btn-sm">Nota</a>
                                </td>
                            </tr>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="footer no-print">
        <p>&copy; 2026 Catering Berkah - Sistem Pemesanan Catering</p>
    </footer>
</body>
</html>
<?php
if ($hasil) {
    mysqli_free_result($hasil);
}
if (isset($stmt)) {
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);
?>