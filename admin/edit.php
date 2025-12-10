<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$id = $_GET['id'];

// Ambil data siswa berdasarkan ID
$query = "SELECT * FROM pendaftar WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (mysqli_num_rows($result) < 1) {
    die("Data tidak ditemukan.");
}
?>

<div class="container mx-auto px-4 py-10 max-w-2xl">
    <div class="bg-white p-8 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold text-blue-700 mb-6">✏️ Edit Data Siswa</h2>

        <form action="update.php" method="POST" class="space-y-6">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

            <div>
                <label class="block text-gray-700 mb-1 font-medium">Nama Lengkap</label>
                <input type="text" name="nama" value="<?php echo $data['nama']; ?>"
                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block text-gray-700 mb-1 font-medium">NISN</label>
                <input type="number" name="nisn" value="<?php echo $data['nisn']; ?>"
                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block text-gray-700 mb-1 font-medium">Asal Sekolah</label>
                <input type="text" name="sekolah_asal" value="<?php echo $data['sekolah_asal']; ?>"
                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-1 font-medium">Jenis Kelamin</label>
                    <select name="gender" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
                        <option value="L" <?php if ($data['jenis_kelamin'] == 'L')
                            echo 'selected'; ?>>Laki-laki</option>
                        <option value="P" <?php if ($data['jenis_kelamin'] == 'P')
                            echo 'selected'; ?>>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1 font-medium">Jurusan</label>
                    <select name="jurusan" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
                        <option value="IPA" <?php if ($data['jurusan'] == 'IPA')
                            echo 'selected'; ?>>IPA</option>
                        <option value="IPS" <?php if ($data['jurusan'] == 'IPS')
                            echo 'selected'; ?>>IPS</option>
                        <option value="Bahasa" <?php if ($data['jurusan'] == 'Bahasa')
                            echo 'selected'; ?>>Bahasa</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-4 mt-6">
                <a href="admin.php"
                    class="w-1/3 bg-gray-300 text-gray-700 py-3 rounded-lg font-bold text-center hover:bg-gray-400">Batal</a>
                <button type="submit" name="update"
                    class="w-2/3 bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700">Simpan
                    Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>