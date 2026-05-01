<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title> Audio & Earphone Store</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-dark bg-danger px-3 py-2">
            <span class="navbar-brand fw-bold">Audio & Earphone Store</span>
            <div>
                <span class="text-white small me-3">Halo, <?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </nav>
        <div class="container py-4">
            <?php if(isset($_GET['sukses'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    Pesanan berhasil dibuat! 
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <h5 class="fw-bold mb-3">Daftar Produk</h5>
            <div class="row g-3">
                <?php
                $q = mysqli_query($conn, "SELECT * FROM produk");
                while ($p = mysqli_fetch_assoc($q)):
                ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <?php if($p['gambar']): ?>
                            <img src="uploads/<?= $p['gambar'] ?>" class="card-img-top" style="height:200px; object-fit:cover">
                        <?php else: ?>
                            <div class="bg-secondary d-flex align-items-center justify-content-center" style="height:200px; font-size:48px">No Image</div>
                        <?php endif; ?>
                        <div class="card-body">
                            <span class="badge bg-secondary mb-1"><?= $p['kategori'] ?></span>
                            <h6 class="fw-bold"><?= $p['nama'] ?></h6>
                            <p class="text-muted small mb-1"><?= $p['deskripsi'] ?></p>
                            <p class="text danger fw-bold mb-1">Rp <?= number_format($p['harga'],0,',','.') ?></p>
                            <p class="small mb-3 <?= $p['stok']>0 ? 'text-success' : 'text-danger' ?>">
                                Stok : <?= $p['stok'] > 0 ? $p['stok'] : 'Habis' ?>
                            </p>
                            <?php if($p['stok'] > 0): ?>
                                <a href="beli.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm w-100">Beli</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm w-100" disabled>Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
