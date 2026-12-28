<?php
require_once "auth.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_menu.php");
    exit;
}

$nama_menu = isset($_POST["nama_menu"]) ? trim($_POST["nama_menu"]) : "";
$harga     = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";
$satuan    = isset($_POST["satuan"]) ? trim($_POST["satuan"]) : "";
$deskripsi = isset($_POST["deskripsi"]) ? trim($_POST["deskripsi"]) : "";

if ($nama_menu === "" || $harga === "" || !ctype_digit($harga) || (int) $harga <= 0) {
    die("Nama menu dan harga wajib diisi dengan benar.");
}

$pilihan_satuan = array("Box", "Porsi", "Paket", "Buah", "Tray", "Pcs", "Cup");
if (!in_array($satuan, $pilihan_satuan, true)) {
    die("Satuan tidak valid.");
}

$harga_num = (float) $harga;
$sql = "INSERT INTO menu (nama_menu, harga, satuan, deskripsi) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sdss", $nama_menu, $harga_num, $satuan, $deskripsi);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    header("Location: data_menu.php?status=added");
    exit;
}

echo "Gagal menyimpan menu: " . htmlspecialchars(mysqli_stmt_error($stmt));
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
