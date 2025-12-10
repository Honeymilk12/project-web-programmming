<?php
include 'includes/header.php';
include 'koneksi.php'; // Pastikan di dalam sini variabelnya $koneksi

// Cek jika tidak ada submit, tendang ke index
if (!isset($_POST['submit'])) {
    header("Location: index.php");
    exit;
}

// Ambil data dan amankan input
$nama = htmlspecialchars($_POST['nama']);
$nisn = htmlspecialchars($_POST['nisn']);
$sekolah = htmlspecialchars($_POST['sekolah']);
$gender = htmlspecialchars($_POST['gender']);
$jurusan = htmlspecialchars($_POST['jurusan']);

// Query Insert ke Database
// Pastikan nama kolom database: nama, nisn, sekolah_asal, jenis_kelamin, jurusan
$query = "INSERT INTO pendaftar (nama, nisn, sekolah_asal, jenis_kelamin, jurusan) 
          VALUES ('$nama', '$nisn', '$sekolah', '$gender', '$jurusan')";

// PERBAIKAN: Gunakan $koneksi (bukan $conn)
$simpan = mysqli_query($koneksi, $query);

if ($simpan) {
    // Jika Berhasil Disimpan
    $status_pesan = "Pendaftaran Berhasil Disimpan!";
    $warna_border = "border-green-500";
    $icon = "✅";
} else {
    // Jika Gagal (Gunakan $koneksi untuk error log)
    $status_pesan = "Gagal Menyimpan: " . mysqli_error($koneksi);
    $warna_border = "border-red-500";
    $icon = "❌";
}
?>

<div class="container mx-auto px-4 py-16 max-w-xl text-center">
    <div class="bg-white p-8 rounded-2xl shadow-xl border-t-8 <?php echo $warna_border; ?>">
        <div class="text-6xl mb-4"><?php echo $icon; ?></div>
        <h2 class="text-3xl font-bold text-gray-800 mb-2"><?php echo $status_pesan; ?></h2>

        <?php if ($simpan): ?>
            <p class="text-gray-600 mb-8">Data Anda telah masuk ke database sekolah.</p>

            <div class="bg-gray-50 p-6 rounded-lg text-left space-y-3 mb-8">
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">Nama Siswa</span>
                    <span class="font-bold text-gray-800"><?php echo $nama; ?></span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">NISN</span>
                    <span class="font-bold text-gray-800"><?php echo $nisn; ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Jurusan</span>
                    <span class="font-bold text-blue-600"><?php echo $jurusan; ?></span>
                </div>
            </div>

            <div class="flex justify-center gap-4">
                <a href="index.php"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">Kembali</a>

                <a href="login.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Login
                    Admin</a>
            </div>
        <?php else: ?>
            <a href="register.php" class="bg-red-500 text-white px-6 py-2 rounded-lg mt-4 inline-block">Coba Lagi</a>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>