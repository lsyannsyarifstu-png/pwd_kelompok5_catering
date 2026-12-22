<?php
require_once "auth.php";
require_once "koneksi.php";

$menu = mysqli_query($koneksi, "SELECT id, nama_menu, harga, satuan FROM menu ORDER BY nama_menu ASC");
$pelanggan = mysqli_query($koneksi, "SELECT id, nama_pelanggan, no_hp, alamat FROM pelanggan ORDER BY nama_pelanggan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan - Hera Catering</title>
</head>
<body>
    <header>
        <a href="index.php"><img src="images/logo.jpg" alt="Logo Hera Catering" width="70">Hera Catering</a>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="form_transaksi.php">Buat Pesanan</a>
            <a href="data_menu.php">Menu</a>
            <a href="data_transaksi.php">Riwayat Pesanan</a>
        </nav>
        <div>
            <?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?>
            <form action="logout.php" method="post" onsubmit="return confirm('Yakin ingin keluar?');">
                <button type="submit">Logout</button>
            </form>
        </div>
    </header>
    <hr>
    <main>
        <h1>Buat Pesanan Baru</h1>
        <p><a href="data_transaksi.php">Lihat Riwayat Pesanan</a></p>

        <form action="proses_transaksi.php" method="post" id="form_transaksi">
            <h2>1. Pilih Menu Pesanan</h2>
            <table border="1" cellpadding="6" cellspacing="0">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="daftar_item">
                    <tr class="baris-item">
                        <td>
                            <select name="id_menu[]" class="pilih-menu" required>
                                <option value="">-- Pilih menu --</option>
                                <?php while ($m = mysqli_fetch_assoc($menu)) { ?>
                                    <option value="<?php echo (int) $m["id"]; ?>" data-harga="<?php echo $m["harga"]; ?>">
                                        <?php echo htmlspecialchars($m["nama_menu"] . " (" . $m["satuan"] . ")"); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </td>
                        <td>
                            <input type="number" name="jumlah[]" class="input-jumlah" min="1" value="1" required>
                        </td>
                        <td class="teks-harga">Rp 0</td>
                        <td class="teks-subtotal">Rp 0</td>
                        <td>
                            <button type="button" class="hapus-baris">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <p>
                <button type="button" id="tambah_baris">+ Tambah Menu</button>
            </p>

            <p>
                <label for="catatan">Catatan Pesanan (opsional)</label><br>
                <textarea id="catatan" name="catatan" rows="2"></textarea>
            </p>

            <hr>

            <!-- BAGIAN 2: DATA PELANGGAN & PENGANTARAN -->
            <h2>2. Data Pelanggan &amp; Pengantaran</h2>

            <!-- Daftar pelanggan dari database untuk rekomendasi otomatis -->
            <div id="data_pelanggan" hidden>
                <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
                    <div class="item-pelanggan"
                         data-id="<?php echo (int) $p["id"]; ?>"
                         data-nama="<?php echo htmlspecialchars($p["nama_pelanggan"]); ?>"
                         data-hp="<?php echo htmlspecialchars($p["no_hp"]); ?>"
                         data-alamat="<?php echo htmlspecialchars($p["alamat"]); ?>"></div>
                <?php } ?>
            </div>
<<<<<<< Updated upstream
            <div>
                <label for="metode">Metode Pembayaran</label>
=======

            <input type="hidden" id="id_pelanggan_terpilih" name="id_pelanggan_terpilih" value="">

            <p>
                <label for="nama_pelanggan">Nama Pelanggan / Atas Nama</label><br>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" maxlength="100" required>
                <div id="rekomendasi_pelanggan"></div>
                <div id="info_pelanggan" hidden>
                    <span id="teks_info_pelanggan"></span>
                    <button type="button" id="reset_pelanggan">Ganti</button>
                </div>
            </p>

            <p>
                <label for="no_hp">Nomor HP (hanya angka)</label><br>
                <input type="text" id="no_hp" name="no_hp" maxlength="20" required>
            </p>

            <p>
                <label for="tanggal_pengantaran">Tanggal Pengantaran</label><br>
                <input type="date" id="tanggal_pengantaran" name="tanggal_pengantaran" required>
                <small>Hari: <strong id="hari_pengantaran">-</strong></small>
            </p>

            <p>
                <label for="jam_pengantaran">Jam Pengantaran</label><br>
                <input type="time" id="jam_pengantaran" name="jam_pengantaran" required>
            </p>

            <p>
                <label for="alamat_pengantaran">Alamat Pengantaran</label><br>
                <textarea id="alamat_pengantaran" name="alamat_pengantaran" rows="3" required></textarea>
            </p>

            <hr>

            <!-- BAGIAN 3: PEMBAYARAN -->
            <h2>3. Pembayaran</h2>
            <p id="pesan_aturan">Pilih tanggal pengantaran. Pengantaran hari yang sama wajib bayar lunas.</p>
            <p>Total Harga: <strong id="total_harga">Rp 0</strong></p>
            <p id="ringkasan_dp">Bayar Sekarang: Rp 0 (Lunas)</p>

            <p>
                <label for="cara_bayar">Skema Pembayaran</label><br>
                <select id="cara_bayar" name="cara_bayar">
                    <option value="Lunas">Bayar Lunas (100%)</option>
                    <option value="DP">DP 30%</option>
                </select>
            </p>

            <p>
                <label for="metode">Metode Pembayaran</label><br>
>>>>>>> Stashed changes
                <select id="metode" name="metode" required>
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="QRIS">QRIS</option>
                    <option value="E-Wallet">E-Wallet</option>
                </select>
<<<<<<< Updated upstream
            </div>
=======
            </p>
>>>>>>> Stashed changes

            <div id="blok_tunai">
                <p>
                    <label for="uang_bayar">Uang Diterima (Tunai)</label><br>
                    <input type="number" id="uang_bayar" name="uang_bayar" min="0" step="100">
                </p>
                <p>Kembalian: <strong id="teks_kembalian">Rp 0</strong></p>
            </div>

            <p>
                <button type="submit" id="btn_simpan">Simpan Pesanan</button>
                <a href="data_transaksi.php">Batal</a>
            </p>
        </form>
    </main>

    <hr>
    <footer>
        <p>&copy; 2026 Sistem Manajemen Toko Catering</p>
    </footer>

    <script src="js/transaksi.js"></script>
</body>
</html>
<?php
mysqli_free_result($menu);
mysqli_free_result($pelanggan);
mysqli_close($koneksi);
?>