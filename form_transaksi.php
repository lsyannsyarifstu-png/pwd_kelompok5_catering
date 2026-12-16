<?php
require_once "auth.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Transaksi</title>
</head>
<body>
    <h2>Form Transaksi Pesanan</h2>
    <p>
        <a href="index.php">Beranda</a> |
        <a href="data_transaksi.php">Riwayat Transaksi</a>
    </p>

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
            <option value="">-- Nanti diisi dari tabel menu --</option>
        </select><br><br>

        <label>Jumlah</label><br>
        <input type="number" name="jumlah" min="1" value="1" required><br><br>

        <button type="submit">Simpan Transaksi</button>
    </form>
</body>
</html>