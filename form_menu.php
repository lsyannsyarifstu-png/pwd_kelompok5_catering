<?php
require_once "koneksi.php";
?>

<div style="max-width: 640px; margin: 0 auto;">
    <h1>Tambah Menu</h1>

    <form action="proses_menu.php" method="post">
        <label for="nama_menu">Nama Menu</label>
        <input type="text" id="nama_menu" name="nama_menu" maxlength="100" required>

        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="1" step="1" required>

        <label for="satuan">Satuan</label>
        <select id="satuan" name="satuan" required>
            <option value="Box">Box</option>
            <option value="Porsi">Porsi</option>
            <option value="Paket">Paket</option>
            <option value="Buah">Buah</option>
            <option value="Tray">Tray</option>
            <option value="Pcs">Pcs</option>
            <option value="Cup">Cup</option>
        </select>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"></textarea>

        <div style="margin-top: 16px;">
            <button type="submit">Simpan</button>
            <a href="data_menu.php">Batal</a>
        </div>
    </form>
</div>

<?php

?>