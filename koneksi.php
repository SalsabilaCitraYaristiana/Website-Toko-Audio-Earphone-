<?php
$conn = mysqli_connect("localhost", "root", "", "audio_db");
if (!$conn) {
    die ("Koneksi Gagal : " . mysqli_connect_error());
} 