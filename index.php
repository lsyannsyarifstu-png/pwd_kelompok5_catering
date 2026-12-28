<?php
require_once "koneksi.php";

$judul_halaman = "Dashboard - Sistem Catering";
$menu_aktif = "dashboard";

// Pengantaran hari ini
$sql_hari_ini = "SELECT COUNT(*) AS jumlah
                 FROM v_transaksi
                 WHERE tanggal_pengantaran = CURDATE()";

?>
