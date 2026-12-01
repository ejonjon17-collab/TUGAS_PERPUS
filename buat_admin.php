<?php
require_once 'koneksi.php';

$username = 'admin';
$password = 'admin123'; // Ganti dengan password
$nama_lengkap = 'Administrator'; // Ganti dengan nama lengkap

$hash = password_hash($password, PASSWORD_DEFAULT);

$querry = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $querry);
mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

if (mysqli_stmt_execute($stmt)) {
    echo "Admin berhasil dibuat.";
} else {
    echo "Gagal membuat admin: " . mysqli_error($koneksi);
}

?>