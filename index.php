<?php
require_once "auth.php";
require_once "koneksi.php";

$pesan = isset($_GET["pesan"]) ? $_GET["pesan"] : "";
$nama_user = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "Admin";

mysqli_query($koneksi, "UPDATE transaksi SET status_pesanan = 'Selesai' WHERE status_pesanan = 'Aktif' AND tanggal_pengantaran < CURDATE()");

$sql_trx = "SELECT COUNT(*) AS total_transaksi, SUM(total) AS total_nilai
            FROM transaksi
            WHERE status_pesanan <> 'Dibatalkan'";
$res_trx = mysqli_query($koneksi, $sql_trx);
$ringkasan_trx = mysqli_fetch_assoc($res_trx);


$sql_bayar = "SELECT COUNT(*) AS jumlah_pembayaran, SUM(pb.jumlah) AS total_pendapatan
              FROM pembayaran pb
              JOIN transaksi t ON pb.id_transaksi = t.id
              WHERE t.status_pesanan <> 'Dibatalkan'";
$res_bayar = mysqli_query($koneksi, $sql_bayar);
$ringkasan_bayar = mysqli_fetch_assoc($res_bayar);

$sql_belum = "SELECT COUNT(*) AS jumlah_belum_lunas
              FROM transaksi
              WHERE status_pembayaran = 'DP' AND status_pesanan = 'Aktif'";
$res_belum = mysqli_query($koneksi, $sql_belum);
$ringkasan_belum = mysqli_fetch_assoc($res_belum);

$sql_hari_ini = "SELECT COUNT(*) AS jumlah
                 FROM transaksi
                 WHERE tanggal_pengantaran = CURDATE() AND status_pesanan = 'Aktif'";
$res_hari_ini = mysqli_query($koneksi, $sql_hari_ini);
$hari_ini = mysqli_fetch_assoc($res_hari_ini);

$sql_pengantaran = "SELECT t.id, t.tanggal_pengantaran, t.jam_pengantaran,
                           t.alamat_pengantaran, t.total, t.status_pembayaran,
                           p.nama_pelanggan, p.no_hp
                    FROM transaksi t
                    JOIN pelanggan p ON t.id_pelanggan = p.id
                    WHERE t.status_pesanan = 'Aktif'
                    ORDER BY t.tanggal_pengantaran ASC, t.jam_pengantaran ASC";
$res_pengantaran = mysqli_query($koneksi, $sql_pengantaran);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Catering Berkah</title>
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
                <li><a href="index.php" class="aktif">Dashboard</a></li>
                <li><a href="form_transaksi.php">Buat Pesanan</a></li>
                <li><a href="data_menu.php">Data Menu</a></li>
                <li><a href="data_transaksi.php">Riwayat Pesanan</a></li>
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
                    <h1>Dashboard</h1>
                    <p>Selamat datang, <b><?php echo htmlspecialchars($nama_user); ?></b>.</p>
                </div>
                <a href="form_transaksi.php" class="btn">+ Buat Pesanan</a>
            </div>

            <div class="grid-4">
                <div class="kotak-info">
                    <p class="label-info">Total Transaksi</p>
                    <p class="angka-info"><?php echo (int) $ringkasan_trx["total_transaksi"]; ?> Pesanan</p>
                    <p>Total Nilai: Rp <?php echo number_format((float) $ringkasan_trx["total_nilai"], 0, ",", "."); ?></p>
                </div>

                <div class="kotak-info">
                    <p class="label-info">Pendapatan Masuk</p>
                    <p class="angka-info">Rp <?php echo number_format((float) $ringkasan_bayar["total_pendapatan"], 0, ",", "."); ?></p>
                    <p><?php echo (int) $ringkasan_bayar["jumlah_pembayaran"]; ?> kali pembayaran</p>
                </div>

                <div class="kotak-info">
                    <p class="label-info">Pesanan Belum Lunas</p>
                    <p class="angka-info"><?php echo (int) $ringkasan_belum["jumlah_belum_lunas"]; ?> Pesanan</p>
                    <p>Status pembayaran DP</p>
                </div>

                <div class="kotak-info">
                    <p class="label-info">Pengantaran Hari Ini</p>
                    <p class="angka-info"><?php echo (int) $hari_ini["jumlah"]; ?> Pesanan</p>
                    <p>Jadwal aktif hari ini</p>
                </div>
            </div>
        </section>

        <section class="kartu">
            <div class="baris-judul">
                <h2>Jadwal Pengantaran Pesanan (Aktif)</h2>
                <a href="data_transaksi.php" class="btn btn-abu btn-sm">Lihat Semua Pesanan</a>
            </div>

            <?php if ($pesan === "selesai") { ?>
                <p class="sukses">Pesanan berhasil ditandai Selesai.</p>
            <?php } ?>

            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Tanggal &amp; Jam Antar</th>
                            <th>Alamat Pengantaran</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$res_pengantaran || mysqli_num_rows($res_pengantaran) === 0) { ?>
                            <tr>
                                <td colspan="7" class="teks-tengah">Tidak ada pesanan aktif saat ini.</td>
                            </tr>
                        <?php } else { ?>
                            <?php while ($row = mysqli_fetch_assoc($res_pengantaran)) { ?>
                                <tr>
                                    <td>#<?php echo (int) $row["id"]; ?></td>
                                    <td>
                                        <b><?php echo htmlspecialchars($row["nama_pelanggan"]); ?></b><br>
                                        <?php echo htmlspecialchars($row["no_hp"]); ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($row["tanggal_pengantaran"]); ?><br>
                                        Pukul <?php echo htmlspecialchars($row["jam_pengantaran"]); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row["alamat_pengantaran"]); ?></td>
                                    <td>Rp <?php echo number_format((float) $row["total"], 0, ",", "."); ?></td>
                                    <td>
                                        <?php if ($row["status_pembayaran"] === "Lunas") { ?>
                                            <span class="label-hijau">Lunas</span>
                                        <?php } else { ?>
                                            <span class="label-kuning">DP</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <a href="detail_transaksi.php?id=<?php echo (int) $row["id"]; ?>" class="btn btn-abu btn-sm">Detail</a>
                                        <form action="proses_selesai.php" method="post" class="form-inline-btn"
                                              onsubmit="return confirm('Tandai pesanan #<?php echo (int) $row["id"]; ?> selesai diantar?');">
                                            <input type="hidden" name="id_transaksi" value="<?php echo (int) $row["id"]; ?>">
                                            <input type="hidden" name="redirect" value="dashboard">
                                            <button type="submit" class="btn btn-sm">Selesai</button>
                                        </form>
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
mysqli_free_result($res_trx);
mysqli_free_result($res_bayar);
mysqli_free_result($res_belum);
mysqli_free_result($res_hari_ini);
if ($res_pengantaran) {
    mysqli_free_result($res_pengantaran);
}
mysqli_close($koneksi);
?>
