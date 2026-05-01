<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM pesanan WHERE produk_id=$id");
mysqli_query($conn, "DELETE FROM produk WHERE id=$id");
    header("Location: admin.php");
    exit;
?>