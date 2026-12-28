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
            <div>
            <br><br>
                <label for="metode">Metode Pembayaran</label>
                <select id="metode" name="metode" required>
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="QRIS">QRIS</option>
                    <option value="E-Wallet">E-Wallet</option>
                </select>
            </div>

            <div id="blok_tunai">
                <p>
                    <label for="uang_bayar">Uang Diterima (Tunai)</label><br>
                    <input type="number" id="uang_bayar" name="uang_bayar" min="0" step="100">
                </p>
                <p>Kembalian: <strong id="teks_kembalian">Rp 0</strong></p>
            </div>
            <br><br>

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