<?php
require_once "auth.php";
require_once "koneksi.php";

$nama_user = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "Admin";
$status = isset($_GET["status"]) ? $_GET["status"] : "";
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

if ($cari !== "") {
    $kata = "%" . $cari . "%";
    $sql = "SELECT id, nama_menu, harga, satuan, deskripsi
            FROM menu
            WHERE nama_menu LIKE ? OR deskripsi LIKE ?
            ORDER BY id DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $kata, $kata);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT id, nama_menu, harga, satuan, deskripsi
            FROM menu
            ORDER BY id DESC";
    $hasil = mysqli_query($koneksi, $sql);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Menu - Catering Berkah</title>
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
                <li><a href="data_menu.php" class="aktif">Data Menu</a></li>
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
                    <h1>Data Menu Catering</h1>
                    <p>Kelola daftar menu, harga, dan satuan.</p>
                </div>
                <a href="form_menu.php" class="btn">+ Tambah Menu</a>
            </div>

            <?php if ($status === "added") { ?>
                <p class="sukses">Menu berhasil ditambahkan.</p>
            <?php } elseif ($status === "updated") { ?>
                <p class="sukses">Menu berhasil diperbarui.</p>
            <?php } elseif ($status === "deleted") { ?>
                <p class="sukses">Menu berhasil dihapus.</p>
            <?php } ?>

            <form action="data_menu.php" method="get" class="form-cari">
                <input type="text" id="cari" name="cari" value="<?php echo htmlspecialchars($cari); ?>" placeholder="Cari nama menu...">
                <button type="submit" class="btn">Cari</button>
                <?php if ($cari !== "") { ?>
                    <a href="data_menu.php" class="btn btn-abu">Reset</a>
                <?php } ?>
            </form>

            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Satuan</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$hasil || mysqli_num_rows($hasil) === 0) { ?>
                            <tr>
                                <td colspan="6" class="teks-tengah">Menu tidak ditemukan.</td>
                            </tr>
                        <?php } else { ?>
                            <?php $no = 1; ?>
                            <?php while ($data = mysqli_fetch_assoc($hasil)) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><b><?php echo htmlspecialchars($data["nama_menu"]); ?></b></td>
                                <td>Rp <?php echo number_format((float) $data["harga"], 0, ",", "."); ?></td>
                                <td><?php echo htmlspecialchars($data["satuan"]); ?></td>
                                <td><?php echo htmlspecialchars($data["deskripsi"]); ?></td>
                                <td>
                                    <a href="edit_menu.php?id=<?php echo (int) $data["id"]; ?>" class="btn btn-sm">Edit</a>
                                    <form action="hapus_menu.php" method="post" class="form-inline-btn"
                                          onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                        <input type="hidden" name="id" value="<?php echo (int) $data["id"]; ?>">
                                        <button type="submit" class="btn btn-merah btn-sm">Hapus</button>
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
if ($hasil) {
    mysqli_free_result($hasil);
}
if (isset($stmt)) {
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);
?>
