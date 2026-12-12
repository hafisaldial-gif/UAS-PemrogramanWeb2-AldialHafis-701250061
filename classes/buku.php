
<?php

class Buku {

    private $conn;
    private $namaTabel = "buku";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Menampilkan semua buku
    public function tampilkanBuku() {
        $sql = "SELECT * FROM " . $this->namaTabel;
        $result = $this->conn->query($sql);

        $dataBuku = [];

        while ($row = $result->fetch_assoc()) {
            $dataBuku[] = $row;
        }

        return $dataBuku;
    }

    // Menambahkan buku baru
    public function tambahBuku($kode, $judul, $penulis, $penerbit, $tahun, $stock) {

        if (empty($kode) || empty($judul) || empty($penulis)) {
            return false;
        }

        $sql = "INSERT INTO buku
                (kode_buku, judul, penulis, penerbit, tahun_terbit, stock)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssii",
            $kode,
            $judul,
            $penulis,
            $penerbit,
            $tahun,
            $stock
        );

        return $stmt->execute();
    }

    // Menghapus buku berdasarkan ID
    public function hapusBuku($id) {

        if (!is_numeric($id) || $id <= 0) {
            return false;
        }

        $sql = "DELETE FROM buku WHERE id = ?";
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    // Mengubah data buku
    public function editBuku($id, $kode, $judul, $penulis, $penerbit, $tahun, $stock) {

        if (!is_numeric($id) || $id <= 0 ||
            empty($kode) || empty($judul) || empty($penulis)) {
            return false;
        }

        $sql = "UPDATE buku SET
                kode_buku = ?,
                judul = ?,
                penulis = ?,
                penerbit = ?,
                tahun_terbit = ?,
                stock = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssiii",
            $kode,
            $judul,
            $penulis,
            $penerbit,
            $tahun,
            $stock,
            $id
        );

        return $stmt->execute();
    }



}
?>
