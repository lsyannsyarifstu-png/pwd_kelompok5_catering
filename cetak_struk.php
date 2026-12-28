<?php
require_once "auth.php";
require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
if ($id === "" || !ctype_digit($id)) {
    die("ID transaksi tidak valid.");
}
$id_int = (int) $id;

$sql1 = "SELECT t.id, t.tanggal, t.tanggal_pengantaran, t.jam_pengantaran,
                t.alamat_pengantaran, t.catatan, t.total, t.status_pembayaran, t.status_pesanan,
                p.nama_pelanggan, p.no_hp, u.nama_lengkap AS petugas
         FROM transaksi t
         JOIN pelanggan p ON t.id_pelanggan = p.id
         JOIN users u ON t.id_user = u.id
         WHERE t.id = ?";
$stmt1 = mysqli_prepare($koneksi, $sql1);
mysqli_stmt_bind_param($stmt1, "i", $id_int);
mysqli_stmt_execute($stmt1);
$res1 = mysqli_stmt_get_result($stmt1);
$pesanan = mysqli_fetch_assoc($res1);
mysqli_free_result($res1);
mysqli_stmt_close($stmt1);

if (!$pesanan) {
    die("Transaksi tidak ditemukan.");
}

$sql2 = "SELECT m.nama_menu, m.satuan, d.jumlah, d.harga_satuan, d.subtotal
         FROM detail_transaksi d
         JOIN menu m ON d.id_menu = m.id
         WHERE d.id_transaksi = ?";
$stmt2 = mysqli_prepare($koneksi, $sql2);
mysqli_stmt_bind_param($stmt2, "i", $id_int);
mysqli_stmt_execute($stmt2);
$res2 = mysqli_stmt_get_result($stmt2);
mysqli_stmt_close($stmt2);

$sql3 = "SELECT jenis, metode, jumlah, tanggal_bayar
         FROM pembayaran
         WHERE id_transaksi = ?
         ORDER BY id ASC";
$stmt3 = mysqli_prepare($koneksi, $sql3);
mysqli_stmt_bind_param($stmt3, "i", $id_int);
mysqli_stmt_execute($stmt3);
$res3 = mysqli_stmt_get_result($stmt3);
mysqli_stmt_close($stmt3);

$daftar_bayar = array();
$total_dibayar = 0;
while ($pb = mysqli_fetch_assoc($res3)) {
    $daftar_bayar[] = $pb;
    $total_dibayar = $total_dibayar + (float) $pb["jumlah"];
}
mysqli_free_result($res3);

$sisa = (float) $pesanan["total"] - $total_dibayar;
if ($sisa < 0) {
    $sisa = 0;
}
$status_teks = ($sisa <= 0) ? "Lunas" : "DP (Belum Lunas)";
$info_tunai = isset($_SESSION["struk_tunai"][$id_int]) ? $_SESSION["struk_tunai"][$id_int] : null;
$nama_user = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "Admin";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pesanan #<?php echo (int) $pesanan["id"]; ?> - Catering Berkah</title>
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
        <section class="kartu kartu-form">
            <div class="baris-judul no-print">
                <h1>Nota Pesanan #<?php echo (int) $pesanan["id"]; ?></h1>
                <div class="baris-tombol">
                    <button type="button" onclick="window.print()" class="btn">Cetak</button>
                    <a href="detail_transaksi.php?id=<?php echo (int) $pesanan["id"]; ?>" class="btn btn-abu">Kembali</a>
                </div>
            </div>

            <div class="nota-box">
                <div class="nota-header">
                    <h2>Catering Berkah</h2>
                    <p>Ringkasan Pesanan #<?php echo (int) $pesanan["id"]; ?></p>
                    <p><?php echo htmlspecialchars($pesanan["tanggal"]); ?></p>
                </div>

                <div class="nota-bagian">
                    <div class="nota-baris">
                        <span>Pelanggan</span>
                        <b><?php echo htmlspecialchars($pesanan["nama_pelanggan"]); ?></b>
                    </div>
                    <div class="nota-baris">
                        <span>No. HP</span>
                        <span><?php echo htmlspecialchars($pesanan["no_hp"]); ?></span>
                    </div>
                    <div class="nota-baris">
                        <span>Jadwal Antar</span>
                        <span><?php echo htmlspecialchars($pesanan["tanggal_pengantaran"] . " " . $pesanan["jam_pengantaran"]); ?></span>
                    </div>
                    <div class="nota-baris">
                        <span>Alamat</span>
                        <span><?php echo htmlspecialchars($pesanan["alamat_pengantaran"]); ?></span>
                    </div>
                </div>

                <hr>

                <div class="nota-bagian">
                    <h3>Rincian Menu</h3>
                    <?php while ($item = mysqli_fetch_assoc($res2)) { ?>
                        <div class="nota-baris">
                            <span>
                                <b><?php echo htmlspecialchars($item["nama_menu"]); ?></b><br>
                                <?php echo (int) $item["jumlah"]; ?> <?php echo htmlspecialchars($item["satuan"]); ?> x Rp <?php echo number_format((float) $item["harga_satuan"], 0, ",", "."); ?>
                            </span>
                            <b>Rp <?php echo number_format((float) $item["subtotal"], 0, ",", "."); ?></b>
                        </div>
                    <?php } ?>
                </div>

                <?php if (trim((string) $pesanan["catatan"]) !== "") { ?>
                    <hr>
                    <p><b>Catatan:</b> <?php echo htmlspecialchars($pesanan["catatan"]); ?></p>
                <?php } ?>

                <hr>

                <div class="nota-bagian">
                    <div class="nota-baris">
                        <b>Total Tagihan</b>
                        <b>Rp <?php echo number_format((float) $pesanan["total"], 0, ",", "."); ?></b>
                    </div>

                    <?php foreach ($daftar_bayar as $pb) { ?>
                        <div class="nota-baris">
                            <span><?php echo htmlspecialchars($pb["jenis"] . " (" . $pb["metode"] . ")"); ?></span>
                            <span>Rp <?php echo number_format((float) $pb["jumlah"], 0, ",", "."); ?></span>
                        </div>
                    <?php } ?>

                    <?php if ($info_tunai !== null) { ?>
                        <div class="nota-baris">
                            <span>Tunai Diterima</span>
                            <span>Rp <?php echo number_format((float) $info_tunai["uang_diterima"], 0, ",", "."); ?></span>
                        </div>
                        <div class="nota-baris">
                            <span>Kembalian</span>
                            <span>Rp <?php echo number_format((float) $info_tunai["kembalian"], 0, ",", "."); ?></span>
                        </div>
                    <?php } ?>
                </div>

                <hr>

                <div class="nota-bagian">
                    <div class="nota-baris">
                        <span>Sudah Dibayar</span>
                        <span>Rp <?php echo number_format($total_dibayar, 0, ",", "."); ?></span>
                    </div>
                    <div class="nota-baris">
                        <span>Sisa Tagihan</span>
                        <span>Rp <?php echo number_format($sisa, 0, ",", "."); ?></span>
                    </div>
                    <div class="nota-baris">
                        <b>Status Pembayaran</b>
                        <b><?php echo htmlspecialchars($status_teks); ?></b>
                    </div>
                </div>

                <p class="teks-tengah">Terima kasih atas pesanan Anda.</p>
            </div>
        </section>
    </main>

    <footer class="footer no-print">
        <p>&copy; 2026 Catering Berkah - Sistem Pemesanan Catering</p>
    </footer>
</body>
</html>
<?php
mysqli_free_result($res2);
mysqli_close($koneksi);
?>
