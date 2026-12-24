<?php
require_once "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Transaksi</title>
</head>
<body>
    <h2>Form Transaksi Pesanan</h2>

    <form action="proses_transaksi.php" method="post">
        <h3>Data Pelanggan & Pengantaran</h3>

        <label>Nama Pelanggan</label><br>
        <input type="text" name="nama_pelanggan" required><br><br>

        <label>No. HP</label><br>
        <input type="text" name="no_hp" required><br><br>

        <label>Tanggal Pengantaran</label><br>
        <input type="date" name="tanggal_pengantaran" required><br><br>

        <label>Jam Pengantaran</label><br>
        <input type="time" name="jam_pengantaran" required><br><br>

        <label>Alamat Pengantaran</label><br>
        <textarea name="alamat_pengantaran" rows="3" required></textarea><br><br>

        <label>Catatan</label><br>
        <textarea name="catatan" rows="2"></textarea><br><br>

        <h3>Pilihan Menu </h3>
        <label>Menu</label><br>
        <select name="menu">
            <option value="">-- Pilih Menu --</option>
        </select><br><br>

        <label>Jumlah</label><br>
        <input type="number" name="jumlah" min="1" value="1" required><br><br>

                    <div>
                <label for="cara_bayar">Skema Pembayaran</label>
                <select id="cara_bayar" name="cara_bayar">
                    <option value="Lunas">Bayar Lunas (100% sekarang)</option>
                    <option value="DP">DP 30% (Sisa 70% maks. H-1)</option>
                </select>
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
            <br><br>

        <button type="submit">Simpan Transaksi</button>
    </form>
</body>
</html>