<?php
require_once 'auth.php';
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_transaksi.php');
    exit;
}

$id_user = (int) $_SESSION["user_id"];
$id_pelanggan = isset($_POST["id_pelanggan"]) ? (int) $_POST["id_pelanggan"] : 0;
$nama_pelanggan = isset($_POST["nama_pelanggan"]) ? trim($_POST["nama_pelanggan"]) : "";
$no_hp = isset($_POST["no_hp"]) ? trim($_POST["no_hp"]) : "";
$alamat_pengantaran = isset($_POST["alamat_pengantaran"]) ? trim($_POST["alamat_pengantaran"]) : "";
$tanggal_pengantaran = isset($_POST["tanggal_pengantaran"]) ? trim($_POST["tanggal_pengantaran"]) : "";
$jam_pengantaran = isset($_POST["jam_pengantaran"]) ? trim($_POST["jam_pengantaran"]) : "";
$catatan = isset($_POST["catatan"]) ? trim($_POST["catatan"]) : "";
$id_menu = isset($_POST["id_menu"]) ? $_POST["id_menu"] : array();
$jumlah  = isset($_POST["jumlah"]) ? $_POST["jumlah"] : array();
$skema_bayar = isset($_POST["skema_bayar"]) ? $_POST["skema_bayar"] : "Lunas";
$metode  = isset($_POST["metode"]) ? trim($_POST["metode"]) : "Tunai";
$uang_diterima = isset($_POST["uang_diterima"]) && $_POST["uang_diterima"] !== ""
                ? (float) $_POST["uang_diterima"] : 0;
$hari_ini = date("y-m-d");

if ($tanggal_pengantaran === "" || $jam_pengantaran === "" || empty($id_menu) || empty($jumlah)) {
    header("Location: form_transaksi.php?pesan=gagal");
    exit;
}
if ($tanggal_pengantaran < $hari_ini) {
    header("Location: form_transaksi.php?pesan=tanggal_lewat");
    exit;
}
$metode_validasi = array("Tunai", "Transfer", "E-Wallet", "QRIS");
if (!in_array($metode, $metode_validasi, true)) {
    $metode = "Tunai";
}

// jika pesan hari ini dan diatar hari ini juga, maka otomatis harus bayarnya lunas
if ($tanggal_pengantaran <= $hari_ini) {
    $skema_bayar = "Lunas";
}

