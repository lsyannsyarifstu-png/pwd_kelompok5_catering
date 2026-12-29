<?php
require_once "auth.php";
require_once "koneksi.php";

$nama_user = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "Admin";
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

if ($cari !== "") {
    $kata = "%" . $cari . "%";
    $sql = "SELECT pb.id, pb.id_transaksi, p.nama_pelanggan, pb.jenis, pb.metode, pb.jumlah, pb.tanggal_bayar
            FROM pembayaran pb
            JOIN transaksi t ON pb.id_transaksi = t.id
            JOIN pelanggan p ON t.id_pelanggan = p.id
            WHERE t.status_pesanan <> 'Dibatalkan'
              AND (p.nama_pelanggan LIKE ? OR pb.metode LIKE ? OR pb.jenis LIKE ?)
            ORDER BY pb.id DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $kata, $kata, $kata);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT pb.id, pb.id_transaksi, p.nama_pelanggan, pb.jenis, pb.metode, pb.jumlah, pb.tanggal_bayar
            FROM pembayaran pb
            JOIN transaksi t ON pb.id_transaksi = t.id
            JOIN pelanggan p ON t.id_pelanggan = p.id
            WHERE t.status_pesanan <> 'Dibatalkan'
            ORDER BY pb.id DESC";
    $hasil = mysqli_query($koneksi, $sql);
}

$total_pendapatan = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan - Catering Berkah</title>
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
                <li><a href="data_transaksi.php">Riwayat Pesanan</a></li>
                <li><a href="laporan.php" class="aktif">Laporan</a></li>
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
                    <h1>Laporan Pendapatan</h1>
                    <p>Catatan seluruh pembayaran masuk dari pesanan pelanggan.</p>
                </div>
            </div>

            <form action="laporan.php" method="get" class="form-cari">
                <input type="text" id="cari" name="cari" value="<?php echo htmlspecialchars($cari); ?>" placeholder="Cari nama pelanggan atau metode...">
                <button type="submit" class="btn">Cari</button>
                <?php if ($cari !== "") { ?>
                    <a href="laporan.php" class="btn btn-abu">Reset</a>
                <?php } ?>
            </form>

            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Waktu Bayar</th>
                            <th>ID Transaksi</th>
                            <th>Pelanggan</th>
                            <th>Jenis</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$hasil || mysqli_num_rows($hasil) === 0) { ?>
                            <tr>
                                <td colspan="7" class="teks-tengah">Belum ada data pembayaran yang sesuai.</td>
                            </tr>
                        <?php } else { ?>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($hasil)) {
                                $total_pendapatan = $total_pendapatan + (float) $row["jumlah"];
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row["tanggal_bayar"]); ?></td>
                                <td>
                                    <a href="detail_transaksi.php?id=<?php echo (int) $row["id_transaksi"]; ?>">
                                        #<?php echo (int) $row["id_transaksi"]; ?>
                                    </a>
                                </td>
                                <td><?php echo htmlspecialchars($row["nama_pelanggan"]); ?></td>
                                <td><?php echo htmlspecialchars($row["jenis"]); ?></td>
                                <td><?php echo htmlspecialchars($row["metode"]); ?></td>
                                <td>Rp <?php echo number_format((float) $row["jumlah"], 0, ",", "."); ?></td>
                            </tr>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="6">Total Pendapatan</th>
                            <th>Rp <?php echo number_format($total_pendapatan, 0, ",", "."); ?></th>
                        </tr>
                    </tfoot>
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
