<?php
require_once "auth.php";
require_once "koneksi.php";

$nama_user = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "Admin";

$pelanggan_list = array();
$result_pelanggan = mysqli_query($koneksi, "SELECT id, nama_pelanggan, no_hp, alamat FROM pelanggan ORDER BY nama_pelanggan ASC");
if ($result_pelanggan) {
    while ($row = mysqli_fetch_assoc($result_pelanggan)) {
        $pelanggan_list[] = $row;
    }
    mysqli_free_result($result_pelanggan);
}

$menu_list = array();
$result_menu = mysqli_query($koneksi, "SELECT id, nama_menu, harga, satuan, deskripsi FROM menu ORDER BY nama_menu ASC");
if ($result_menu) {
    while ($row = mysqli_fetch_assoc($result_menu)) {
        $menu_list[] = $row;
    }
    mysqli_free_result($result_menu);
}

$hari_ini = date("Y-m-d");
$pesan = isset($_GET["pesan"]) ? $_GET["pesan"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan - Catering Berkah</title>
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
                <li><a href="form_transaksi.php" class="aktif">Buat Pesanan</a></li>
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
        <div class="baris-judul">
            <div>
                <h1>Buat Pesanan Baru</h1>
            </div>
            <a href="data_transaksi.php" class="btn btn-abu btn-sm">Lihat Riwayat Pesanan</a>
        </div>

        <?php if ($pesan === "gagal") { ?>
            <p class="gagal">Gagal menyimpan pesanan. Periksa kembali data pelanggan dan menu yang dipilih.</p>
        <?php } elseif ($pesan === "tanggal_lewat") { ?>
            <p class="gagal">Tanggal pengantaran tidak boleh kurang dari hari ini.</p>
        <?php } elseif ($pesan === "tunai_kurang") { ?>
            <p class="gagal">Uang tunai yang diterima kurang dari nominal yang harus dibayar.</p>
        <?php } ?>

        <form action="proses_transaksi.php" method="post" id="form_transaksi">
            <section class="kartu">
                <h2>1. Pilih Menu Pesanan</h2>
                <p>pilih menu di bawah untuk menambahkan ke daftar pesanan.</p>
                <div class="menu-grid">
                    <?php foreach ($menu_list as $m) { ?>
                        <div class="menu-card menu-card-pilih" onclick="tambahMenu(<?php echo (int) $m["id"]; ?>)">
                            <h3><?php echo htmlspecialchars($m["nama_menu"]); ?></h3>
                            <p class="deskripsi-menu"><?php echo htmlspecialchars($m["deskripsi"]); ?></p>
                            <p class="harga-menu">Rp <?php echo number_format((float) $m["harga"], 0, ",", "."); ?> / <?php echo htmlspecialchars($m["satuan"]); ?></p>
                        </div>
                    <?php } ?>
                </div>

                <hr>

                <h3>Menu yang Dipilih</h3>
                <p id="info_kosong">Belum ada menu yang dipilih. Pilih salah satu menu di atas.</p>

                <div class="tabel-wrap" id="tabel_pilihan" style="display: none;">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Menu</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menu_list as $m) { ?>
                                <tr id="baris-menu-<?php echo (int) $m["id"]; ?>" style="display: none;">
                                    <td>
                                        <b><?php echo htmlspecialchars($m["nama_menu"]); ?></b>
                                        <input type="hidden" name="id_menu[]" value="<?php echo (int) $m["id"]; ?>">
                                    </td>
                                    <td>Rp <?php echo number_format((float) $m["harga"], 0, ",", "."); ?></td>
                                    <td>
                                        <input type="number" name="jumlah[]" id="jumlah-menu-<?php echo (int) $m["id"]; ?>"
                                               class="input-jumlah" min="0" value="0"
                                               data-id="<?php echo (int) $m["id"]; ?>"
                                               data-harga="<?php echo (int) $m["harga"]; ?>">
                                    </td>
                                    <td>Rp <span id="subtotal-menu-<?php echo (int) $m["id"]; ?>" class="teks-subtotal">0</span></td>
                                    <td>
                                        <button type="button" class="btn btn-merah btn-sm" onclick="hapusMenu(<?php echo (int) $m["id"]; ?>)">Hapus</button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <section class="kartu">
                <h2>2. Data Pelanggan &amp; Pengantaran</h2>

                <div class="grid-2">
                    <div>
                        <label for="id_pelanggan">Pilih Pelanggan Terdaftar (Opsional)</label>
                        <select id="id_pelanggan" name="id_pelanggan">
                            <option value="">-- Pelanggan Baru (Isi Manual di Bawah) --</option>
                            <?php foreach ($pelanggan_list as $p) { ?>
                                <option value="<?php echo (int) $p["id"]; ?>"
                                        data-nama="<?php echo htmlspecialchars($p["nama_pelanggan"]); ?>"
                                        data-hp="<?php echo htmlspecialchars($p["no_hp"]); ?>"
                                        data-alamat="<?php echo htmlspecialchars($p["alamat"]); ?>">
                                    <?php echo htmlspecialchars($p["nama_pelanggan"] . " (" . $p["no_hp"] . ")"); ?>
                                </option>
                            <?php } ?>
                        </select>

                        <label for="nama_pelanggan">Nama Pelanggan</label>
                        <input type="text" id="nama_pelanggan" name="nama_pelanggan" placeholder="Contoh: Budi Santoso" required>

                        <label for="no_hp">Nomor HP</label>
                        <input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 08123456789" required>
                    </div>

                    <div>
                        <label for="tanggal_pengantaran">Tanggal Pengantaran</label>
                        <input type="date" id="tanggal_pengantaran" name="tanggal_pengantaran" min="<?php echo $hari_ini; ?>" value="<?php echo $hari_ini; ?>" required>

                        <label for="jam_pengantaran">Jam Pengantaran</label>
                        <input type="time" id="jam_pengantaran" name="jam_pengantaran" value="12:00" required>

                        <label for="alamat_pengantaran">Alamat Pengantaran</label>
                        <textarea id="alamat_pengantaran" name="alamat_pengantaran" rows="2" placeholder="Masukkan alamat lengkap pengantaran..." required></textarea>

                        <label for="catatan">Catatan Pesanan (Opsional)</label>
                        <input type="text" id="catatan" name="catatan" placeholder="Contoh: Sambal dipisah">
                    </div>
                </div>
            </section>
            <section class="kartu">
                <h2>3. Pembayaran</h2>

                <div class="grid-3">
                    <div>
                        <label for="skema_bayar">Skema Pembayaran</label>
                        <select id="skema_bayar" name="skema_bayar" required>
                            <option value="Lunas">Lunas (100%)</option>
                            <option value="DP">DP (30%)</option>
                        </select>
                    </div>
                    <div>
                        <label for="metode">Metode Bayar</label>
                        <select id="metode" name="metode" required>
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer">Transfer</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>
                    <div>
                        <label for="uang_diterima">Uang Diterima (khusus Tunai)</label>
                        <input type="number" id="uang_diterima" name="uang_diterima" min="0" value="0">
                    </div>
                </div>

                <div class="kotak-total">
                    <p>Total Tagihan: <b>Rp <span id="tampil_total">0</span></b></p>
                    <p>Harus Dibayar Sekarang: <b>Rp <span id="tampil_bayar">0</span></b></p>
                    <p id="baris_kembalian">Kembalian: <b>Rp <span id="tampil_kembalian">0</span></b></p>
                </div>

                <div class="baris-tombol">
                    <button type="submit" class="btn">Simpan Pesanan</button>
                    <button type="reset" class="btn btn-abu" id="btn_reset">Reset</button>
                </div>
            </section>
        </form>
    </main>

    <footer class="no-print">
        <p>&copy; 2026 Catering Berkah - Sistem Pemesanan Catering</p>
    </footer>

<script src="js/script.js"></script>
</body>
</html>
<<<<<<< HEAD
<?php mysqli_close($koneksi); ?>
=======
<?php mysqli_close($koneksi); ?>
>>>>>>> d8cfb8330fcd938a147171c8c760d70e4d14d77c
