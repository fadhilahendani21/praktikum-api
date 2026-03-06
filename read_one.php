<?php
// =============================================
// api/read_one.php
// Endpoint: GET satu produk berdasarkan ID
// Method  : GET
// URL     : /api/read_one.php?id=1
// =============================================

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan GET."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Produk.php';

$database = new Database();
$db       = $database->getConnection();
$produk   = new Produk($db);

if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Parameter id tidak valid."]);
    exit;
}

$produk->id = (int)$_GET['id'];

if ($produk->readOne()) {
    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "data"   => [
            "id"          => (int)$produk->id,
            "nama_produk" => $produk->nama_produk,
            "kategori"    => $produk->kategori,
            "harga"       => (float)$produk->harga,
            "stok"        => (int)$produk->stok,
            "bundling"    => $produk->bundling,
            "created_at"  => $produk->created_at
        ]
    ]);
} else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Produk dengan id=" . (int)$_GET['id'] . " tidak ditemukan."]);
}
?>
