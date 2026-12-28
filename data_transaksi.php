<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_transaksi.php");
    exit;
}
?>