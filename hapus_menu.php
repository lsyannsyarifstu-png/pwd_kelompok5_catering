<?php
require_once "auth.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_menu.php");
    exit;
}

$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";
if ($id === "" || !ctype_digit($id)) {
    die("ID tidak valid.");
}

$sql = "DELETE FROM menu WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data_menu.php?status=deleted");
    exit;
}

echo "Gagal menghapus menu (mungkin sudah dipakai di transaksi): " . htmlspecialchars(mysqli_stmt_error($stmt));
