<?php
// Config/database.php

class Database {
    private $host = "localhost";
    private $db_name = "pdo_database";
    private $username = "root";
    private $password = "";
    private $conn;

    public function getConnection() {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "✅ Koneksi ke database berhasil!";
        } catch (PDOException $exception) {
            echo "❌ Koneksi gagal: " . $exception->getMessage();
        }
    }
}

// Jalankan koneksi langsung di file ini
$database = new Database();
$database->getConnection();
?>
