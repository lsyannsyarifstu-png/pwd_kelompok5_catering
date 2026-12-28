<?php
$menu_aktif = $menu_aktif ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul_halaman ?? "Sistem Manajemen Catering"); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="topbar">
        <a href="index.php" class="brand">Catering Hijau</a>
        <nav>
            <a href="index.php" class="<?= $menu_aktif === "dashboard" ? "active" : ""; ?>">Dashboard</a>
            <a href="data_transaksi.php" class="<?= $menu_aktif === "transaksi" ? "active" : ""; ?>">Riwayat Pesanan</a>
            <a href="data_menu.php" class="<?= $menu_aktif === "menu" ? "active" : ""; ?>">Menu</a>
            <a href="laporan.php" class="<?= $menu_aktif === "laporan" ? "active" : ""; ?>">Laporan</a>
        </nav>
        <div class="user-info">
            <span><?= htmlspecialchars($_SESSION["nama_lengkap"] ?? $_SESSION["username"] ?? ""); ?></span>
            <form action="logout.php" method="post" style="display:inline;"
                  onsubmit="return confirm('Yakin ingin keluar?');">
                <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
            </form>
        </div>
    </header>
    <main class="container">
