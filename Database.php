<?php
class Database {
    private $host = "localhost";
    private $db   = "gudang";
    private $user = "root";
    private $pass = "";
    public $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO
            (
                "mysql:host=$this->host;dbname=$this->db",
                $this->user,
                $this->pass
        );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "Koneksi Berhasil";
        } catch (PDOException $e) {
            echo "Koneksi Gagal: " . $e->getMessage();
        }
    }
    public function getConnection() {
        return $this->pdo;
    }
}

$db = new Database();
?>