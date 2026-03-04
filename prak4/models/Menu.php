<?php
// ============================================================
//  models/Menu.php
//  Langkah 2 Modul Praktikum 4 — Class Model Menu (OOP)
//  Menangani seluruh logika query ke tabel menu
// ============================================================

class Menu {
    // Koneksi & nama tabel
    private $conn;
    private $table_name = "menu";

    // Properti — sesuai kolom tabel menu
    public $id;
    public $nama;
    public $kategori;
    public $deskripsi;
    public $harga;
    public $stok;
    public $status;

    // Constructor
    public function __construct($db) {
        $this->conn = $db;
    }

    // ── Method read() — ambil semua data menu ─────────────
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // ── Method create() — tambah data menu ────────────────
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  (nama, kategori, deskripsi, harga, stok, status)
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt  = $this->conn->prepare($query);

        if ($stmt->execute([
            $this->nama,
            $this->kategori,
            $this->deskripsi,
            $this->harga,
            $this->stok,
            $this->status
        ])) {
            return true;
        }
        return false;
    }

    // ── Method update() — update data menu ────────────────
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET nama = ?, kategori = ?, deskripsi = ?,
                      harga = ?, stok = ?, status = ?
                  WHERE id = ?";
        $stmt  = $this->conn->prepare($query);

        if ($stmt->execute([
            $this->nama,
            $this->kategori,
            $this->deskripsi,
            $this->harga,
            $this->stok,
            $this->status,
            $this->id
        ])) {
            return true;
        }
        return false;
    }

    // ── Method delete() — hapus data menu ─────────────────
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt  = $this->conn->prepare($query);

        if ($stmt->execute([$this->id])) {
            return true;
        }
        return false;
    }
}
?>
