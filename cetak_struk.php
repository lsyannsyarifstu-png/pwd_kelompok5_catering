<?php
require_once "auth.php";
require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
if ($id === "" || !ctype_digit($id)) {
    die("ID transaksi tidak valid.");
}

$sql1 = "SELECT v.id,
                v.hari_pengantaran, DATE_FORMAT(v.tanggal_pengantaran, '%d-%m-%Y') AS tanggal_antar,
                TIME_FORMAT(v.jam_pengantaran, '%H:%i') AS jam_antar,
                v.alamat_pengantaran, v.catatan,
                v.total, v.total_dibayar, v.sisa_bayar, v.status_pembayaran,
                p.nama_pelanggan, p.no_hp, u.nama_lengkap AS petugas
         FROM v_transaksi v
         JOIN pelanggan p ON v.id_pelanggan = p.id
         JOIN users u ON v.id_user = u.id
         WHERE v.id = ?";
$stmt1 = mysqli_prepare($koneksi, $sql1);
mysqli_stmt_bind_param($stmt1, "i", $id);
mysqli_stmt_execute($stmt1);
$res1 = mysqli_stmt_get_result($stmt1);
$pesanan = mysqli_fetch_assoc($res1);

if (!$pesanan) {
    die("Transaksi tidak ditemukan.");
}

$sql2 = "SELECT m.nama_menu, m.satuan, d.jumlah, d.harga_satuan, d.subtotal
         FROM detail_transaksi d
         JOIN menu m ON d.id_menu = m.id
         WHERE d.id_transaksi = ?";
$stmt2 = mysqli_prepare($koneksi, $sql2);
mysqli_stmt_bind_param($stmt2, "i", $id);
mysqli_stmt_execute($stmt2);
$res2 = mysqli_stmt_get_result($stmt2);

$judul_halaman = "Struk Pesanan #" . (int) $pesanan["id"];
$menu_aktif = "transaksi";
require_once "header.php";
?>

<div class="card" style="max-width: 680px; margin: 0 auto;">
    <div class="page-header">
        <h1>Struk Pesanan #<?= (int) $pesanan["id"]; ?></h1>
        <a href="detail_transaksi.php?id=<?= (int) $pesanan["id"]; ?>" class="btn btn-secondary">Kembali</a>
    </div>

    <pre class="struk-teks">STRUK PESANAN #<?= (int) $pesanan["id"]; ?> - CATERING HIJAU
----------------------------------------
Pelanggan : <?= htmlspecialchars($pesanan["nama_pelanggan"]); ?>

No. HP    : <?= htmlspecialchars($pesanan["no_hp"]); ?>

Petugas   : <?= htmlspecialchars($pesanan["petugas"]); ?>

Antar     : <?= htmlspecialchars($pesanan["hari_pengantaran"] . ", " . $pesanan["tanggal_antar"] . " " . $pesanan["jam_antar"]); ?>

Alamat    : <?= htmlspecialchars($pesanan["alamat_pengantaran"]); ?>


Daftar Menu:
<?php while ($item = mysqli_fetch_assoc($res2)) { ?>- <?= htmlspecialchars($item["nama_menu"]); ?> (<?= (int) $item["jumlah"]; ?> <?= htmlspecialchars($item["satuan"]); ?>) = <span class="rupiah" data-nilai="<?= htmlspecialchars($item["subtotal"]); ?>">Rp <?= htmlspecialchars($item["subtotal"]); ?></span>
<?php } ?><?php if (trim($pesanan["catatan"]) !== "") { ?>

Catatan   : <?= htmlspecialchars($pesanan["catatan"]); ?>
<?php } ?>

Total     : <span class="rupiah" data-nilai="<?= htmlspecialchars($pesanan["total"]); ?>">Rp <?= htmlspecialchars($pesanan["total"]); ?></span>
Dibayar   : <span class="rupiah" data-nilai="<?= htmlspecialchars($pesanan["total_dibayar"]); ?>">Rp <?= htmlspecialchars($pesanan["total_dibayar"]); ?></span>
Sisa      : <span class="rupiah" data-nilai="<?= htmlspecialchars($pesanan["sisa_bayar"]); ?>">Rp <?= htmlspecialchars($pesanan["sisa_bayar"]); ?></span>
Status    : <?= htmlspecialchars($pesanan["status_pembayaran"]); ?></pre>
</div>

<?php
mysqli_free_result($res1);
mysqli_free_result($res2);
require_once "footer.php";
?>
