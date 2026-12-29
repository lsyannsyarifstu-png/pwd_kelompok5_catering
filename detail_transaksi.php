<?php
require_once 'auth.php';
require_once 'koneksi.php';


$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
if ($id === "" || !ctype_digit($id)) {
    die("ID transaksi tidak valid.");
}
$id_int = (int) $id;

// 1. Mengambil data utama transaksi dengan JOIN pelanggan dan users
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
$result1 = mysqli_stmt_get_result($stmt1);
$pesanan = mysqli_fetch_assoc($result1);
mysqli_free_result($result1);
mysqli_stmt_close($stmt1);

if (!$pesanan) {
    die("Transaksi tidak ditemukan.");
}

// 2. Ambil rincian menu dengan JOIN menu
$sql2 = "SELECT m.nama_menu, m.satuan, d.jumlah, d.harga_satuan, d.subtotal
         FROM detail_transaksi d
         JOIN menu m ON d.id_menu = m.id
         WHERE d.id_transaksi = ?";
$stmt2 = mysqli_prepare($koneksi, $sql2);
mysqli_stmt_bind_param($stmt2, "i", $id_int);
mysqli_stmt_execute($stmt2);
$result2 = mysqli_stmt_get_result($stmt2);
mysqli_stmt_close($stmt2);

// 3. Ambil riwayat pembayaran dan hitung total sudah dibayar
$sql3 = "SELECT jenis, jumlah, metode, tanggal_bayar
         FROM pembayaran
         WHERE id_transaksi = ?
         ORDER BY id ASC";
$stmt3 = mysqli_prepare($koneksi, $sql3);
mysqli_stmt_bind_param($stmt3, "i", $id_int);
mysqli_stmt_execute($stmt3);
$result3 = mysqli_stmt_get_result($stmt3);
mysqli_stmt_close($stmt3);

$daftar_bayar = array();
$total_dibayar = 0;
while ($bayar = mysqli_fetch_assoc($result3)) {
    $daftar_bayar[] = $bayar;
    $total_dibayar = $total_dibayar + (float) $bayar["jumlah"];
}
mysqli_free_result($result3);

$sisa_bayar = (float) $pesanan["total"] - $total_dibayar;
if ($sisa_bayar < 0) {
    $sisa_bayar = 0;
}
$lunas = ($sisa_bayar <= 0);

