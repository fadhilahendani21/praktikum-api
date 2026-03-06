<?php
// =============================================
// api/read.php
// Endpoint: GET semua produk
// Method  : GET
// URL     : /api/read.php
// Query   : ?search=nama&kategori=Anting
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

$search   = isset($_GET['search'])   ? trim($_GET['search'])   : '';
$kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';

$stmt = $produk->read($search, $kategori);
$num  = $stmt->rowCount();

if ($num > 0) {
    $produk_arr = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $produk_arr[] = [
            "id"          => (int)$row['id'],
            "nama_produk" => $row['nama_produk'],
            "kategori"    => $row['kategori'],
            "harga"       => (float)$row['harga'],
            "stok"        => (int)$row['stok'],
            "bundling"    => $row['bundling'],
            "created_at"  => $row['created_at']
        ];
    }

    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "total"  => $num,
        "data"   => $produk_arr
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "status"  => "error",
        "message" => "Data produk tidak ditemukan."
    ]);
}
?>
