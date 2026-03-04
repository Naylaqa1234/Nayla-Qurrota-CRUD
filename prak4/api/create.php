<?php
// ============================================================
//  api/create.php
//  Langkah 4 Modul Praktikum 4 — Endpoint CREATE (POST)
//  URL   : http://localhost/restoran/api/create.php
//  Method: POST
//  Body  : raw JSON
//  Contoh Body:
//  {
//    "nama"      : "Nasi Goreng Spesial",
//    "kategori"  : "Makanan Utama",
//    "deskripsi" : "Nasi goreng dengan telur dan ayam",
//    "harga"     : 35000,
//    "stok"      : 20,
//    "status"    : "tersedia"
//  }
// ============================================================

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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

if (
    !empty($data->nama)     &&
    !empty($data->kategori) &&
    !empty($data->harga)    &&
    !empty($data->stok)
) {
    $menu->nama      = $data->nama;
    $menu->kategori  = $data->kategori;
    $menu->deskripsi = $data->deskripsi ?? "";
    $menu->harga     = $data->harga;
    $menu->stok      = $data->stok;
    $menu->status    = $data->status    ?? "tersedia";

    if ($menu->create()) {
        http_response_code(201);
        echo json_encode(array("message" => "Menu berhasil ditambahkan."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Gagal menambahkan menu."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Data tidak lengkap."));
}
?>
