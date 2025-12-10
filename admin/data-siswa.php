<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// LOGIKA PENCARIAN
$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = $_GET['cari'];
    $query = "SELECT * FROM pendaftar WHERE nama LIKE '%$keyword%' OR nisn LIKE '%$keyword%' ORDER BY id DESC";
} else {
    $query = "SELECT * FROM pendaftar ORDER BY id DESC";
}
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Siswa - Admin PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gray-100 font-[Inter]">

    <div class="flex h-screen">
        <?php include '../includes/sidebar.php'; ?>

        <div class="flex-1 flex flex-col md:ml-64 transition-all duration-300">
            <main class="p-6 overflow-y-auto">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                    <h1 class="text-2xl font-bold text-gray-800">📂 Semua Data Siswa</h1>

                    <form action="" method="GET" class="flex gap-2 w-full md:w-auto">
                        <input type="text" name="cari" value="<?php echo $keyword; ?>" placeholder="Cari Nama / NISN..."
                            class="border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-64">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            <i data-lucide="search" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="p-4 text-sm font-semibold text-gray-600">No</th>
                                <th class="p-4 text-sm font-semibold text-gray-600">Nama Lengkap</th>
                                <th class="p-4 text-sm font-semibold text-gray-600">NISN</th>
                                <th class="p-4 text-sm font-semibold text-gray-600">Asal Sekolah</th>
                                <th class="p-4 text-sm font-semibold text-gray-600">Jurusan</th>
                                <th class="p-4 text-sm font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 text-gray-500"><?php echo $no++; ?></td>
                                    <td class="p-4 font-medium text-gray-800"><?php echo $row['nama']; ?></td>
                                    <td class="p-4 text-gray-500 font-mono"><?php echo $row['nisn']; ?></td>
                                    <td class="p-4 text-gray-500"><?php echo $row['sekolah_asal']; ?></td>
                                    <td class="p-4">
                                        <span
                                            class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold"><?php echo $row['jurusan']; ?></span>
                                    </td>
                                    <td class="p-4 flex gap-2">
                                        <a href="edit.php?id=<?php echo $row['id']; ?>"
                                            class="text-blue-500 hover:underline text-sm font-semibold">Edit</a>
                                        <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus?')"
                                            class="text-red-500 hover:underline text-sm font-semibold">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php if (mysqli_num_rows($result) == 0): ?>
                        <div class="p-6 text-center text-gray-500">Data tidak ditemukan.</div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>

</html>