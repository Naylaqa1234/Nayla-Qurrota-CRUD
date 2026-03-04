<?php
// ============================================================
//  config/Database.php
//  Langkah 1 Modul Praktikum 4 — Class Database (OOP)
//  Sesuaikan db_name, username, password jika berbeda
// ============================================================

class Database {
    private $host     = "localhost";
    private $db_name  = "restoran";
    private $username = "root";
    private $password = "";
    public  $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            echo "Koneksi Gagal: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>
