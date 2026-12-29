<?php
require_once "auth.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id_transaksi   = isset($_POST["id_transaksi"]) ? (int) $_POST["id_transaksi"] : 0;
$redirect       = isset($_POST["redirect"]) ? $_POST["redirect"] : "dashboard";
$status_pesanan = isset($_POST["status_pesanan"]) ? $_POST["status_pesanan"] : "Selesai";

$pilihan_status = array("Selesai", "Dibatalkan");
if (!in_array($status_pesanan, $pilihan_status, true)) {
    $status_pesanan = "Selesai";
}

if ($id_transaksi > 0) {
    $stmt = mysqli_prepare($koneksi, "UPDATE transaksi SET status_pesanan = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status_pesanan, $id_transaksi);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);

$pesan = ($status_pesanan === "Dibatalkan") ? "dibatalkan" : "selesai";

if ($redirect === "list") {
    header("Location: data_transaksi.php?pesan=" . $pesan);
} elseif ($redirect === "detail" && $id_transaksi > 0) {
    header("Location: detail_transaksi.php?id=" . $id_transaksi . "&status=" . $pesan);
} else {
    header("Location: index.php?pesan=" . $pesan);
}
exit;
