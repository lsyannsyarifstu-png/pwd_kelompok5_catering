<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Catering Berkah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="kotak-login">
        <div class="login-header">
            <img src="img/logo.jpg" alt="Logo Catering Berkah">
            <h1>Login Catering Berkah</h1>
            <p>Sistem Informasi Pemesanan Catering</p>
        </div>

        <?php if ($error !== "") { ?>
            <p class="gagal"><?php echo htmlspecialchars($error); ?></p>
        <?php } elseif ($status === "logout") { ?>
            <p class="sukses">Anda telah berhasil logout.</p>
        <?php } elseif ($status === "harus_login") { ?>
            <p class="gagal">Silakan login terlebih dahulu.</p>
        <?php } ?>

        <form action="proses_login.php" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="100" required>

            <button type="submit" name="login" class="btn btn-blok">Login</button>
        </form>
    </main>
</body>
</html>
