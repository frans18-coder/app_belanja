<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

$result = mysqli_query($koneksi, "SELECT SUM(jumlah*harga) AS total FROM belanja");
$row = mysqli_fetch_assoc($result);
$total = $row['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Total Belanja</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h2>Total Belanja</h2>
    <p><b>Rp <?= number_format($total,0,",",".") ?></b></p>
    <a href="index.php">← Kembali</a>
</div>
<script src="assets/script.js"></script>
</body>
</html>