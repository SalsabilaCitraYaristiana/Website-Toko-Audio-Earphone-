<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$id = (int)$_GET['id'];
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id=$id"));
if (!$p) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Beli - <?= $p['nama'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-danger px-3 py-2">
        <span class="navbar-brand fw-bold">Toko Online Audio & Earphone</span>
        <a href="index.php" class="btn btn-outline-light btn-sm">← Kembali</a>
    </nav>
    <div class="container py-4" style="max-width:500px">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Form Pemesanan</h6>
                <hr>
                <span class="badge bg-secondary"><?= $p['kategori'] ?></span>
                <h5 class="fw-bold mt-1"><?= $p['nama'] ?></h5>
                <p class="text-muted small"><?= $p['deskripsi'] ?></p>
                <p class="text-danger fw-bold fs-5">Rp <?= number_format($p['harga'],0,',','.') ?></p>
                <p class="small text-succes">Stok Tersedia : <?= $p['stok'] ?></p>
                <hr>
                <form method="POST" action="proses_beli.php">
                    <input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="harga" value="<?= $p['harga'] ?>">
                    <div class="mb-3">
                        <label class="small fw-semibold">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control form-control-sm" min="1" max="<?= $p['stok'] ?>" value="1" required>
                    </div>
                    <button class="btn btn-danger w-100">✓ Konfirmasi Pesanan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
