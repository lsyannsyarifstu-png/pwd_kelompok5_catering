<?php
require_once "auth.php";
require_once "koneksi.php";

$judul_halaman = "Data Menu - Catering Hijau";
$menu_aktif = "menu";
$status = $_GET["status"] ?? "";
$cari = trim($_GET["cari"] ?? "");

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

require_once "header.php";
?>

<div class="card">
    <div class="page-header">
        <div>
            <h1>Data Menu Catering</h1>
            <p class="subtitle">Kelola daftar menu, harga, dan satuan yang tersedia.</p>
        </div>
        <a href="form_menu.php" class="btn">+ Tambah Menu</a>
    </div>

    <?php if ($status === "added") { ?>
        <div class="alert alert-info">Menu berhasil ditambahkan.</div>
    <?php } elseif ($status === "updated") { ?>
        <div class="alert alert-info">Menu berhasil diperbarui.</div>
    <?php } elseif ($status === "deleted") { ?>
        <div class="alert alert-info">Menu berhasil dihapus.</div>
    <?php } ?>

    <form action="data_menu.php" method="get" class="search-bar">
        <input type="text" id="cari" name="cari" value="<?= htmlspecialchars($cari); ?>" placeholder="Cari nama menu...">
        <button type="submit" class="btn">Cari</button>
        <?php if ($cari !== "") { ?>
            <a href="data_menu.php" class="btn btn-secondary">Reset</a>
        <?php } ?>
    </form>

    <div class="table-wrap">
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
                <?php if (mysqli_num_rows($hasil) === 0) { ?>
                    <tr>
                        <td colspan="6" class="empty-state">Menu tidak ditemukan.</td>
                    </tr>
                <?php } else { ?>
                    <?php $no = 1; ?>
                    <?php while ($data = mysqli_fetch_assoc($hasil)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= htmlspecialchars($data["nama_menu"]); ?></strong></td>
                        <td class="rupiah" data-nilai="<?= htmlspecialchars($data["harga"]); ?>">
                            Rp <?= htmlspecialchars($data["harga"]); ?>
                        </td>
                        <td><?= htmlspecialchars($data["satuan"]); ?></td>
                        <td><?= htmlspecialchars($data["deskripsi"]); ?></td>
                        <td>
                            <a href="edit_menu.php?id=<?= (int) $data["id"]; ?>" class="btn btn-sm">Edit</a>
                            <form action="hapus_menu.php" method="post" style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                <input type="hidden" name="id" value="<?= (int) $data["id"]; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php
mysqli_free_result($hasil);
require_once "footer.php";
?>
