<?php
require_once "auth.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_transaksi.php");
    exit;
}

$id_transaksi  = isset($_POST["id_transaksi"]) ? (int) $_POST["id_transaksi"] : 0;
$metode        = isset($_POST["metode"]) ? trim($_POST["metode"]) : "Tunai";
$redirect      = isset($_POST["redirect"]) ? $_POST["redirect"] : "list";
$uang_diterima = isset($_POST["uang_diterima"]) && $_POST["uang_diterima"] !== ""
                 ? (float) $_POST["uang_diterima"] : 0;
$id_user       = (int) $_SESSION["user_id"];
$jenis         = "Pelunasan";

$metode_valid = array("Tunai", "Transfer", "QRIS");
if (!in_array($metode, $metode_valid, true)) {
    $metode = "Tunai";
}

if ($id_transaksi > 0) {
    // Ambil total tagihan transaksi
    $stmt_t = mysqli_prepare($koneksi, "SELECT total FROM transaksi WHERE id = ?");
    mysqli_stmt_bind_param($stmt_t, "i", $id_transaksi);
    mysqli_stmt_execute($stmt_t);
    $res_t = mysqli_stmt_get_result($stmt_t);
    $row_t = mysqli_fetch_assoc($res_t);
    mysqli_free_result($res_t);
    mysqli_stmt_close($stmt_t);

    // Hitung total yang sudah dibayar
    $stmt_p = mysqli_prepare($koneksi, "SELECT SUM(jumlah) AS sudah_dibayar FROM pembayaran WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmt_p, "i", $id_transaksi);
    mysqli_stmt_execute($stmt_p);
    $res_p = mysqli_stmt_get_result($stmt_p);
    $row_p = mysqli_fetch_assoc($res_p);
    mysqli_free_result($res_p);
    mysqli_stmt_close($stmt_p);

    $total_tagihan = $row_t ? (float) $row_t["total"] : 0;
    $sudah_dibayar = $row_p ? (float) $row_p["sudah_dibayar"] : 0;
    $sisa_asli = $total_tagihan - $sudah_dibayar;

    if ($sisa_asli > 0) {
        if ($metode === "Tunai" && $uang_diterima > 0) {
            if ($uang_diterima < $sisa_asli) {
                mysqli_close($koneksi);
                header("Location: detail_transaksi.php?id=" . $id_transaksi . "&status=tunai_kurang");
                exit;
            }
            $_SESSION["struk_tunai"][$id_transaksi] = array(
                "uang_diterima" => $uang_diterima,
                "kembalian"     => $uang_diterima - $sisa_asli
            );
        }

        $stmt = mysqli_prepare($koneksi, "INSERT INTO pembayaran (id_transaksi, id_user, jenis, jumlah, metode) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iisds", $id_transaksi, $id_user, $jenis, $sisa_asli, $metode);
        if (!mysqli_stmt_execute($stmt)) {
            die("Gagal menyimpan pelunasan: " . htmlspecialchars(mysqli_stmt_error($stmt)));
        }
        mysqli_stmt_close($stmt);

        $stmt_upd = mysqli_prepare($koneksi, "UPDATE transaksi SET status_pembayaran = 'Lunas' WHERE id = ?");
        mysqli_stmt_bind_param($stmt_upd, "i", $id_transaksi);
        mysqli_stmt_execute($stmt_upd);
        mysqli_stmt_close($stmt_upd);
    }
}

mysqli_close($koneksi);

if ($redirect === "detail" && $id_transaksi > 0) {
    header("Location: detail_transaksi.php?id=" . $id_transaksi . "&status=lunas");
    exit;
}

header("Location: data_transaksi.php?pesan=lunas");
exit;
