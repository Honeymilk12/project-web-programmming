<?php
// Mengaktifkan session php
session_start();

// Menangkap data yang dikirim dari form
$username = $_POST['username'];
$password = $_POST['password'];

// LOGIKA SEDERHANA (Hardcoded)
// Username: admin
// Password: 123
if ($username == "admin" && $password == "123") {
    // Jika benar, buat session login
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";

    // Lempar ke halaman admin
    header("location:../admin/dashboard.php");
} else {
    // Jika salah, balikin ke login lagi
    header("location:login.php?pesan=gagal");
}
?>