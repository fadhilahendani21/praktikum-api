<?php
// =============================================
// api/update.php
// Endpoint: Update produk berdasarkan ID
// Method  : PUT
// URL     : /api/update.php
// Body    : JSON
// {
//   "id": 1,
//   "nama_produk": "High Heels Updated",
//   "kategori": "High Heels",
//   "harga": 300000,
//   "stok": 15,
//   "bundling": "Tidak",
//   "foto": ""
// }
// =============================================

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan PUT."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Produk.php';

$database = new Database();
$db       = $database->getConnection();
$produk   = new Produk($db);

$data = json_decode(file_get_contents("php://input"));

// Validasi ID
if (empty($data->id) || !is_numeric($data->id)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Field 'id' wajib diisi dan harus berupa angka."]);
    exit;
}

// Cek apakah produk ada
$produk->id = (int)$data->id;
if (!$produk->readOne()) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Produk dengan id=" . $produk->id . " tidak ditemukan."]);
    exit;
}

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
        "message" => "Data tidak lengkap. Field wajib: id, nama_produk, kategori, harga, stok, bundling."
    ]);
    exit;
}

// Validasi nilai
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
$produk->foto        = $data->foto ?? null;

if ($produk->update()) {
    http_response_code(200);
    echo json_encode([
        "status"  => "success",
        "message" => "Produk berhasil diperbarui.",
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
    echo json_encode(["status" => "error", "message" => "Gagal memperbarui produk."]);
}
?>
