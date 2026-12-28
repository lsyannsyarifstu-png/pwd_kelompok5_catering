<?php
require_once "auth.php";
require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
if ($id === "" || !ctype_digit($id)) {
    die("ID tidak valid.");
}
$id_int = (int) $id;

$sql = "SELECT * FROM menu WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_int);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if (!$data) {
    die("Data menu tidak ditemukan.");
}

$nama_user = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "Admin";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Catering Berkah</title>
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
        <section class="kartu kartu-form">
            <h1>Edit Menu</h1>

            <form action="proses_update_menu.php" method="post" class="form-validasi">
                <input type="hidden" name="id" value="<?php echo (int) $data["id"]; ?>">

                <label for="nama_menu">Nama Menu</label>
                <input type="text" id="nama_menu" name="nama_menu"
                       value="<?php echo htmlspecialchars($data["nama_menu"]); ?>" maxlength="100" required>

                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga"
                       value="<?php echo (int) $data["harga"]; ?>" min="1" step="1" required>

                <label for="satuan">Satuan</label>
                <select id="satuan" name="satuan" required>
                    <option value="Box" <?php echo $data["satuan"] === "Box" ? "selected" : ""; ?>>Box</option>
                    <option value="Porsi" <?php echo $data["satuan"] === "Porsi" ? "selected" : ""; ?>>Porsi</option>
                    <option value="Paket" <?php echo $data["satuan"] === "Paket" ? "selected" : ""; ?>>Paket</option>
                    <option value="Buah" <?php echo $data["satuan"] === "Buah" ? "selected" : ""; ?>>Buah</option>
                    <option value="Tray" <?php echo $data["satuan"] === "Tray" ? "selected" : ""; ?>>Tray</option>
                    <option value="Pcs" <?php echo $data["satuan"] === "Pcs" ? "selected" : ""; ?>>Pcs</option>
                    <option value="Cup" <?php echo $data["satuan"] === "Cup" ? "selected" : ""; ?>>Cup</option>
                </select>

                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($data["deskripsi"]); ?></textarea>

                <div class="baris-tombol">
                    <button type="submit" class="btn">Simpan Perubahan</button>
                    <a href="data_menu.php" class="btn btn-abu">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="footer no-print">
        <p>&copy; 2026 Catering Berkah - Sistem Pemesanan Catering</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
