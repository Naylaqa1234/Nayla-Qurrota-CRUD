<?php
// ============================================================
//  api/delete.php
//  Langkah 6 Modul Praktikum 4 — Endpoint DELETE (DELETE)
//  URL   : http://localhost/restoran/api/delete.php
//  Method: DELETE
//  Body  : raw JSON
//  Contoh Body:
//  {
//    "id" : 1
//  }
// ============================================================

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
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

$menu->id = $data->id;

if ($menu->delete()) {
    http_response_code(200);
    echo json_encode(array("message" => "Menu berhasil dihapus."));
} else {
    http_response_code(503);
    echo json_encode(array("message" => "Gagal menghapus menu."));
}
?>
