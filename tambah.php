<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

if($_POST) {
    $nama      = $_POST['nama'];
    $kategori  = $_POST['kategori'];
    $harga     = (int)$_POST['harga'];
    $stok      = (int)$_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = '';
    if ($_FILES['gambar']['name'] != '') {
        $ext    = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = time() . '.' . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/$gambar");
    }

    mysqli_query($conn, "INSERT INTO produk (nama,kategori,harga,stok,deskripsi,gambar) VALUES ('$nama','$kategori',$harga,$stok,'$deskripsi','$gambar')");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Tambah Produk</title>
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
                    <h6 class="fw-bold mb-3">Tambah Produk</h6>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-2">
                            <label class="small fw-semibold">Nama Produk</label>
                            <input type="text" name="nama" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Kategori</label>
                            <select name="kategori" class="form-select form-select-sm">
                                <option>Earphone</option>
                                <option>Headphone</option>
                                <option>Speaker</option>
                                <option>Aksesori Audio</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Stok</label>
                            <input type="number" name="stok" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Deskripsi</label>
                            <input type="text" name="deskripsi" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-semibold">Gambar Produk</label>
                            <input type="file" name="gambar" class="form-control form-control-sm" accept="image/*">
                            <div class="text-muted" style="font-size:11px">Format gambar : JPG, PNG, JPEG. Kosongkan jika tidak ada.</div>
                        </div>
                        <button class="btn btn-danger btn-sm w-100">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>

