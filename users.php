<?php
include 'koneksi.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'Admin') {
    header("Location: dashboard.php");
    exit;
}

// Proses Simpan / Update User
if (isset($_POST['simpan_user'])) {
    $id = $_POST['id'];
    $nama = $conn->real_escape_string($_POST['nama']);
    $username = $conn->real_escape_string($_POST['username']);
    $role = $_POST['role'];
    $password = $_POST['password'];

    if (empty($id)) {
        // Tambah User Baru
        $pass_hash = password_hash($password, PASSWORD_BCRYPT);
        $conn->query("INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$pass_hash', '$role')");
    } else {
        // Edit User
        if (!empty($password)) {
            // Jika password diisi, update password baru
            $pass_hash = password_hash($password, PASSWORD_BCRYPT);
            $conn->query("UPDATE users SET nama='$nama', username='$username', password='$pass_hash', role='$role' WHERE id='$id'");
        } else {
            // Jika password dikosongkan, gunakan password lama
            $conn->query("UPDATE users SET nama='$nama', username='$username', role='$role' WHERE id='$id'");
        }
        
        // Update session jika admin mengedit dirinya sendiri
        if ($id == $_SESSION['user']['id']) {
            $_SESSION['user']['nama'] = $nama;
            $_SESSION['user']['username'] = $username;
            $_SESSION['user']['role'] = $role;
        }
    }
    header("Location: users.php");
    exit;
}

// Proses Hapus User
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    if ($id != $_SESSION['user']['id']) {
        $conn->query("DELETE FROM users WHERE id='$id'");
    }
    header("Location: users.php");
    exit;
}

// Ambil Data untuk Edit
$edit_data = ['id' => '', 'nama' => '', 'username' => '', 'role' => 'Kasir'];
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM users WHERE id='$id'");
    if ($res->num_rows > 0) {
        $edit_data = $res->fetch_assoc();
    }
}

$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manajemen User - POS Kasir</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="navbar">
    <h2>POS System</h2>
    <div>
      <a href="dashboard.php">Dashboard</a>
      <a href="produk.php">Produk</a>
      <a href="users.php">Manajemen User</a>
      <a href="kasir.php">Kasir</a>
      <a href="riwayat.php">Riwayat</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <div class="container grid-2">
    <div class="card">
      <h3>Daftar Pengguna</h3>
      <table>
        <thead>
          <tr><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php while($u = $users->fetch_assoc()): ?>
          <tr>
            <td><?= $u['nama']; ?></td>
            <td><?= $u['username']; ?></td>
            <td><?= $u['role']; ?></td>
            <td>
              <a href="?edit=<?= $u['id']; ?>" style="color:#2563eb; margin-right:10px;">Edit</a>
              <?php if($u['id'] != $_SESSION['user']['id']): ?>
                <a href="?hapus=<?= $u['id']; ?>" onclick="return confirm('Hapus user ini?')" style="color:#ef4444;">Hapus</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="card">
      <h3><?= empty($edit_data['id']) ? 'Tambah User Baru' : 'Edit User'; ?></h3>
      <form method="POST">
        <input type="hidden" name="id" value="<?= $edit_data['id']; ?>">
        
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?= $edit_data['nama']; ?>" required>
        
        <label>Username</label>
        <input type="text" name="username" value="<?= $edit_data['username']; ?>" required>
        
        <label>Password <?= !empty($edit_data['id']) ? '<small style="color:gray;">(Kosongkan jika tidak diubah)</small>' : ''; ?></label>
        <input type="password" name="password" <?= empty($edit_data['id']) ? 'required' : ''; ?>>
        
        <label>Role / Akses</label>
        <select name="role">
          <option value="Kasir" <?= $edit_data['role'] === 'Kasir' ? 'selected' : ''; ?>>Kasir</option>
          <option value="Admin" <?= $edit_data['role'] === 'Admin' ? 'selected' : ''; ?>>Admin</option>
        </select>
        
        <button type="submit" name="simpan_user" style="margin-top:10px;"><?= empty($edit_data['id']) ? 'Simpan User' : 'Update User'; ?></button>
        
        <?php if(!empty($edit_data['id'])): ?>
          <a href="users.php"><button type="button" class="btn-danger" style="margin-top:5px;">Batal Edit</button></a>
        <?php endif; ?>
      </form>
    </div>
  </div>
</body>
</html>