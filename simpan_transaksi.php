<?php
include 'koneksi.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(["success" => false, "message" => "Data tidak valid"]);
    exit;
}

$no_faktur = "TRX-" . date('YmdHis');
$user_id = $_SESSION['user']['id'];
$total_belanja = $input['total_belanja'];
$pajak = $input['pajak'];
$grand_total = $input['grand_total'];
$bayar = $input['bayar'];
$kembalian = $input['kembalian'];

$conn->begin_transaction();

try {
    $stmt = $conn->prepare("INSERT INTO transaksi (no_faktur, user_id, total_belanja, pajak, grand_total, bayar, kembalian) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siddddd", $no_faktur, $user_id, $total_belanja, $pajak, $grand_total, $bayar, $kembalian);
    $stmt->execute();
    $transaksi_id = $conn->insert_id;

    foreach ($input['keranjang'] as $item) {
        $p_id = $item['id'];
        $p_nama = $item['nama'];
        $p_harga = $item['harga'];
        $p_qty = $item['qty'];
        $p_subtotal = $item['subtotal'];

        $stmt_d = $conn->prepare("INSERT INTO detail_transaksi (transaksi_id, produk_id, nama_produk, harga_satuan, qty, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_d->bind_param("iisdid", $transaksi_id, $p_id, $p_nama, $p_harga, $p_qty, $p_subtotal);
        $stmt_d->execute();

        $stmt_u = $conn->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
        $stmt_u->bind_param("ii", $p_qty, $p_id);
        $stmt_u->execute();
    }

    $conn->commit();
    echo json_encode(["success" => true, "no_faktur" => $no_faktur]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>