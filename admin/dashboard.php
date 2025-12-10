<?php
session_start();

// 1. Cek Keamanan Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:auth/login.php?pesan=belum_login");
    exit;
}

include '../config/koneksi.php';

// 2. LOGIKA STATISTIK (Hitung Data)
$queryTotal = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar");
$dataTotal = mysqli_fetch_assoc($queryTotal);

$queryIPA = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar WHERE jurusan='IPA'");
$dataIPA = mysqli_fetch_assoc($queryIPA);

$queryIPS = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar WHERE jurusan='IPS'");
$dataIPS = mysqli_fetch_assoc($queryIPS);

$queryBHS = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar WHERE jurusan='Bahasa'");
$dataBHS = mysqli_fetch_assoc($queryBHS);

// 3. AMBIL DATA TABEL
$query = "SELECT * FROM pendaftar ORDER BY id DESC LIMIT 5"; // Ambil 5 data terbaru saja agar dashboard rapi
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex h-screen bg-gray-100">

        <?php include '../includes/sidebar.php'; ?>

        <div class="flex-1 flex flex-col md:ml-64 transition-all duration-300">

            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 sticky top-0 z-40">
                <div class="flex items-center gap-4">
                    <button class="md:hidden text-gray-600">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                    <h2 class="text-xl font-bold text-gray-800">Dashboard Overview</h2>
                </div>
                <div class="flex items-center gap-2">
                    <div
                        class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold">
                        A</div>
                    <span class="text-sm font-semibold text-gray-700">Administrator</span>
                </div>
            </header>

            <main class="p-6 overflow-y-auto">

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500 flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Total Pendaftar</p>
                            <h3 class="text-3xl font-bold text-gray-800"><?php echo $dataTotal['total']; ?></h3>
                        </div>
                        <div class="bg-blue-50 p-3 rounded-full text-blue-600"><i data-lucide="users"
                                class="w-6 h-6"></i></div>
                    </div>
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500 flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Jurusan IPA</p>
                            <h3 class="text-3xl font-bold text-gray-800"><?php echo $dataIPA['total']; ?></h3>
                        </div>
                        <div class="bg-green-50 p-3 rounded-full text-green-600"><i data-lucide="microscope"
                                class="w-6 h-6"></i></div>
                    </div>
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500 flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Jurusan IPS</p>
                            <h3 class="text-3xl font-bold text-gray-800"><?php echo $dataIPS['total']; ?></h3>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-full text-yellow-600"><i data-lucide="scale"
                                class="w-6 h-6"></i></div>
                    </div>
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500 flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Jurusan Bahasa</p>
                            <h3 class="text-3xl font-bold text-gray-800"><?php echo $dataBHS['total']; ?></h3>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-full text-purple-600"><i data-lucide="languages"
                                class="w-6 h-6"></i></div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Pendaftar Terbaru</h3>
                            <p class="text-sm text-gray-500">5 siswa terakhir yang mendaftar.</p>
                        </div>
                        <a href="data-siswa.php" class="text-blue-600 font-bold text-sm hover:underline">Lihat Semua
                            →</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                                <tr>
                                    <th class="p-4">Siswa</th>
                                    <th class="p-4">NISN</th>
                                    <th class="p-4">Jurusan</th>
                                    <th class="p-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php
                                if (mysqli_num_rows($result) > 0):
                                    while ($row = mysqli_fetch_assoc($result)):
                                        ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="p-4 flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                                    <?php echo substr($row['nama'], 0, 1); ?>
                                                </div>
                                                <span class="font-bold text-sm text-gray-800"><?php echo $row['nama']; ?></span>
                                            </td>
                                            <td class="p-4 text-sm text-gray-600 font-mono"><?php echo $row['nisn']; ?></td>
                                            <td class="p-4">
                                                <span
                                                    class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-bold"><?php echo $row['jurusan']; ?></span>
                                            </td>
                                            <td class="p-4 text-center">
                                                <a href="edit.php?id=<?php echo $row['id']; ?>"
                                                    class="text-blue-500 hover:text-blue-700 text-sm font-bold">Edit</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="p-6 text-center text-gray-500">Belum ada data.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Notifikasi Sukses (Hapus/Update)
        const urlParams = new URLSearchParams(window.location.search);
        const pesan = urlParams.get('pesan');
        if (pesan == 'update_sukses') {
            Swal.fire({ title: 'Berhasil!', text: 'Data berhasil diperbarui.', icon: 'success', timer: 1500, showConfirmButton: false });
        }
    </script>
</body>

</html>