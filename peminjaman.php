
<?php
require_once 'config/koneksi.php';
require_once 'classes/Peminjaman.php';

$peminjaman = new Peminjaman($conn);
$pesan = "";

// Proses peminjaman buku
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $berhasil = $peminjaman->tambahPeminjaman(
        $_POST['kode_peminjaman'],
        $_POST['id_buku'],
        $_POST['id_anggota'],
        $_POST['tanggal_pinjam'],
        $_POST['tanggal_kembali'],
        $_POST['jumlah']
    );

    if ($berhasil) {
        header("Location: peminjaman.php?status=berhasil");
        exit;
    } else {
        $pesan = "Peminjaman gagal. Periksa stok dan data yang dimasukkan.";
    }
}

// Proses pengembalian buku
if (isset($_GET['kembali'])) {

    $id = $_GET['kembali'];

    if ($peminjaman->kembalikanBuku($id)) {
        header("Location: peminjaman.php?status=kembali");
        exit;
    } else {
        $pesan = "Pengembalian gagal diproses.";
    }
}

// Pesan pemberitahuan
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'berhasil') {
        $pesan = "Peminjaman buku berhasil!";
    } elseif ($_GET['status'] == 'kembali') {
        $pesan = "Buku berhasil dikembalikan!";
    }
}

// Mengambil daftar buku dan anggota
$dataBuku = $conn->query("SELECT * FROM buku WHERE stock > 0");
$dataAnggota = $conn->query("SELECT * FROM anggota");

// Mengambil riwayat peminjaman
$dataPeminjaman = $peminjaman->tampilkanPeminjaman();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Peminjaman Buku - SIPUS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f4;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #245c45;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }

        .container {
            margin-top: 40px;
        }

        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            background-color: #245c45;
            color: white;
            padding: 18px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container-fluid px-4">
        <span class="navbar-brand">SIPUS</span>
    </div>
</nav>

<div class="container">

    <h3>Manajemen Peminjaman Buku</h3>

    <p class="text-secondary mb-4">
        Kelola peminjaman dan pengembalian buku perpustakaan.
    </p>

    <a href="index.php" class="btn btn-secondary mb-3">
        Kembali ke Data Buku
    </a>

    <a href="anggota.php" class="btn btn-outline-success mb-3">
        Data Anggota
    </a>

    <?php if (!empty($pesan)) : ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <!-- Form peminjaman -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            Form Peminjaman Buku
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Peminjaman</label>
                        <input type="text" name="kode_peminjaman"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih Buku</label>
                        <select name="id_buku" class="form-select" required>
                            <option value="">-- Pilih Buku --</option>

                            <?php while ($buku = $dataBuku->fetch_assoc()) : ?>
                                <option value="<?= $buku['id']; ?>">
                                    <?= htmlspecialchars($buku['judul']); ?>
                                    (Stok: <?= $buku['stock']; ?>)
                                </option>
                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih Anggota</label>
                        <select name="id_anggota" class="form-select" required>
                            <option value="">-- Pilih Anggota --</option>

                            <?php while ($anggota = $dataAnggota->fetch_assoc()) : ?>
                                <option value="<?= $anggota['id']; ?>">
                                    <?= htmlspecialchars($anggota['nama']); ?>
                                </option>
                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Buku</label>
                        <input type="number" name="jumlah"
                               class="form-control" min="1" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali"
                               class="form-control" required>
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Peminjaman
                </button>

            </form>

        </div>
    </div>

    <!-- Tabel peminjaman -->
    <div class="card shadow-sm">

        <div class="card-header">
            Riwayat Peminjaman
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Peminjaman</th>
                            <th>Judul Buku</th>
                            <th>Nama Anggota</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $no = 1; ?>

                        <?php foreach ($dataPeminjaman as $item) : ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($item['kode_peminjaman']); ?></td>
                            <td><?= htmlspecialchars($item['judul']); ?></td>
                            <td><?= htmlspecialchars($item['nama']); ?></td>
                            <td><?= htmlspecialchars($item['tanggal_pinjam']); ?></td>
                            <td><?= htmlspecialchars($item['tanggal_kembali']); ?></td>
                            <td><?= htmlspecialchars($item['jumlah']); ?></td>
                            <td><?= htmlspecialchars($item['status']); ?></td>

                            <td>
                                <?php if ($item['status'] == 'Dipinjam') : ?>
                                    <a href="peminjaman.php?kembali=<?= (int)$item['id']; ?>"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('Konfirmasi pengembalian buku?')">
                                        Kembalikan
                                    </a>
                                <?php else : ?>
                                    <span class="text-success">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                        <?php if (empty($dataPeminjaman)) : ?>
                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada riwayat peminjaman.
                            </td>
                        </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

</body>
</html>
