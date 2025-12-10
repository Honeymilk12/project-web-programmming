<?php
include 'koneksi.php';

if (isset($_POST['update'])) {
    // Ambil data dari form
    $id = $_POST['id'];
    $nama = htmlspecialchars($_POST['nama']);
    $nisn = htmlspecialchars($_POST['nisn']);

    // PERBAIKAN: Ambil input name='sekolah_asal' (sesuaikan dengan form edit nanti)
    $sekolah = htmlspecialchars($_POST['sekolah_asal']);

    $gender = htmlspecialchars($_POST['gender']);
    $jurusan = htmlspecialchars($_POST['jurusan']);

    // PERBAIKAN QUERY: Ganti 'sekolah' jadi 'sekolah_asal'
    $query = "UPDATE pendaftar SET 
              nama = '$nama',
              nisn = '$nisn',
              sekolah_asal = '$sekolah', 
              jenis_kelamin = '$gender',
              jurusan = '$jurusan'
              WHERE id = '$id'";

    // PERBAIKAN VARIABEL: Pastikan pakai $koneksi (sesuai file koneksi.php)
    if (mysqli_query($koneksi, $query)) {
        header("Location: admin.php?pesan=update_sukses");
    } else {
        echo "Gagal Update: " . mysqli_error($koneksi);
    }
} else {
    header("Location: admin.php");
}
?>