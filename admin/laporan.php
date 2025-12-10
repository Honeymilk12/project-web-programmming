<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login")
    exit;
include '../config/koneksi.php';

$query = "SELECT * FROM pendaftar ORDER BY jurusan ASC, nama ASC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* CSS KHUSUS PRINT */
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white;
            }

            .print-header {
                display: block !important;
            }

            table {
                width: 100%;
                border: 1px solid #000;
            }

            th,
            td {
                border: 1px solid #000;
                padding: 8px;
            }
        }

        .print-header {
            display: none;
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex h-screen">
        <div class="no-print">
            <?php include '../includes/sidebar.php'; ?>
        </div>

        <div class="flex-1 flex flex-col md:ml-64 no-print:ml-0 transition-all">
            <main class="p-8">

                <div class="print-header text-center mb-8 border-b-2 border-black pb-4">
                    <h1 class="text-3xl font-bold uppercase">SMA Harapan Bangsa</h1>
                    <p class="text-sm">Jl. Pendidikan No. 123, Kota Pelajar, Indonesia</p>
                    <p class="text-sm">Telp: (021) 1234567 | Email: info@smaharapan.sch.id</p>
                    <h2 class="text-xl font-bold mt-4 underline">LAPORAN DATA PENERIMAAN SISWA BARU</h2>
                </div>

                <div class="flex justify-between items-center mb-6 no-print">
                    <h1 class="text-2xl font-bold text-gray-800">📄 Laporan Pendaftar</h1>
                    <button onclick="window.print()"
                        class="bg-gray-800 text-white px-6 py-2 rounded-lg hover:bg-gray-900 flex items-center gap-2">
                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak Laporan
                    </button>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-md print:shadow-none">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 print:bg-gray-200">
                                <th class="p-3 border text-sm font-bold">No</th>
                                <th class="p-3 border text-sm font-bold">Nama Siswa</th>
                                <th class="p-3 border text-sm font-bold">NISN</th>
                                <th class="p-3 border text-sm font-bold">Jurusan</th>
                                <th class="p-3 border text-sm font-bold">Asal Sekolah</th>
                                <th class="p-3 border text-sm font-bold">Tgl Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr>
                                    <td class="p-3 border text-center"><?php echo $no++; ?></td>
                                    <td class="p-3 border"><?php echo $row['nama']; ?></td>
                                    <td class="p-3 border text-center"><?php echo $row['nisn']; ?></td>
                                    <td class="p-3 border text-center font-bold"><?php echo $row['jurusan']; ?></td>
                                    <td class="p-3 border"><?php echo $row['sekolah_asal']; ?></td>
                                    <td class="p-3 border text-center text-sm">
                                        <?php echo date('d-m-Y', strtotime($row['tanggal_daftar'])); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                    <div class="print-header mt-12 flex justify-end">
                        <div class="text-center">
                            <p class="mb-20">Jakarta, <?php echo date('d F Y'); ?><br>Kepala Sekolah,</p>
                            <p class="font-bold underline">Dr. Budi Santoso, M.Pd</p>
                            <p>NIP. 19800101 200501 1 001</p>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>

</html>