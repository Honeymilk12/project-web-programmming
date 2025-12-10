<?php
include 'koneksi.php';

// 1. Cek ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 2. Hapus Data
    $query = "DELETE FROM pendaftar WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        // SUKSES: Balik ke admin dengan pesan 'hapus_sukses'
        header("Location: admin.php?pesan=hapus_sukses");
    } else {
        // GAGAL: Balik dengan pesan error
        header("Location: admin.php?pesan=gagal");
    }
} else {
    header("Location: admin.php");
}
?>