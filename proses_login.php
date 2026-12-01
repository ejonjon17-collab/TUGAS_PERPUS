```php
<?php
session_start();
require_once 'koneksi.php';

// Mengecek apakah tombol login ditekan
if (isset($_POST['login'])) {   
    header("Location: data_anggota.php");
    exit;
}

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Mengecek username di database
    $query = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // Memeriksa username dan password
    if ($user && password_verify($password, $user['password'])) {

        // Membuat session baru
        session_regenerate_id(true);


        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

        // Login berhasil
        header("Location: data_anggota.php");
        exit;

    }

    $_SESSION['error'] = "Username atau password salah!";
    header("Location: login.php?pesan=gagal");
    exit;   
    mysqli_stmt_close($stmt);

 
?>