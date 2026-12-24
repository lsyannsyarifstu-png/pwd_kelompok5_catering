<?php
require_once "auth.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_menu.php");
    exit;
}

$nama_menu = trim($_POST["nama_menu"] ?? "");
$harga = trim($_POST["harga"] ?? "");
$satuan = trim($_POST["satuan"] ?? "");
$deskripsi = trim($_POST["deskripsi"] ?? "");

if ($nama_menu === "" || $harga === "" || !ctype_digit($harga) || (int) $harga <= 0) {
    die("Nama menu dan harga wajib diisi dengan benar.");
}

$pilihan_satuan = ["Box", "Porsi", "Paket", "Buah", "Tray", "Pcs", "Cup"];
if (!in_array($satuan, $pilihan_satuan, true)) {
    die("Satuan tidak valid.");
}

// Ambil id_kategori default agar kompatibel dengan skema database
$res_kat = mysqli_query($koneksi, "SELECT id FROM kategori_menu ORDER BY id ASC LIMIT 1");
$kat = $res_kat ? mysqli_fetch_assoc($res_kat) : null;
if ($kat) {
    $id_kategori = (int) $kat["id"];
} else {
    mysqli_query($koneksi, "INSERT INTO kategori_menu (nama_kategori) VALUES ('Umum')");
    $res_kat_baru = mysqli_query($koneksi, "SELECT id FROM kategori_menu ORDER BY id DESC LIMIT 1");
    $kat_baru = mysqli_fetch_assoc($res_kat_baru);
    $id_kategori = (int) $kat_baru["id"];
}

$sql = "INSERT INTO menu (id_kategori, nama_menu, harga, satuan, deskripsi)
        VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "isdss", $id_kategori, $nama_menu, $harga, $satuan, $deskripsi);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data_menu.php?status=added");
    exit;
}

echo "Gagal menyimpan menu: " . htmlspecialchars(mysqli_stmt_error($stmt));