$nama_user = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "Admin";
$status_notif = isset($_GET["status"]) ? $_GET["status"] : "";
$info_tunai = isset($_SESSION["struk_tunai"][$id_int]) ? $_SESSION["struk_tunai"][$id_int] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?php echo (int) $pesanan["id"]; ?> - Catering Berkah</title>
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
                    <h1>Detail Pesanan #<?php echo (int) $pesanan["id"]; ?></h1>
                    <p>Dipesan pada <?php echo htmlspecialchars($pesanan["tanggal"]); ?> | Petugas: <?php echo htmlspecialchars($pesanan["petugas"]); ?></p>
                </div>
                <div class="baris-tombol">
                    <?php if ($pesanan["status_pesanan"] === "Aktif") { ?>
                        <form action="proses_selesai.php" method="post" class="form-inline-btn" onsubmit="return confirm('Tandai pesanan ini selesai diantar?');">
                            <input type="hidden" name="id_transaksi" value="<?php echo (int) $pesanan["id"]; ?>">
                            <input type="hidden" name="status_pesanan" value="Selesai">
                            <input type="hidden" name="redirect" value="detail">
                            <button type="submit" class="btn">Tandai Selesai</button>
                        </form>
                        <form action="proses_selesai.php" method="post" class="form-inline-btn" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');">
                            <input type="hidden" name="id_transaksi" value="<?php echo (int) $pesanan["id"]; ?>">
                            <input type="hidden" name="status_pesanan" value="Dibatalkan">
                            <input type="hidden" name="redirect" value="detail">
                            <button type="submit" class="btn btn-merah">Batalkan</button>
                        </form>
                    <?php } ?>
                    <a href="cetak_struk.php?id=<?php echo (int) $pesanan["id"]; ?>" class="btn">Cetak Nota</a>
                    <a href="data_transaksi.php" class="btn btn-abu">Kembali</a>
                </div>
            </div>

            <?php if ($status_notif === "baru") { ?>
                <p class="sukses">Pesanan berhasil disimpan.</p>
            <?php } elseif ($status_notif === "lunas") { ?>
                <p class="sukses">Pelunasan berhasil dicatat. Status pembayaran sekarang Lunas.</p>
            <?php } elseif ($status_notif === "selesai") { ?>
                <p class="sukses">Pesanan berhasil ditandai Selesai.</p>
            <?php } elseif ($status_notif === "dibatalkan") { ?>
                <p class="sukses">Pesanan telah ditandai Dibatalkan.</p>
            <?php } elseif ($status_notif === "tunai_kurang") { ?>
                <p class="gagal">Uang tunai yang diterima kurang dari sisa tagihan.</p>
            <?php } ?>

            <div class="grid-2">
                <div class="kotak-info">
                    <p class="label-info">Informasi Pelanggan &amp; Pengantaran</p>
                    <p><b>Pelanggan:</b> <?php echo htmlspecialchars($pesanan["nama_pelanggan"]); ?> (<?php echo htmlspecialchars($pesanan["no_hp"]); ?>)</p>
                    <p><b>Jadwal Antar:</b> <?php echo htmlspecialchars($pesanan["tanggal_pengantaran"] . " pukul " . $pesanan["jam_pengantaran"]); ?></p>
                    <p><b>Alamat Antar:</b> <?php echo htmlspecialchars($pesanan["alamat_pengantaran"]); ?></p>
                    <p><b>Status Pesanan:</b> <?php echo htmlspecialchars($pesanan["status_pesanan"]); ?></p>
                </div>

                <div class="kotak-info">
                    <p class="label-info">Ringkasan Pembayaran</p>
                    <p><b>Status:</b> <?php echo $lunas ? "Lunas" : "DP (Belum Lunas)"; ?></p>
                    <p><b>Total Tagihan:</b> Rp <?php echo number_format((float) $pesanan["total"], 0, ",", "."); ?></p>
                    <p><b>Sudah Dibayar:</b> Rp <?php echo number_format($total_dibayar, 0, ",", "."); ?></p>
                    <p><b>Sisa Tagihan:</b> Rp <?php echo number_format($sisa_bayar, 0, ",", "."); ?></p>
                    <?php if ($info_tunai !== null) { ?>
                        <p>Tunai Terakhir: Rp <?php echo number_format((float) $info_tunai["uang_diterima"], 0, ",", "."); ?> | Kembalian: Rp <?php echo number_format((float) $info_tunai["kembalian"], 0, ",", "."); ?></p>
                    <?php } ?>
                </div>
            </div>
        </section>

        <section class="kartu">
            <h2>Rincian Menu Pesanan</h2>
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Menu</th>
                            <th>Satuan</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php while ($item = mysqli_fetch_assoc($result2)) { ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><b><?php echo htmlspecialchars($item["nama_menu"]); ?></b></td>
                            <td><?php echo htmlspecialchars($item["satuan"]); ?></td>
                            <td><?php echo (int) $item["jumlah"]; ?></td>
                            <td>Rp <?php echo number_format((float) $item["harga_satuan"], 0, ",", "."); ?></td>
                            <td>Rp <?php echo number_format((float) $item["subtotal"], 0, ",", "."); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <?php if (trim((string) $pesanan["catatan"]) !== "") { ?>
                <p class="catatan-box"><b>Catatan Pesanan:</b> <?php echo nl2br(htmlspecialchars($pesanan["catatan"])); ?></p>
            <?php } ?>
        </section>

        <section class="kartu">
            <h2>Riwayat Pembayaran</h2>
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Jenis</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftar_bayar as $bayar) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($bayar["tanggal_bayar"]); ?></td>
                            <td><?php echo htmlspecialchars($bayar["jenis"]); ?></td>
                            <td><?php echo htmlspecialchars($bayar["metode"]); ?></td>
                            <td>Rp <?php echo number_format((float) $bayar["jumlah"], 0, ",", "."); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <?php if (!$lunas && $pesanan["status_pesanan"] !== "Dibatalkan") { ?>
                <hr>
                <h3>Catat Pelunasan (Sisa: Rp <?php echo number_format($sisa_bayar, 0, ",", "."); ?>)</h3>
                <form action="proses_pelunasan.php" method="post" class="form-cari" id="form_pelunasan"
                      data-sisa="<?php echo (int) $sisa_bayar; ?>"
                      onsubmit="return confirm('Catat pelunasan sekarang?');">
                    <input type="hidden" name="id_transaksi" value="<?php echo (int) $pesanan["id"]; ?>">
                    <input type="hidden" name="jumlah" value="<?php echo $sisa_bayar; ?>">
                    <input type="hidden" name="redirect" value="detail">

                    <select id="metode_lunas" name="metode" required>
                        <option value="Tunai">Tunai</option>
                        <option value="Transfer">Transfer</option>
                        <option value="QRIS">QRIS</option>
                    </select>

                    <input type="number" id="uang_tunai_lunas" name="uang_diterima" min="0"
                           value="<?php echo (int) $sisa_bayar; ?>" placeholder="Uang diterima">

                    <button type="submit" class="btn">Catat Pelunasan</button>
                </form>
                <p id="baris_kembali_lunas">Kembalian: <b>Rp <span id="tampil_kembali_lunas">0</span></b></p>
            <?php } ?>
        </section>
    </main>

    <footer class="footer no-print">
        <p>&copy; 2026 Catering Berkah - Sistem Pemesanan Catering</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
<?php
mysqli_free_result($result2);
mysqli_close($koneksi);
?>