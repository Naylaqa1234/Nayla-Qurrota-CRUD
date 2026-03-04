<?php
// ============================================================
//  api/read.php
//  Langkah 3 Modul Praktikum 4 — Endpoint READ (GET)
//  URL   : http://localhost/restoran/api/read.php
//  Method: GET
// ============================================================

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Menu.php';

$database = new Database();
$db       = $database->getConnection();

$menu = new Menu($db);
$stmt = $menu->read();
$num  = $stmt->rowCount();

if ($num > 0) {
    $menu_arr = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);

        $menu_item = array(
            "id"        => $id,
            "nama"      => $nama,
            "kategori"  => $kategori,
            "deskripsi" => $deskripsi,
            "harga"     => $harga,
            "stok"      => $stok,
            "status"    => $status
        );

        array_push($menu_arr, $menu_item);
    }

    http_response_code(200);
    echo json_encode($menu_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Data tidak ditemukan."));
}
?>
