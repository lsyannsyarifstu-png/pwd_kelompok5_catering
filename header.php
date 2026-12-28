<header class="navbar no-print">
        <div class="navbar-logo">
            <img src="img/logo.jpg" alt="Logo Catering Berkah">
            <span>Catering Berkah</span>
        </div>

        <nav>
            <ul class="menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="form_transaksi.php" >Buat Pesanan</a></li>
                <li><a href="data_menu.php">Data Menu</a></li>
                <li><a href="data_transaksi.php">Riwayat Pesanan</a></li>
                <li><a href="laporan.php">Laporan</a></li>
            </ul>
        </nav>

        <div class="navbar-user">
            <span>Halo, <b><?php echo htmlspecialchars($nama_user); ?></b></span>
            <form action="logout.php" method="post" class="form-inline-btn" onsubmit="return confirm('Yakin ingin logout?');">
                <button type="submit" class="btn btn-merah btn-sm">Logout</button>
            </form>
        </div>
    </header>