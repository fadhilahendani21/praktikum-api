<?php
// =============================================
// api/create.php
// Endpoint: Tambah produk baru
// Method  : POST
// URL     : /api/create.php
// Body    : JSON
// {
//   "nama_produk": "High Heels Glitter",
//   "kategori": "High Heels",
//   "harga": 285000,
//   "stok": 20,
//   "bundling": "Tidak""
// }
// =============================================

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan POST."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Produk.php';

$database = new Database();
$db       = $database->getConnection();
$produk   = new Produk($db);

$data = json_decode(file_get_contents("php://input"));

// Validasi field wajib
if (
    empty($data->nama_produk) ||
    empty($data->kategori)    ||
    !isset($data->harga)      ||
    !isset($data->stok)       ||
    empty($data->bundling)
) {
    http_response_code(400);
    echo json_encode([
        "status"  => "error",
        "message" => "Data tidak lengkap. Field wajib: nama_produk, kategori, harga, stok, bundling."
    ]);
    exit;
}

// Validasi nilai kategori & bundling
if (!in_array($data->kategori, Produk::$valid_kategori)) {
    http_response_code(400);
    echo json_encode([
        "status"  => "error",
        "message" => "Kategori tidak valid. Pilihan: " . implode(', ', Produk::$valid_kategori)
    ]);
    exit;
}
if (!in_array($data->bundling, Produk::$valid_bundling)) {
    http_response_code(400);
    echo json_encode([
        "status"  => "error",
        "message" => "Bundling tidak valid. Pilihan: " . implode(', ', Produk::$valid_bundling)
    ]);
    exit;
}
if (!is_numeric($data->harga) || $data->harga < 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Harga harus berupa angka positif."]);
    exit;
}
if (!is_numeric($data->stok) || $data->stok < 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Stok harus berupa angka positif."]);
    exit;
}

// Set ke model
$produk->nama_produk = $data->nama_produk;
$produk->kategori    = $data->kategori;
$produk->harga       = $data->harga;
$produk->stok        = $data->stok;
$produk->bundling    = $data->bundling;

if ($produk->create()) {
    http_response_code(201);
    echo json_encode([
        "status"  => "success",
        "message" => "Produk berhasil ditambahkan.",
        "data"    => [
            "id"          => $produk->id,
            "nama_produk" => $produk->nama_produk,
            "kategori"    => $produk->kategori,
            "harga"       => (float)$produk->harga,
            "stok"        => (int)$produk->stok,
            "bundling"    => $produk->bundling
        ]
    ]);
} else {
    http_response_code(503);
    echo json_encode(["status" => "error", "message" => "Gagal menambahkan produk."]);
}
?>
