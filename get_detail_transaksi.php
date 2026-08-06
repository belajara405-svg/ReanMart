<?php
include 'koneksi.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $trx = $conn->query("SELECT t.*, u.nama as kasir FROM transaksi t JOIN users u ON t.user_id = u.id WHERE t.id = $id")->fetch_assoc();
    
    if ($trx) {
        $items = [];
        $res_detail = $conn->query("SELECT * FROM detail_transaksi WHERE transaksi_id = $id");
        while ($d = $res_detail->fetch_assoc()) {
            $items[] = $d;
        }
        
        echo json_encode([
            "success" => true,
            "transaksi" => $trx,
            "items" => $items
        ]);
        exit;
    }
}

echo json_encode(["success" => false, "message" => "Data tidak ditemukan"]);
?>