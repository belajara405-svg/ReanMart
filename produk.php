<?php
include 'koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $nama = $conn->real_escape_string($_POST['nama_produk']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);

    if (empty($id)) {
        $conn->query("INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama', '$harga', '$stok')");
    } else {
        $conn->query("UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok' WHERE id='$id'");
    }
    header("Location: produk.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM produk WHERE id='$id'");
    header("Location: produk.php");
    exit;
}

$edit_data = ['id' => '', 'nama_produk' => '', 'harga' => '', 'stok' => ''];
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM produk WHERE id='$id'");
    if ($res->num_rows > 0) $edit_data = $res->fetch_assoc();
}

$produk = $conn->query("SELECT * FROM produk ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manajemen Produk - POS Kasir</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="navbar">
    <h2>POS System</h2>
    <div>
      <a href="dashboard.php">Dashboard</a>
      <a href="produk.php">Produk</a>
      <a href="kasir.php">Kasir</a>
      <a href="riwayat.php">Riwayat</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <div class="container grid-2">
    <div class="card">
      <h3>Daftar Produk</h3>
      <table>
        <thead>
          <tr><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php while($p = $produk->fetch_assoc()): ?>
          <tr>
            <td><?= $p['nama_produk']; ?></td>
            <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
            <td><?= $p['stok']; ?></td>
            <td>
              <a href="?edit=<?= $p['id']; ?>" style="color:#2563eb; margin-right:10px;">Edit</a>
              <a href="?hapus=<?= $p['id']; ?>" onclick="return confirm('Hapus produk ini?')" style="color:#ef4444;">Hapus</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="card">
      <h3><?= empty($edit_data['id']) ? 'Tambah' : 'Edit'; ?> Produk</h3>
      <form method="POST">
        <input type="hidden" name="id" value="<?= $edit_data['id']; ?>">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="<?= $edit_data['nama_produk']; ?>" required>
        <label>Harga Satuan (Rp)</label>
        <input type="number" name="harga" value="<?= $edit_data['harga']; ?>" required>
        <label>Stok Barang</label>
        <input type="number" name="stok" value="<?= $edit_data['stok']; ?>" required>
        <button type="submit" name="simpan">Simpan Data Produk</button>
        <?php if(!empty($edit_data['id'])): ?>
          <a href="produk.php"><button type="button" class="btn-danger" style="margin-top:5px;">Batal</button></a>
        <?php endif; ?>
      </form>
    </div>
  </div>
</body>
</html>