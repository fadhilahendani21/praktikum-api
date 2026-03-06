<?php
// =============================================
// api/stats.php
// Endpoint: Ambil statistik dashboard
// Method  : GET
// URL     : /api/stats.php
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

$stats = $produk->getStats();

http_response_code(200);
echo json_encode([
    "status" => "success",
    "data"   => [
        "total_produk"   => (int)$stats['total_produk'],
        "total_stok"     => (int)$stats['total_stok'],
        "total_nilai"    => (float)$stats['total_nilai'],
        "total_kategori" => (int)$stats['total_kategori']
    ]
]);
?>
