<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-900 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-2xl w-full max-w-sm">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">🔒 Login Admin</h2>

        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == "gagal") {
                echo "<div class='bg-red-100 text-red-700 p-2 rounded mb-4 text-sm text-center'>Username atau Password salah!</div>";
            } else if ($_GET['pesan'] == "belum_login") {
                echo "<div class='bg-yellow-100 text-yellow-700 p-2 rounded mb-4 text-sm text-center'>Silakan login dulu.</div>";
            }
        }
        ?>

        <form action="cek_login.php" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Username</label>
                <input type="text" name="username"
                    class="w-full border p-2 rounded outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 mb-1">Password</label>
                <input type="password" name="password"
                    class="w-full border p-2 rounded outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded font-bold hover:bg-blue-700 transition">
                Masuk
            </button>
        </form>
        <div class="mt-4 text-center">
            <a href="../index.php" class="text-sm text-blue-500 hover:underline">← Kembali ke Website</a>
        </div>
    </div>

</body>

</html>