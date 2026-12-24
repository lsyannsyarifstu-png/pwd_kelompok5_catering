<?php
require_once "auth.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_menu.php");
    exit;
}

$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";
$nama_menu = trim($_POST["nama_menu"] ?? "");
$harga = trim($_POST["harga"] ?? "");
$satuan = trim($_POST["satuan"] ?? "");
$deskripsi = trim($_POST["deskripsi"] ?? "");

if ($id === "" || !ctype_digit($id)) {
    die("ID tidak valid.");
}

if ($nama_menu === "" || $harga === "" || !ctype_digit($harga) || (int) $harga <= 0) {
    die("Nama menu dan harga wajib diisi dengan benar.");
}

$pilihan_satuan = ["Box", "Porsi", "Paket", "Buah", "Tray", "Pcs", "Cup"];
if (!in_array($satuan, $pilihan_satuan, true)) {
    die("Satuan tidak valid.");
}

$sql = "UPDATE menu
        SET nama_menu = ?, harga = ?, satuan = ?, deskripsi = ?
        WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sdssi", $nama_menu, $harga, $satuan, $deskripsi, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data_menu.php?status=updated");
    exit;
}

echo "Gagal memperbarui menu: " . htmlspecialchars(mysqli_stmt_error($stmt));
