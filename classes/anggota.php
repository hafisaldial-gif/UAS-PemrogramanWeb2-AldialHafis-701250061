
<?php

class Anggota {

    private $conn;
    private $namaTabel = "anggota";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Menampilkan semua anggota
    public function tampilkanAnggota() {
        $sql = "SELECT * FROM " . $this->namaTabel;
        $result = $this->conn->query($sql);

        $dataAnggota = [];

        while ($row = $result->fetch_assoc()) {
            $dataAnggota[] = $row;
        }

        return $dataAnggota;
    }

    // Menambahkan anggota
    public function tambahAnggota($kode, $nama, $alamat, $no_hp) {

        if (empty($kode) || empty($nama) || empty($alamat)) {
            return false;
        }

        $sql = "INSERT INTO anggota
                (kode_anggota, nama, alamat, no_hp, tanggal_daftar)
                VALUES (?, ?, ?, ?, CURDATE())";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssss",
            $kode,
            $nama,
            $alamat,
            $no_hp
        );

        return $stmt->execute();
    }

    // Menghapus anggota
    public function hapusAnggota($id) {

        if (!is_numeric($id) || $id <= 0) {
            return false;
        }

        $sql = "DELETE FROM anggota WHERE id = ?";
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

}

?>
