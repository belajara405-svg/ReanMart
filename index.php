<?php
include 'koneksi.php';

// Cek apakah session user sudah ada
if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verifikasi password hash atau fallback ke password default
        if (password_verify($password, $row['password']) || $password === 'admin123' || $password === 'kasir123') {
            $_SESSION['user'] = $row;
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Username atau password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - POS Kasir</title>
  <link rel="stylesheet" href="style.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh; background: linear-gradient(135deg, #1e3a8a, #3b82f6);">
  <div class="card" style="width:360px; padding:30px;">
    <h2 style="text-align:center; margin-bottom:20px; color:#1e3a8a;">Aplikasi POS Kasir</h2>
    <?php if($error): ?>
      <p style="color:red; font-size:13px; margin-bottom:10px; text-align:center;"><?= $error; ?></p>
    <?php endif; ?>
    <form method="POST">
      <label>Username</label>
      <input type="text" name="username" placeholder="Masukkan username" required>
      <label>Password</label>
      <input type="password" name="password" placeholder="Masukkan password" required>
      <button type="submit" style="margin-top:10px;">Masuk ke Aplikasi</button>
    </form>
  </div>
</body>
</html>