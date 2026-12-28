<?php
require_once "auth.php";
require_once "koneksi.php";

$judul_halaman = "Laporan Pendapatan - Catering Hijau";
$menu_aktif = "laporan";
$cari = trim($_GET["cari"] ?? "");

if ($cari !== "") {
    $kata = "%" . $cari . "%";
    $sql = "SELECT pb.id, pb.id_transaksi, p.nama_pelanggan, pb.jenis, pb.metode, pb.jumlah,
                   DATE_FORMAT(pb.tanggal_bayar, '%d-%m-%Y %H:%i') AS waktu
            FROM pembayaran pb
            JOIN transaksi t ON pb.id_transaksi = t.id
            JOIN pelanggan p ON t.id_pelanggan = p.id
            WHERE p.nama_pelanggan LIKE ?
               OR pb.metode LIKE ?
               OR pb.jenis LIKE ?
               OR CAST(pb.id_transaksi AS CHAR) LIKE ?
            ORDER BY pb.id DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $kata, $kata, $kata, $kata);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT pb.id, pb.id_transaksi, p.nama_pelanggan, pb.jenis, pb.metode, pb.jumlah,
                   DATE_FORMAT(pb.tanggal_bayar, '%d-%m-%Y %H:%i') AS waktu
            FROM pembayaran pb
            JOIN transaksi t ON pb.id_transaksi = t.id
            JOIN pelanggan p ON t.id_pelanggan = p.id
            ORDER BY pb.id DESC";
    $hasil = mysqli_query($koneksi, $sql);
}

$total_pendapatan = 0;

require_once "header.php";
?>

<div class="card">
    <div class="page-header">
        <div>
            <h1>Laporan Pendapatan</h1>
            <p class="subtitle">Catatan seluruh pembayaran masuk dari pesanan pelanggan.</p>
        </div>
    </div>

    <form action="laporan.php" method="get" class="search-bar">
        <input type="text" id="cari" name="cari" value="<?= htmlspecialchars($cari); ?>" placeholder="Cari nama pelanggan, ID transaksi, atau metode...">
        <button type="submit" class="btn">Cari</button>
        <?php if ($cari !== "") { ?>
            <a href="laporan.php" class="btn btn-secondary">Reset</a>
        <?php } ?>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu Bayar</th>
                    <th>ID Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Jenis</th>
                    <th>Metode</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($hasil) === 0) { ?>
                    <tr>
                        <td colspan="7" class="empty-state">Belum ada data pembayaran yang sesuai.</td>
                    </tr>
                <?php } else { ?>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($hasil)) {
                        $total_pendapatan = $total_pendapatan + $row["jumlah"];
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row["waktu"]); ?></td>
                        <td>
                            <a href="detail_transaksi.php?id=<?= (int) $row["id_transaksi"]; ?>">
                                #<?= (int) $row["id_transaksi"]; ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($row["nama_pelanggan"]); ?></td>
                        <td><?= htmlspecialchars($row["jenis"]); ?></td>
                        <td><?= htmlspecialchars($row["metode"]); ?></td>
                        <td class="rupiah" data-nilai="<?= htmlspecialchars($row["jumlah"]); ?>">
                            Rp <?= htmlspecialchars($row["jumlah"]); ?>
                        </td>
                    </tr>
                    <?php } ?>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" style="text-align:right;">Total Pendapatan</th>
                    <th class="rupiah" data-nilai="<?= htmlspecialchars($total_pendapatan); ?>">
                        Rp <?= htmlspecialchars($total_pendapatan); ?>
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php
mysqli_free_result($hasil);
require_once "footer.php";
?>
