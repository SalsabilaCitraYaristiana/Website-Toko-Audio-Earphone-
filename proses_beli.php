<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$produk_id = (int)$_POST['produk_id'];
$jumlah = (int)$_POST['jumlah'];
$harga = (int)$_POST['harga'];
$username = $_SESSION['username'];
$total = $jumlah * $harga;

$cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stok FROM produk WHERE id=$produk_id"));
if ($cek && $cek['stok'] >= $jumlah) {
    mysqli_query($conn, "INSERT INTO pesanan (username,produk_id,jumlah,total) VALUES ('$username',$produk_id,$jumlah,$total)");
    mysqli_query($conn, "UPDATE produk SET stok=stok-$jumlah WHERE id=$produk_id");
    header("Location: index.php?sukses=1");
} else {
    header("Location: index.php?error=1");
}
exit;
?>