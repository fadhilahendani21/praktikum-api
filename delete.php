<?php
// =============================================
// api/delete.php
// Endpoint: Hapus produk berdasarkan ID
// Method  : DELETE
// URL     : /api/delete.php
// Body    : JSON  { "id": 1 }
// =============================================

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan DELETE."]);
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

$produk->id = (int)$data->id;

// Cek apakah produk ada sebelum dihapus
if (!$produk->readOne()) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Produk dengan id=" . $produk->id . " tidak ditemukan."]);
    exit;
}

$nama_produk = $produk->nama_produk; // simpan nama sebelum dihapus

if ($produk->delete()) {
    http_response_code(200);
    echo json_encode([
        "status"  => "success",
        "message" => "Produk \"" . $nama_produk . "\" berhasil dihapus.",
        "id"      => $produk->id
    ]);
} else {
    http_response_code(503);
    echo json_encode(["status" => "error", "message" => "Gagal menghapus produk."]);
}
?>
