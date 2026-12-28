<?php
require_once "auth.php";
require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
if ($id === "" || !ctype_digit($id)) {
    die("ID tidak valid.");
}

$sql = "SELECT * FROM menu WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data menu tidak ditemukan.");
}

$judul_halaman = "Edit Menu - Catering Hijau";
$menu_aktif = "menu";
require_once "header.php";
?>

<div class="card" style="max-width: 640px; margin: 0 auto;">
    <h1>Edit Menu</h1>

    <form action="proses_update_menu.php" method="post" class="form-validasi">
        <input type="hidden" name="id" value="<?= (int) $data["id"]; ?>">

        <label for="nama_menu">Nama Menu</label>
        <input type="text" id="nama_menu" name="nama_menu"
               value="<?= htmlspecialchars($data["nama_menu"]); ?>" maxlength="100" required>

        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga"
               value="<?= (int) $data["harga"]; ?>" min="1" step="1" required>

        <label for="satuan">Satuan</label>
        <select id="satuan" name="satuan" required>
            <option value="Box" <?= $data["satuan"] === "Box" ? "selected" : ""; ?>>Box</option>
            <option value="Porsi" <?= $data["satuan"] === "Porsi" ? "selected" : ""; ?>>Porsi</option>
            <option value="Paket" <?= $data["satuan"] === "Paket" ? "selected" : ""; ?>>Paket</option>
            <option value="Buah" <?= $data["satuan"] === "Buah" ? "selected" : ""; ?>>Buah</option>
            <option value="Tray" <?= $data["satuan"] === "Tray" ? "selected" : ""; ?>>Tray</option>
            <option value="Pcs" <?= $data["satuan"] === "Pcs" ? "selected" : ""; ?>>Pcs</option>
            <option value="Cup" <?= $data["satuan"] === "Cup" ? "selected" : ""; ?>>Cup</option>
        </select>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"><?= htmlspecialchars($data["deskripsi"]); ?></textarea>

        <div style="margin-top: 16px;">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="data_menu.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php
require_once "footer.php";
?>
