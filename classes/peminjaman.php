
<?php

class Peminjaman {

    private $conn;
    private $namaTabel = "peminjaman";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Menampilkan semua data peminjaman
    public function tampilkanPeminjaman() {

        $sql = "SELECT peminjaman.*,
                       buku.judul,
                       anggota.nama
                FROM peminjaman
                INNER JOIN buku ON peminjaman.id_buku = buku.id
                INNER JOIN anggota ON peminjaman.id_anggota = anggota.id
                ORDER BY peminjaman.id DESC";

        $result = $this->conn->query($sql);

        $dataPeminjaman = [];

        while ($row = $result->fetch_assoc()) {
            $dataPeminjaman[] = $row;
        }

        return $dataPeminjaman;
    }

    // Menambahkan data peminjaman
    public function tambahPeminjaman(
        $kode,
        $id_buku,
        $id_anggota,
        $tanggal_pinjam,
        $tanggal_kembali,
        $jumlah
    ) {

        if (
            empty($kode) ||
            empty($id_buku) ||
            empty($id_anggota) ||
            empty($tanggal_pinjam) ||
            empty($tanggal_kembali) ||
            !is_numeric($jumlah) ||
            $jumlah <= 0
        ) {
            return false;
        }

        // Memeriksa ketersediaan buku
        $sqlStok = "SELECT stock FROM buku WHERE id = ?";
        $stmtStok = $this->conn->prepare($sqlStok);
        $stmtStok->bind_param("i", $id_buku);
        $stmtStok->execute();

        $hasilStok = $stmtStok->get_result();
        $dataStok = $hasilStok->fetch_assoc();

        if (!$dataStok || $dataStok['stock'] < $jumlah) {
            return false;
        }

        // Menyimpan peminjaman
        $sql = "INSERT INTO peminjaman
                (kode_peminjaman, id_buku, id_anggota,
                 tanggal_pinjam, tanggal_kembali, jumlah, status)
                VALUES (?, ?, ?, ?, ?, ?, 'Dipinjam')";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "siissi",
            $kode,
            $id_buku,
            $id_anggota,
            $tanggal_pinjam,
            $tanggal_kembali,
            $jumlah
        );

        if ($stmt->execute()) {

            // Mengurangi stok buku
            $sqlUpdate = "UPDATE buku SET stock = stock - ? WHERE id = ?";
            $stmtUpdate = $this->conn->prepare($sqlUpdate);
            $stmtUpdate->bind_param("ii", $jumlah, $id_buku);

            return $stmtUpdate->execute();
        }

        return false;
    }

    // Mengubah status menjadi dikembalikan
    public function kembalikanBuku($id) {

        if (!is_numeric($id) || $id <= 0) {
            return false;
        }

        $sql = "SELECT id_buku, jumlah, status
                FROM peminjaman WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        if (!$data || $data['status'] == 'Dikembalikan') {
            return false;
        }

        $sqlUpdate = "UPDATE peminjaman
                      SET status = 'Dikembalikan'
                      WHERE id = ?";

        $stmtUpdate = $this->conn->prepare($sqlUpdate);
        $stmtUpdate->bind_param("i", $id);

        if ($stmtUpdate->execute()) {

            // Mengembalikan stok buku
            $sqlStok = "UPDATE buku
                        SET stock = stock + ?
                        WHERE id = ?";

            $stmtStok = $this->conn->prepare($sqlStok);
            $stmtStok->bind_param(
                "ii",
                $data['jumlah'],
                $data['id_buku']
            );

            return $stmtStok->execute();
        }

        return false;
    }

}

?>
