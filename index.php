<?php include 'includes/header.php'; ?>

<body class="bg-gray-50 text-gray-800">

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="container mx-auto px-4 h-20 flex justify-between items-center">
            <a href="#" class="flex items-center gap-2 group">
                <div
                    class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg group-hover:bg-blue-700 transition">
                    P
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-bold text-gray-800 leading-none">PPDB<span
                            class="text-primary">SMK</span></span>
                    <span class="text-xs text-gray-500 font-medium">Tadika Mesra</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-gray-600">
                <a href="#" class="text-primary hover:text-blue-800 transition">Beranda</a>
                <a href="#" class="hover:text-primary transition">Fitur</a>
                <a href="#" class="hover:text-primary transition">Wilayah</a>
                <a href="#" class="hover:text-primary transition">Panduan</a>
            </div>

            <div class="hidden md:flex gap-3">
                <a href="auth/login.php"
                    class="px-5 py-2.5 text-sm font-bold text-gray-600 hover:text-primary transition">
                    Masuk
                </a>
                <a href="register.php"
                    class="px-5 py-2.5 text-sm font-bold bg-primary text-white rounded-full shadow-lg hover:bg-blue-700 hover:shadow-xl transition transform hover:-translate-y-0.5">
                    Daftar Sekolah
                </a>
            </div>

            <button class="md:hidden text-gray-600">
                <i data-lucide="menu" class="w-8 h-8"></i>
            </button>
        </div>
    </nav>

    <header class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-600 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
        </div>

        <div class="container mx-auto px-4 py-20 md:py-32 relative z-10 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 text-center md:text-left mb-12 md:mb-0">
                <span
                    class="inline-block bg-blue-500/30 text-blue-100 px-4 py-1 rounded-full text-sm font-bold mb-6 border border-blue-400/50">
                    🚀 Telah dibuka untuk Tahun Ajaran 2025/2026
                </span>
                <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-6">
                    Solusi Terpadu <br>
                    <span class="text-secondary">Penerimaan Siswa</span> <br>
                    Secara Online
                </h1>
                <p class="text-lg text-blue-100 mb-8 max-w-lg mx-auto md:mx-0 leading-relaxed">
                    Platform manajemen PPDB modern yang Real Time, Transparan, dan Objektif. Memudahkan sekolah
                    mengelola pendaftaran siswa baru tanpa instalasi ribet.
                </p>

                <div class="bg-white p-2 rounded-full shadow-2xl max-w-md mx-auto md:mx-0 flex">
                    <input type="text" placeholder="Cari nama sekolah atau kota..."
                        class="flex-grow px-6 py-3 text-gray-700 outline-none rounded-l-full placeholder-gray-400">
                    <button
                        class="bg-secondary text-blue-900 font-bold px-8 py-3 rounded-full hover:bg-yellow-300 transition flex items-center gap-2">
                        <i data-lucide="search" class="w-5 h-5"></i> Cari
                    </button>
                </div>

                <div class="mt-8 flex gap-4 justify-center md:justify-start text-sm font-medium text-blue-200">
                    <span class="flex items-center gap-1"><i data-lucide="check-circle"
                            class="w-4 h-4 text-green-400"></i> Gratis Demo</span>
                    <span class="flex items-center gap-1"><i data-lucide="check-circle"
                            class="w-4 h-4 text-green-400"></i> Data Aman</span>
                </div>
            </div>

            <div class="md:w-1/2 flex justify-center relative">
                <div class="absolute w-96 h-96 bg-blue-400 rounded-full filter blur-3xl opacity-20 -z-10 animate-pulse">
                </div>
                <img src="https://img.freepik.com/free-vector/gradient-technological-background-with-mobile-phone_23-2147986790.jpg?w=900&t=st=1700000000~exp=1700000600~hmac=xyz"
                    alt="Dashboard PPDB"
                    class="rounded-xl shadow-2xl border-4 border-white/10 transform rotate-2 hover:rotate-0 transition duration-500 max-w-sm md:max-w-md">
            </div>
        </div>

        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-[60px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"
                    class="fill-gray-50"></path>
            </svg>
        </div>
    </header>

    <section class="container mx-auto px-4 -mt-16 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div
                class="bg-white p-8 rounded-2xl shadow-xl border-b-4 border-blue-500 text-center hover:-translate-y-2 transition duration-300">
                <div
                    class="bg-blue-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-blue-600">
                    <i data-lucide="building-2" class="w-8 h-8"></i>
                </div>
                <h3 class="text-4xl font-bold text-gray-800 mb-1">5,420</h3>
                <p class="text-gray-500 font-medium">Sekolah Terdaftar</p>
            </div>
            <div
                class="bg-white p-8 rounded-2xl shadow-xl border-b-4 border-secondary text-center hover:-translate-y-2 transition duration-300">
                <div
                    class="bg-yellow-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-yellow-600">
                    <i data-lucide="users" class="w-8 h-8"></i>
                </div>
                <h3 class="text-4xl font-bold text-gray-800 mb-1">1.2 Juta</h3>
                <p class="text-gray-500 font-medium">Siswa Mendaftar</p>
            </div>
            <div
                class="bg-white p-8 rounded-2xl shadow-xl border-b-4 border-green-500 text-center hover:-translate-y-2 transition duration-300">
                <div
                    class="bg-green-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-green-600">
                    <i data-lucide="map-pin" class="w-8 h-8"></i>
                </div>
                <h3 class="text-4xl font-bold text-gray-800 mb-1">34</h3>
                <p class="text-gray-500 font-medium">Provinsi Terjangkau</p>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Mengapa Menggunakan <span
                        class="text-primary">PPDB.ID</span>?</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Platform kami dirancang untuk memudahkan panitia sekolah dan
                    orang tua siswa dengan teknologi terkini.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div
                    class="group p-6 rounded-2xl bg-white border border-gray-100 hover:border-primary hover:shadow-lg transition">
                    <div
                        class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-primary mb-4 group-hover:bg-primary group-hover:text-white transition">
                        <i data-lucide="globe" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Berbasis Cloud</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Tidak perlu server fisik di sekolah. Akses kapan
                        saja dan di mana saja tanpa instalasi.</p>
                </div>
                <div
                    class="group p-6 rounded-2xl bg-white border border-gray-100 hover:border-primary hover:shadow-lg transition">
                    <div
                        class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-primary mb-4 group-hover:bg-primary group-hover:text-white transition">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Seleksi Objektif</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Perhitungan nilai dan zonasi dilakukan otomatis
                        oleh sistem komputer yang akurat.</p>
                </div>
                <div
                    class="group p-6 rounded-2xl bg-white border border-gray-100 hover:border-primary hover:shadow-lg transition">
                    <div
                        class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-primary mb-4 group-hover:bg-primary group-hover:text-white transition">
                        <i data-lucide="smartphone" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Mobile Friendly</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Tampilan responsif memudahkan orang tua mendaftar
                        lewat HP Android maupun iOS.</p>
                </div>
                <div
                    class="group p-6 rounded-2xl bg-white border border-gray-100 hover:border-primary hover:shadow-lg transition">
                    <div
                        class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-primary mb-4 group-hover:bg-primary group-hover:text-white transition">
                        <i data-lucide="pie-chart" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Real Time Data</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Pantau pergerakan pendaftar dan hasil seleksi
                        secara langsung detik demi detik.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-blue-900 text-white relative overflow-hidden">
        <div
            class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagonal-striped-brick.png')] opacity-10">
        </div>
        <div class="container mx-auto px-4 text-center relative z-10">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Siap Digitalisasi Sekolah Anda?</h2>
            <p class="text-blue-200 mb-8 text-lg max-w-2xl mx-auto">Bergabunglah dengan ribuan sekolah lain yang telah
                beralih ke sistem PPDB Online modern.</p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="register.php"
                    class="bg-secondary text-blue-900 px-8 py-4 rounded-full font-bold text-lg hover:bg-yellow-300 transition shadow-lg">
                    Daftar Sebagai Sekolah
                </a>
                <a href="info.php"
                    class="bg-transparent border-2 border-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-blue-900 transition">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>