// untuk Cek atau simpan data pelanggan
if ($id_pelanggan > 0) {
    $stmt_pelanggan = mysqli_prepare($koneksi, "SELECT id, alamat FROM pelanggan WHERE id = ?");
    mysqli_stmt_bind_param($stmt_pelanggan, "i", $id_pelanggan);
    mysqli_stmt_execute($stmt_pelanggan);
    $result_pelanggan = mysqli_stmt_get_result($stmt_pelanggan);
    $row_pelanggan = mysqli_fetch_assoc($result_pelanggan);
    mysqli_free_result($result_pelanggan);
    mysqli_stmt_close($stmt_pelanggan);

    if (!$row_pelanggan) {
        header("Location: form_transaksi.php?pesan=gagal");
        exit;
    }
    if ($alamat_pengantaran === "") {
        $alamat_pengantaran = $row_pelanggan["alamat"];
    }
} else {
    if ($nama_pelanggan === "" || $no_hp === "" || $alamat_pengantaran === "") {
        header("Location: form_transaksi.php?pesan=gagal");
        exit;
    }

    // Cek apakah nomr hp sudah terdaftar atau blm
    $stmt_hp = mysqli_prepare($koneksi, "SELECT id FROM pelanggan WHERE no_hp = ?");
    mysqli_stmt_bind_param($stmt_hp, "s", $no_hp);
    mysqli_stmt_execute($stmt_hp);
    $result_hp = mysqli_stmt_get_result($stmt_hp);
    $pelanggan_lama = mysqli_fetch_assoc($result_hp);
    mysqli_free_result($result_hp);
    mysqli_stmt_close($stmt_hp);

    if ($pelanggan_lama) {
        $id_pelanggan = (int) $pelanggan_lama["id"];
    } else {
        $stmt_ins = mysqli_prepare($koneksi, "INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt_ins, "sss", $nama_pelanggan, $no_hp, $alamat_pengantaran);
        if (!mysqli_stmt_execute($stmt_ins)) {
            die("Gagal menyimpan pelanggan: " . htmlspecialchars(mysqli_stmt_error($stmt_ins)));
        }
        $id_pelanggan = (int) mysqli_insert_id($koneksi);
        mysqli_stmt_close($stmt_ins);
    }
}

$items = array();
$total = 0;
$stmt_menu = mysqli_prepare($koneksi, "SELECT harga FROM menu WHERE id = ?");

foreach ($id_menu as $idx => $id_m) {
    $id_m = (int) $id_m;
    $qty  = isset($jumlah_arr[$idx]) ? (int) $jumlah_arr[$idx] : 0;
    if ($id_m <= 0 || $qty <= 0) {
        continue;
    }

    mysqli_stmt_bind_param($stmt_menu, "i", $id_m);
    mysqli_stmt_execute($stmt_menu);
    $result_menu = mysqli_stmt_get_result($stmt_menu);
    $row_menu = mysqli_fetch_assoc($result_menu);
    mysqli_free_result($result_menu);

    if ($row_menu) {
        $harga_satuan = (float) $row_menu["harga"];
        $subtotal     = $harga_satuan * $qty;
        $total        = $total + $subtotal;
        $items[]      = array(
            "id_menu"      => $id_m,
            "jumlah"       => $qty,
            "harga_satuan" => $harga_satuan,
            "subtotal"     => $subtotal
        );
    }
}
mysqli_stmt_close($stmt_menu);

if (empty($items) || $total <= 0) {
    header("Location: form_transaksi.php?pesan=gagal");
    exit;
}

// Hitung pembayaran yang dp
if ($skema_bayar === "DP") {
    $bayar_awal = $total * 30 / 100;
    $jenis = "DP";
    $status_pembayaran = "DP";
} else {
    $bayar_awal = $total;
    $jenis = "Pembayaran Penuh";
    $status_pembayaran = "Lunas";
}

$kembalian = 0;
if ($metode === "Tunai" && $uang_diterima > 0) {
    if ($uang_diterima < $bayar_awal) {
        header("Location: form_transaksi.php?pesan=tunai_kurang");
        exit;
    }
    $kembalian = $uang_diterima - $bayar_awal;
}

// Simpen ke tabel transaksi
$status_pesanan = "Aktif";
$sql_trx = "INSERT INTO transaksi (id_user, id_pelanggan, tanggal_pengantaran, jam_pengantaran, alamat_pengantaran, catatan, total, status_pembayaran, status_pesanan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt_trx = mysqli_prepare($koneksi, $sql_trx);
mysqli_stmt_bind_param($stmt_trx, "iissssdss", $id_user, $id_pelanggan, $tanggal_pengantaran, $jam_pengantaran, $alamat_pengantaran, $catatan, $total, $status_pembayaran, $status_pesanan);
if (!mysqli_stmt_execute($stmt_trx)) {
    die("Gagal menyimpan transaksi: " . htmlspecialchars(mysqli_stmt_error($stmt_trx)));
}
$id_transaksi = (int) mysqli_insert_id($koneksi);
mysqli_stmt_close($stmt_trx);

//Simpan ke tabel detail_transaksiq
$sql_det = "INSERT INTO detail_transaksi (id_transaksi, id_menu, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)";
$stmt_det = mysqli_prepare($koneksi, $sql_det);
foreach ($items as $it) {
    mysqli_stmt_bind_param($stmt_det, "iiidd", $id_transaksi, $it["id_menu"], $it["jumlah"], $it["harga_satuan"], $it["subtotal"]);
    if (!mysqli_stmt_execute($stmt_det)) {
        die("Gagal menyimpan detailq transaksi: " . htmlspecialchars(mysqli_stmt_error($stmt_det)));
    }
}
mysqli_stmt_close($stmt_det);

//Simpan ke tabel pembayaran
$sql_bayar = "INSERT INTO pembayaran (id_transaksi, id_user, jenis, jumlah, metode) VALUES (?, ?, ?, ?, ?)";
$stmt_bayar = mysqli_prepare($koneksi, $sql_bayar);
mysqli_stmt_bind_param($stmt_bayar, "iisds", $id_transaksi, $id_user, $jenis, $bayar_awal, $metode);
if (!mysqli_stmt_execute($stmt_bayar)) {
    die("Gagal menyimpan pembayaran: " . htmlspecialchars(mysqli_stmt_error($stmt_bayar)));
}
mysqli_stmt_close($stmt_bayar);
mysqli_close($koneksi);

if ($metode === "Tunai" && $uang_diterima > 0) {
    $_SESSION["struk_tunai"][$id_transaksi] = array(
        "uang_diterima" => $uang_diterima,
        "kembalian"     => $kembalian
    );
}

header("Location: detail_transaksi.php?id=" . $id_transaksi . "&status=baru");
exit;
