<aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col h-screen fixed left-0 top-0 overflow-y-auto z-50">
    <div class="h-16 flex items-center justify-center border-b border-slate-700 bg-slate-900 sticky top-0">
        <h1 class="text-2xl font-bold tracking-wider">ADMIN<span class="text-blue-500">PPDB</span></h1>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2">
        <a href="../admin/dashboard.php"
            class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition <?php echo basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'bg-blue-600 text-white hover:bg-blue-700' : ''; ?>">
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            <span class="font-medium">Dashboard</span>
        </a>

        <a href="../admin/data-siswa.php"
            class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition <?php echo basename($_SERVER['PHP_SELF']) == 'data-siswa.php' ? 'bg-blue-600 text-white hover:bg-blue-700' : ''; ?>">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span class="font-medium">Data Siswa</span>
        </a>

        <a href="../admin/laporan.php"
            class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition <?php echo basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'bg-blue-600 text-white hover:bg-blue-700' : ''; ?>">
            <i data-lucide="file-text" class="w-5 h-5"></i>
            <span class="font-medium">Laporan</span>
        </a>

        <a href="../admin/pengaturan.php"
            class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition <?php echo basename($_SERVER['PHP_SELF']) == 'pengaturan.php' ? 'bg-blue-600 text-white hover:bg-blue-700' : ''; ?>">
            <i data-lucide="settings" class="w-5 h-5"></i>
            <span class="font-medium">Pengaturan</span>
        </a>
    </nav>

    <div class="p-4 border-t border-slate-700 bg-slate-900 sticky bottom-0">
        <a href="../auth/logout.php"
            class="flex items-center gap-2 text-red-400 hover:text-red-300 transition w-full justify-center">
            <i data-lucide="log-out" class="w-5 h-5"></i>
            <span>Keluar</span>
        </a>
    </div>
</aside>