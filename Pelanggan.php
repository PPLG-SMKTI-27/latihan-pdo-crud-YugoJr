<?php
require_once "database.php";

class Pelanggan {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function tambah($nama, $alamat, $telepon, $email) {
        $sql = "INSERT INTO pelanggan (nama, alamat, telepon, email) VALUES (:nama, :alamat, :telepon, :email)";
        $stmt = $this->db->pdo->prepare($sql);
        return $stmt->execute([
            ":nama" => $nama,
            ":alamat" => $alamat,
            ":telepon" => $telepon,
            ":email" => $email
        ]);
    }

    public function tampil() {
        $sql = "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC";
        $stmt = $this->db->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM pelanggan WHERE id_pelanggan = :id";
        $stmt = $this->db->pdo->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $nama, $alamat, $telepon, $email) {
        $sql = "UPDATE pelanggan SET nama=:nama, alamat=:alamat, telepon=:telepon, email=:email WHERE id_pelanggan=:id";
        $stmt = $this->db->pdo->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":nama" => $nama,
            ":alamat" => $alamat,
            ":telepon" => $telepon,
            ":email" => $email
        ]);
    }

    public function hapus($id) {
        $sql = "DELETE FROM pelanggan WHERE id_pelanggan = :id";
        $stmt = $this->db->pdo->prepare($sql);
        return $stmt->execute([":id" => $id]);
    }
}
?>