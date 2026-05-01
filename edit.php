<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$id = (int)$_GET['id'];
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id=$id"));
if (!$p) {
    header("Location: admin.php");
    exit;
}

if($_POST) {
    $nama      = $_POST['nama'];
    $kategori  = $_POST['kategori'];
    $harga     = (int)$_POST['harga'];
    $stok      = (int)$_POST['stok'];
    $deskripsi = $_POST['deskripsi'];    

    $gambar = $p['gambar'];
    if ($_FILES['gambar']['name'] != '') {
        if ($p['gambar'] && file_exists("uploads/" . $p['gambar'])) {
            unlink("uploads/" . $p['gambar']);
        }
        $ext    = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = time() . '.' . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/$gambar");
    }

    mysqli_query($conn, "UPDATE produk SET nama='$nama', kategori='$kategori', harga=$harga, stok=$stok, deskripsi='$deskripsi', gambar='$gambar' WHERE id=$id");
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Edit Produk</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-dark bg-dark px-3 py-2">
            <span class="navbar-brand fw-bold">Audio & Earphone Store</span>
            <a href="admin.php" class="btn btn-outline-light btn-sm">← Kembali</a>
        </nav>
        <div class="container py-4" style="max-width:500px">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Edit Produk</h6>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-2">
                            <label class="small fw-semibold">Nama Produk</label>
                            <input type="text" name="nama" class="form-control form-control-sm" value="<?= ($p['nama']) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Kategori</label>
                            <select name="kategori" class="form-select form-select-sm">
                                <?php foreach (['Headphone', 'Earphone', 'Speaker', 'Aksesori'] as $k) : ?>
                                    <option <?= $p['kategori'] == $k? 'selected' : '' ?>><?= $k ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control form-control-sm" value="<?= $p['harga'] ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Stok</label>
                            <input type="number" name="stok" class="form-control form-control-sm" value="<?= $p['stok'] ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Deskripsi</label>
                            <input type="text" name="deskripsi" class="form-control form-control-sm" value="<?= $p['deskripsi'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-semibold">Gambar Produk</label>
                            <?php if($p['gambar']) : ?>
                                <div class="mb-1">
                                    <img src="uploads/<?= $p['gambar'] ?>" style="height:80px;object-fit:cover;border-radius:6px">
                                    <div class="text-muted" style="font-size:11px">Gambar saat ini</div>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="gambar" class="form-control form-control-sm" accept="image/*">
                            <div class="text-muted" style="font-size:11px">Kosongkan jika tidak ingin ganti gambar.</div>
                        </div>
                        <button class="btn btn-danger btn-sm w-100">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
