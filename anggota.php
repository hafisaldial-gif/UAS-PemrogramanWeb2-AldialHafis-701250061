
<?php
require_once 'config/koneksi.php';
require_once 'classes/Anggota.php';

$anggota = new Anggota($conn);
$pesan = "";

// Proses menghapus anggota
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    if ($anggota->hapusAnggota($id)) {
        header("Location: anggota.php?status=hapus");
        exit;
    } else {
        $pesan = "Gagal menghapus anggota.";
    }
}

// Proses menambahkan anggota
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $berhasil = $anggota->tambahAnggota(
        $_POST['kode_anggota'],
        $_POST['nama'],
        $_POST['alamat'],
        $_POST['no_hp']
    );

    if ($berhasil) {
        header("Location: anggota.php?status=berhasil");
        exit;
    } else {
        $pesan = "Gagal menambahkan anggota. Periksa kembali data.";
    }
}

// Pesan pemberitahuan
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'berhasil') {
        $pesan = "Anggota berhasil ditambahkan!";
    } elseif ($_GET['status'] == 'hapus') {
        $pesan = "Anggota berhasil dihapus!";
    }
}

// Mengambil data anggota
$dataAnggota = $anggota->tampilkanAnggota();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Data Anggota - SIPUS</title>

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

    <h3>Manajemen Anggota Perpustakaan</h3>

    <p class="text-secondary mb-4">
        Kelola data anggota perpustakaan.
    </p>

    <a href="index.php" class="btn btn-secondary mb-3">
        Kembali ke Data Buku
    </a>

    <?php if (!empty($pesan)) : ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <!-- Form tambah anggota -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            Tambah Anggota
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Anggota</label>
                        <input type="text" name="kode_anggota"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Anggota</label>
                        <input type="text" name="nama"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="no_hp"
                               class="form-control">
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Anggota
                </button>

            </form>

        </div>
    </div>

    <!-- Tabel data anggota -->
    <div class="card shadow-sm">

        <div class="card-header">
            Data Anggota Perpustakaan
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Anggota</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Nomor HP</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $no = 1; ?>

                        <?php foreach ($dataAnggota as $item) : ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($item['kode_anggota']); ?></td>
                            <td><?= htmlspecialchars($item['nama']); ?></td>
                            <td><?= htmlspecialchars($item['alamat']); ?></td>
                            <td><?= htmlspecialchars($item['no_hp']); ?></td>
                            <td><?= htmlspecialchars($item['tanggal_daftar']); ?></td>

                            <td>
                                <a href="anggota.php?hapus=<?= (int)$item['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus anggota ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                        <?php if (empty($dataAnggota)) : ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data anggota.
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
