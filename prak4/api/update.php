<?php
// ============================================================
//  api/update.php
//  Langkah 5 Modul Praktikum 4 — Endpoint UPDATE (PUT)
//  URL   : http://localhost/restoran/api/update.php
//  Method: PUT
//  Body  : raw JSON
//  Contoh Body:
//  {
//    "id"        : 1,
//    "nama"      : "Nasi Goreng Royal Edit",
//    "kategori"  : "Makanan Utama",
//    "deskripsi" : "Deskripsi diperbarui",
//    "harga"     : 130000,
//    "stok"      : 10,
//    "status"    : "tersedia"
//  }
// ============================================================

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Menu.php';

$database = new Database();
$db       = $database->getConnection();

$menu = new Menu($db);

$data = json_decode(file_get_contents("php://input"));

$menu->id        = $data->id;
$menu->nama      = $data->nama;
$menu->kategori  = $data->kategori;
$menu->deskripsi = $data->deskripsi ?? "";
$menu->harga     = $data->harga;
$menu->stok      = $data->stok;
$menu->status    = $data->status ?? "tersedia";

if ($menu->update()) {
    http_response_code(200);
    echo json_encode(array("message" => "Data menu berhasil diperbarui."));
} else {
    http_response_code(503);
    echo json_encode(array("message" => "Gagal memperbarui data."));
}
?>
