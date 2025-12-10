<?php include 'includes/header.php'; ?>

<div class="container mx-auto px-4 py-10 max-w-2xl">
    <div class="bg-white p-8 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold text-center mb-2 text-blue-700">Formulir Pendaftaran</h2>
        <p class="text-center text-gray-500 mb-8">Isi data diri dengan benar</p>

        <form action="result.php" method="POST" class="space-y-6">

            <div class="bg-blue-50 p-6 rounded-lg">
                <h3 class="font-bold text-lg mb-4 text-blue-800 border-b border-blue-200 pb-2">1. Data Diri Siswa</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 mb-1 font-medium">Nama Lengkap</label>
                        <input type="text" name="nama"
                            class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none"
                            required placeholder="Contoh: Budi Santoso">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-1 font-medium">NISN</label>
                        <input type="number" name="nisn"
                            class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none"
                            required placeholder="10 digit NISN">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-1 font-medium">Asal Sekolah</label>
                        <input type="text" name="sekolah"
                            class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none"
                            required>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-1 font-medium">Jenis Kelamin</label>
                        <select name="gender"
                            class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-yellow-50 p-6 rounded-lg">
                <h3 class="font-bold text-lg mb-4 text-yellow-800 border-b border-yellow-200 pb-2">2. Pilihan Jurusan
                </h3>
                <label class="block text-gray-700 mb-1 font-medium">Pilih Jurusan Utama</label>
                <select name="jurusan"
                    class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-yellow-500 outline-none">
                    <option value="IPA">IPA (Ilmu Pengetahuan Alam)</option>
                    <option value="IPS">IPS (Ilmu Pengetahuan Sosial)</option>
                    <option value="Bahasa">Bahasa & Budaya</option>
                </select>
            </div>

            <button type="submit" name="submit"
                class="w-full bg-blue-700 text-white py-3 rounded-lg font-bold text-lg hover:bg-blue-800 transition shadow-lg">
                Kirim Formulir Pendaftaran
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>