<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$total_produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM produk"))['c'];
$total_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM pesanan"))['c'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) s FROM pesanan"))['s'] ?? 0;
?>

<!DOCTYPE html>
<html lang='id'>
    <head>
        <meta charset="UTF-8">
        <title> Admin - Audio & Earphone Store</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-dark bg-dark px-3 py-2">
            <span class="navbar-brand fw-bold">Admin Panel</span>
            <div>
                <span class="text-white small me-3"><?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </nav>
        <div class="container py-4">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card text-center p-3">
                        <div class="fs-3 fw-bold text-danger"><?= $total_produk ?></div>
                        <div class="small text-muted">Total Produk</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center p-3">
                        <div class="fs-3 fw-bold text-primary"><?= $total_pesanan ?></div>
                        <div class="small text-muted">Total Pesanan</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center p-3">
                        <div class="fs-5 fw-bold text-success">Rp <?= number_format($total_revenue, 0, ', ', '. ') ?></div>
                        <div class="small text-muted">Total Revenue</div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Daftar Produk</h6>
                <a href="tambah.php" class="btn btn-danger btn-sm">+ Tambah Produk</a>
            </div>
            <div class="card mb-4">
                <div class="card-body p-0">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $q = mysqli_query($conn, "SELECT * FROM produk");
                                while ($p = mysqli_fetch_assoc($q)):
                            ?>
                                <tr>
                                    <td><?= $p['id'] ?></td>
                                    <td><?= $p['nama'] ?></td>
                                    <td><?= $p['kategori'] ?></td>
                                    <td>Rp <?= number_format($p['harga'], 0, ', ', '. ') ?></td>
                                    <td><?= $p['stok'] ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="hapus.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <h6 class="fw-bold mb-2">Daftar Pesanan</h6>
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $q = mysqli_query($conn,"SELECT pesanan.*,produk.nama AS np FROM pesanan
                                                            JOIN produk ON pesanan.produk_id=produk.id ORDER BY tanggal DESC");
                                while ($o = mysqli_fetch_assoc($q)):
                            ?>
                                <tr>
                                    <td><?= $o['id'] ?></td>
                                    <td><?= $o['username'] ?></td>
                                    <td><?= $o['np'] ?></td>
                                    <td><?= $o['jumlah'] ?></td>
                                    <td>Rp <?= number_format($o['total'],0,',','.') ?></td>
                                    <td><?= $o['tanggal'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    