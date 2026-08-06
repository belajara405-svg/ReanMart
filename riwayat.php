<?php
include 'koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

$transaksi = $conn->query("SELECT t.*, u.nama as kasir FROM transaksi t JOIN users u ON t.user_id = u.id ORDER BY t.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Transaksi - POS Kasir</title>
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

  <div class="container">
    <div class="card">
      <h3>Riwayat Transaksi Penjualan</h3>
      <table>
        <thead>
          <tr>
            <th>No. Faktur</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Total Belanja</th>
            <th>Pajak (11%)</th>
            <th>Grand Total</th>
            <th>Bayar</th>
            <th>Kembalian</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while($t = $transaksi->fetch_assoc()): ?>
          <tr>
            <td><b><?= $t['no_faktur']; ?></b></td>
            <td><?= date('d/m/Y H:i', strtotime($t['created_at'])); ?></td>
            <td><?= $t['kasir']; ?></td>
            <td>Rp <?= number_format($t['total_belanja'], 0, ',', '.'); ?></td>
            <td>Rp <?= number_format($t['pajak'], 0, ',', '.'); ?></td>
            <td><b>Rp <?= number_format($t['grand_total'], 0, ',', '.'); ?></b></td>
            <td>Rp <?= number_format($t['bayar'], 0, ',', '.'); ?></td>
            <td>Rp <?= number_format($t['kembalian'], 0, ',', '.'); ?></td>
            <td>
              <button onclick="cetakStruk(<?= $t['id']; ?>)" style="padding: 5px 10px; font-size: 12px; background: #2563eb;">Struk</button>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Pop-up Struk -->
  <div id="modal-struk" class="modal">
    <div class="modal-content" id="area-struk">
      <h3 style="text-align:center;">TOKO KASIR REAN</h3>
      <p style="text-align:center; font-size:11px;">Jl. Malioboro No. 12, Yogyakarta</p>
      <p style="text-align:center; font-size:11px;">===============================</p>
      <p style="font-size:12px;">Faktur: <span id="s-faktur"></span></p>
      <p style="font-size:12px; margin-bottom:10px;">Kasir : <span id="s-kasir"></span></p>
      <div id="s-items" style="font-size:12px;"></div>
      <p style="text-align:center; font-size:11px;">-------------------------------</p>
      <p style="font-size:12px;">Subtotal  : Rp <span id="s-subtotal"></span></p>
      <p style="font-size:12px;">Pajak 11% : Rp <span id="s-pajak"></span></p>
      <p style="font-size:13px; font-weight:bold;">Grand Total: Rp <span id="s-grand"></span></p>
      <p style="font-size:12px;">Bayar     : Rp <span id="s-bayar"></span></p>
      <p style="font-size:12px;">Kembalian : Rp <span id="s-kembalian"></span></p>
      <p style="text-align:center; font-size:11px; margin-top:15px;">-- Terima Kasih --</p>
      
      <div class="no-print" style="margin-top:20px;">
        <button onclick="window.print()" style="width:100%;">Cetak Struk</button>
        <button onclick="tutupModal()" class="btn-danger" style="width:100%; margin-top:5px;">Tutup</button>
      </div>
    </div>
  </div>

  <script>
    function cetakStruk(id) {
      fetch('get_detail_transaksi.php?id=' + id)
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            const trx = data.transaksi;
            document.getElementById('s-faktur').innerText = trx.no_faktur;
            document.getElementById('s-kasir').innerText = trx.kasir;
            
            let itemsHtml = '';
            data.items.forEach(item => {
              itemsHtml += `<div>${item.nama_produk} x${item.qty} <span style="float:right;">Rp ${parseFloat(item.subtotal).toLocaleString('id-ID')}</span></div>`;
            });
            
            document.getElementById('s-items').innerHTML = itemsHtml;
            document.getElementById('s-subtotal').innerText = parseFloat(trx.total_belanja).toLocaleString('id-ID');
            document.getElementById('s-pajak').innerText = parseFloat(trx.pajak).toLocaleString('id-ID');
            document.getElementById('s-grand').innerText = parseFloat(trx.grand_total).toLocaleString('id-ID');
            document.getElementById('s-bayar').innerText = parseFloat(trx.bayar).toLocaleString('id-ID');
            document.getElementById('s-kembalian').innerText = parseFloat(trx.kembalian).toLocaleString('id-ID');

            document.getElementById('modal-struk').style.display = 'flex';
          } else {
            alert('Gagal mengambil data struk');
          }
        });
    }

    function tutupModal() {
      document.getElementById('modal-struk').style.display = 'none';
    }
  </script>
</body>
</html>