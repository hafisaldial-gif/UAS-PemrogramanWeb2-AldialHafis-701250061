
<?php
require_once 'config/koneksi.php';
require_once 'classes/Buku.php';

$buku = new Buku($conn);

$id = $_GET['id'] ?? 0;

// Mengambil data buku berdasarkan ID
$stmt = $conn->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Data buku tidak ditemukan.");
}

$pesan = "";

// Proses menyimpan perubahan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $berhasil = $buku->editBuku(
        $id,
        $_POST['kode_buku'],
        $_POST['judul'],
        $_POST['penulis'],
        $_POST['penerbit'],
        $_POST['tahun_terbit'],
        $_POST['stock']
    );

    if ($berhasil) {
        header("Location: index.php?status=edit");
        exit;
    } else {
        $pesan = "Gagal memperbarui data buku.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Buku - SIPUS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f4;
            font-family: Arial, sans-serif;
        }

        .card-header {
            background-color: #245c45;
            color: white;
            font-weight: bold;
            padding: 18px;
        }

        .container {
            margin-top: 40px;
            max-width: 800px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card shadow-sm border-0">

        <div class="card-header">
            Edit Data Buku
        </div>

        <div class="card-body">

            <?php if (!empty($pesan)) : ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Kode Buku</label>
                    <input type="text" name="kode_buku"
                           class="form-control"
                           value="<?= htmlspecialchars($data['kode_buku']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul"
                           class="form-control"
                           value="<?= htmlspecialchars($data['judul']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis"
                           class="form-control"
                           value="<?= htmlspecialchars($data['penulis']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit"
                           class="form-control"
                           value="<?= htmlspecialchars($data['penerbit']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit"
                           class="form-control"
                           value="<?= htmlspecialchars($data['tahun_terbit']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock"
                           class="form-control" min="0"
                           value="<?= htmlspecialchars($data['stock']); ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
