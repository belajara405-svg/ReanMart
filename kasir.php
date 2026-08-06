<?php
include 'koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

$produk = $conn->query("SELECT * FROM produk WHERE stok > 0");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kasir - Transaksi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div id="loading-overlay">
    <div class="spinner"></div>
    <p style="color:white; margin-top:15px; font-weight:600;">Memproses Transaksi...</p>
  </div>

  <div class="navbar">
    <h2>Transaksi Kasir</h2>
    <div>
      <a href="dashboard.php">Dashboard</a>
      <a href="produk.php">Produk</a>
      <a href="riwayat.php">Riwayat Transaksi</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <div class="container grid-2">
    <div class="card">
      <h3>Pilih Barang & Jumlah</h3>
      <div style="display:grid; grid-template-columns: 2fr 1fr auto; gap:10px; margin-top:10px;">
        <select id="pilih-produk">
          <option value="">-- Pilih Produk --</option>
          <?php while($p = $produk->fetch_assoc()): ?>
            <option value="<?= $p['id']; ?>" data-nama="<?= $p['nama_produk']; ?>" data-harga="<?= $p['harga']; ?>" data-stok="<?= $p['stok']; ?>">
              <?= $p['nama_produk']; ?> - Rp <?= number_format($p['harga'], 0, ',', '.'); ?> (Stok: <?= $p['stok']; ?>)
            </option>
          <?php endwhile; ?>
        </select>
        <input type="number" id="qty" value="1" min="1" placeholder="Qty">
        <button onclick="tambahKeKeranjang()" style="height:42px;">+ Tambah</button>
      </div>

      <table style="margin-top:20px;">
        <thead>
          <tr><th>Nama Barang</th><th>Harga Satuan</th><th>Qty</th><th>Subtotal</th><th>Aksi</th></tr>
        </thead>
        <tbody id="cart-list"></tbody>
      </table>
    </div>

    <div class="card">
      <h3>Kalkulasi Belanja</h3>
      <div style="margin-top:15px; font-size:15px;">
        <p>Total Belanja: <b style="float:right;">Rp <span id="txt-subtotal">0</span></b></p>
        <p style="margin-top:8px;">Pajak (11%): <b style="float:right;">Rp <span id="txt-pajak">0</span></b></p>
        <hr style="margin:15px 0;">
        <h2 style="color:var(--primary);">Grand Total: <span style="float:right;">Rp <span id="txt-grandtotal">0</span></span></h2>
      </div>

      <div style="margin-top:20px;">
        <label>Uang Bayar (Rp)</label>
        <input type="number" id="uang-bayar" oninput="hitungKembalian()" placeholder="0" style="font-size:18px; font-weight:bold;">
        <h3 style="margin-top:10px; color:var(--success);">Kembalian: Rp <span id="txt-kembalian">0</span></h3>
        <button onclick="prosesSelesai()" class="btn-success" style="width:100%; padding:14px; font-size:16px; margin-top:15px;">Bayar & Cetak Struk</button>
      </div>
    </div>
  </div>

  <div id="modal-struk" class="modal">
    <div class="modal-content" id="area-struk">
      <h3 style="text-align:center;">TOKO REANMART</h3>
      <p style="text-align:center; font-size:11px;">Jl. Parangtritis Km 12</p>
      <p style="text-align:center; font-size:11px;">===============================</p>
      <p style="font-size:12px;">Faktur: <span id="s-faktur"></span></p>
      <p style="font-size:12px; margin-bottom:10px;">Kasir : <?= $_SESSION['user']['nama']; ?></p>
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
        <button onclick="location.reload()" class="btn-danger" style="width:100%; margin-top:5px;">Selesai / Transaksi Baru</button>
      </div>
    </div>
  </div>

  <script>
    let keranjang = [];

    function tambahKeKeranjang() {
      const select = document.getElementById('pilih-produk');
      const option = select.options[select.selectedIndex];
      if (!option.value) return alert('Pilih produk terlebih dahulu!');

      const id = option.value;
      const nama = option.dataset.nama;
      const harga = parseFloat(option.dataset.harga);
      const stok = parseInt(option.dataset.stok);
      const qty = parseInt(document.getElementById('qty').value);

      if (qty > stok) return alert('Jumlah melebihi stok yang tersedia!');

      const index = keranjang.findIndex(item => item.id === id);
      if (index !== -1) {
        if (keranjang[index].qty + qty > stok) return alert('Jumlah stok tidak mencukupi!');
        keranjang[index].qty += qty;
        keranjang[index].subtotal = keranjang[index].qty * harga;
      } else {
        keranjang.push({ id, nama, harga, qty, subtotal: harga * qty });
      }

      renderKeranjang();
    }

    function hapusItem(index) {
      keranjang.splice(index, 1);
      renderKeranjang();
    }

    function renderKeranjang() {
      const tbody = document.getElementById('cart-list');
      tbody.innerHTML = '';
      let totalBelanja = 0;

      keranjang.forEach((item, index) => {
        totalBelanja += item.subtotal;
        tbody.innerHTML += `
          <tr>
            <td>${item.nama}</td>
            <td>Rp ${item.harga.toLocaleString('id-ID')}</td>
            <td>${item.qty}</td>
            <td>Rp ${item.subtotal.toLocaleString('id-ID')}</td>
            <td><button onclick="hapusItem(${index})" class="btn-danger" style="padding:4px 8px;">X</button></td>
          </tr>`;
      });

      const pajak = totalBelanja * 0.11;
      const grandTotal = totalBelanja + pajak;

      document.getElementById('txt-subtotal').innerText = totalBelanja.toLocaleString('id-ID');
      document.getElementById('txt-pajak').innerText = pajak.toLocaleString('id-ID');
      document.getElementById('txt-grandtotal').innerText = grandTotal.toLocaleString('id-ID');

      hitungKembalian();
    }

    function hitungKembalian() {
      const grandStr = document.getElementById('txt-grandtotal').innerText.replace(/\./g, '');
      const grandTotal = parseFloat(grandStr) || 0;
      const bayar = parseFloat(document.getElementById('uang-bayar').value) || 0;
      const kembalian = bayar - grandTotal;

      document.getElementById('txt-kembalian').innerText = (kembalian > 0 ? kembalian : 0).toLocaleString('id-ID');
    }

    function prosesSelesai() {
      if (keranjang.length === 0) return alert('Keranjang belanja masih kosong!');
      
      const grandStr = document.getElementById('txt-grandtotal').innerText.replace(/\./g, '');
      const grandTotal = parseFloat(grandStr);
      const bayar = parseFloat(document.getElementById('uang-bayar').value) || 0;

      if (bayar < grandTotal) return alert('Uang pembayaran masih kurang!');

      document.getElementById('loading-overlay').classList.add('active');

      const dataTransaksi = {
        keranjang: keranjang,
        total_belanja: parseFloat(document.getElementById('txt-subtotal').innerText.replace(/\./g, '')),
        pajak: parseFloat(document.getElementById('txt-pajak').innerText.replace(/\./g, '')),
        grand_total: grandTotal,
        bayar: bayar,
        kembalian: bayar - grandTotal
      };

      fetch('simpan_transaksi.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dataTransaksi)
      })
      .then(res => res.json())
      .then(res => {
        setTimeout(() => {
          document.getElementById('loading-overlay').classList.remove('active');
          if (res.success) {
            document.getElementById('s-faktur').innerText = res.no_faktur;
            let itemsHtml = '';
            keranjang.forEach(item => {
              itemsHtml += `<div>${item.nama} x${item.qty} <span style="float:right;">Rp ${item.subtotal.toLocaleString('id-ID')}</span></div>`;
            });
            document.getElementById('s-items').innerHTML = itemsHtml;
            document.getElementById('s-subtotal').innerText = dataTransaksi.total_belanja.toLocaleString('id-ID');
            document.getElementById('s-pajak').innerText = dataTransaksi.pajak.toLocaleString('id-ID');
            document.getElementById('s-grand').innerText = dataTransaksi.grand_total.toLocaleString('id-ID');
            document.getElementById('s-bayar').innerText = dataTransaksi.bayar.toLocaleString('id-ID');
            document.getElementById('s-kembalian').innerText = dataTransaksi.kembalian.toLocaleString('id-ID');

            document.getElementById('modal-struk').style.display = 'flex';
          } else {
            alert('Gagal menyimpan transaksi: ' + res.message);
          }
        }, 800);
      });
    }
  </script>
</body>
</html>