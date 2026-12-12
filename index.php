
<?php
require_once 'config/koneksi.php';
require_once 'classes/Buku.php';

$buku = new Buku($conn);
$pesan = "";

// Proses menghapus buku
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    if ($buku->hapusBuku($id)) {
        header("Location: index.php?status=hapus");
        exit;
    } else {
        $pesan = "Gagal menghapus buku.";
    }
}

// Proses menambahkan buku
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $berhasil = $buku->tambahBuku(
        $_POST['kode_buku'],
        $_POST['judul'],
        $_POST['penulis'],
        $_POST['penerbit'],
        $_POST['tahun_terbit'],
        $_POST['stock']
    );

    if ($berhasil) {
        header("Location: index.php?status=berhasil");
        exit;
    } else {
        $pesan = "Gagal menambahkan buku. Periksa kembali data.";
    }
}

// Pesan pemberitahuan menggunakan switch-case
if (isset($_GET['status'])) {

    switch ($_GET['status']) {

        case 'berhasil':
            $pesan = "Buku berhasil ditambahkan!";
            break;

        case 'hapus':
            $pesan = "Buku berhasil dihapus!";
            break;

        case 'edit':
            $pesan = "Data buku berhasil diperbarui!";
            break;

        default:
            $pesan = "";
            break;
    }
}

// Mengambil data buku
$dataBuku = $buku->tampilkanBuku();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIPUS - Sistem Informasi Perpustakaan</title>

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

        .table thead {
            background-color: #e5eee8;
        }

        .table th {
            color: #245c45;
        }

        .table {
            vertical-align: middle;
        }

        .footer {
            color: #777;
            text-align: center;
            margin-top: 30px;
            padding: 20px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <span class="navbar-brand">SIPUS</span>
    </div>
</nav>

<div class="container">

    <h3 class="mb-2">Sistem Informasi Perpustakaan</h3>

    <p class="text-secondary mb-4">
        Kelola data buku perpustakaan dengan mudah.
    </p>

    <!-- Pesan pemberitahuan -->
    <?php if (!empty($pesan)) : ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <!-- Form tambah buku -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            Tambah Buku
        </div>

        <div class="card-body">

            <form method="POST" action="">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Buku</label>
                        <input type="text" name="kode_buku"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" name="judul"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="penulis"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="penerbit"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock"
                               class="form-control" min="0" required>
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Buku
                </button>

            </form>

        </div>
    </div>

    <!-- Tabel data buku -->
    <div class="card shadow-sm">

        <div class="card-header">
            Data Buku Perpustakaan
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Buku</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $no = 1; ?>

                        <?php foreach ($dataBuku as $item) : ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td><?= htmlspecialchars($item['kode_buku']); ?></td>

                            <td><?= htmlspecialchars($item['judul']); ?></td>

                            <td><?= htmlspecialchars($item['penulis']); ?></td>

                            <td><?= htmlspecialchars($item['penerbit']); ?></td>

                            <td><?= htmlspecialchars($item['tahun_terbit']); ?></td>

                            <td><?= htmlspecialchars($item['stock']); ?></td>

                            <td>
                                <!-- Tombol Edit -->
                                <a href="edit_buku.php?id=<?= (int)$item['id']; ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- Tombol Hapus -->
                                <a href="index.php?hapus=<?= (int)$item['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                        <?php if (empty($dataBuku)) : ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data buku.
                            </td>
                        </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<div class="footer">
    SIPUS &copy; 2026 - Sistem Informasi Perpustakaan
</div>

</body>
</html>
