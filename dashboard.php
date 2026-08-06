<?php
include 'koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

$jml_produk = $conn->query("SELECT COUNT(*) as total FROM produk")->fetch_assoc()['total'];
$jml_trx = $conn->query("SELECT COUNT(*) as total FROM transaksi")->fetch_assoc()['total'];
$total_omzet = $conn->query("SELECT SUM(grand_total) as total FROM transaksi")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - POS Kasir</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="navbar">
    <h2>POS REAN</h2>
    <div>
      <a href="dashboard.php">Dashboard</a>
      <a href="produk.php">Produk</a>
      <?php if($_SESSION['user']['role'] === 'Admin'): ?>
        <a href="users.php">Manajemen User</a>
      <?php endif; ?>
      <a href="kasir.php">Kasir</a>
      <a href="riwayat.php">Riwayat</a>
      <a href="logout.php" style="color:#f87171;">Logout (<?= $_SESSION['user']['nama']; ?>)</a>
    </div>
  </div>

  <div class="container">
    <div class="card">
      <h1>Selamat Datang, Rean kasir!</h1>
      <p style="color:#64748b; margin-top:5px;">Role Anda: <b><?= $_SESSION['user']['role']; ?></b></p>
    </div>

    <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:20px;">
      <div class="card" style="border-left:5px solid #2563eb;">
        <h3>Total Produk</h3>
        <h2 style="font-size:32px; margin-top:10px;"><?= $jml_produk; ?></h2>
      </div>
      <div class="card" style="border-left:5px solid #10b981;">
        <h3>Total Transaksi</h3>
        <h2 style="font-size:32px; margin-top:10px;"><?= $jml_trx; ?></h2>
      </div>
      <div class="card" style="border-left:5px solid #f59e0b;">
        <h3>Total Omzet</h3>
        <h2 style="font-size:32px; margin-top:10px;">Rp <?= number_format($total_omzet, 0, ',', '.'); ?></h2>
      </div>
    </div>
  </div>
</body>
</html>