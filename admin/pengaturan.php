<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login")
    exit;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pengaturan Sistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex h-screen">
        <?php include '../includes/sidebar.php'; ?>

        <div class="flex-1 flex flex-col md:ml-64 transition-all">
            <main class="p-8">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">⚙️ Pengaturan Sistem</h1>

                <div class="grid md:grid-cols-2 gap-8">

                    <div class="bg-white p-6 rounded-xl shadow-md h-fit">
                        <h2 class="text-lg font-bold text-blue-800 mb-4 flex items-center gap-2">
                            <i data-lucide="school" class="w-5 h-5"></i> Profil Sekolah
                        </h2>
                        <form>
                            <div class="mb-4">
                                <label class="block text-gray-600 text-sm mb-1">Nama Sekolah</label>
                                <input type="text" value="SMA Harapan Bangsa"
                                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="mb-4">
                                <label class="block text-gray-600 text-sm mb-1">Alamat Lengkap</label>
                                <textarea class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500"
                                    rows="3">Jl. Pendidikan No. 123, Kota Pelajar</textarea>
                            </div>
                            <div class="mb-4">
                                <label class="block text-gray-600 text-sm mb-1">Status Pendaftaran</label>
                                <select class="w-full border p-2 rounded bg-green-50 text-green-700 font-bold">
                                    <option value="buka">🟢 DIBUKA</option>
                                    <option value="tutup">🔴 DITUTUP</option>
                                </select>
                            </div>
                            <button type="button"
                                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full font-bold">Simpan
                                Profil</button>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-md h-fit">
                        <h2 class="text-lg font-bold text-red-600 mb-4 flex items-center gap-2">
                            <i data-lucide="lock" class="w-5 h-5"></i> Keamanan Akun
                        </h2>
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-3 mb-4 text-sm text-yellow-700">
                            Untuk saat ini password masih <strong>Hardcoded</strong> (admin/123). Fitur ini akan aktif
                            jika tabel admin dibuat di database.
                        </div>
                        <form>
                            <div class="mb-4">
                                <label class="block text-gray-600 text-sm mb-1">Password Lama</label>
                                <input type="password"
                                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="mb-4">
                                <label class="block text-gray-600 text-sm mb-1">Password Baru</label>
                                <input type="password"
                                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
                            </div>
                            <button type="button"
                                class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900 w-full font-bold">Update
                                Password</button>
                        </form>
                    </div>

                </div>
            </main>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>

</html>