<?php
// absensi/riwayat.php
require_once 'database_config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Kehadiran & Download Sertifikat</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-blue-50 to-sky-100 min-h-screen flex flex-col justify-between py-6 px-4">

    <main class="max-w-2xl w-full mx-auto space-y-6">
        
        <!-- Header Card -->
        <div class="bg-white rounded-2xl shadow-sm border-t-8 border-indigo-600 overflow-hidden">
            <div class="p-6 sm:p-8 text-center sm:text-left flex flex-col sm:flex-row justify-between items-center gap-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">Portal Sertifikat</span>
                    <h1 class="text-2xl font-bold text-gray-900 mt-2">Cek & Unduh Sertifikat</h1>
                    <p class="text-gray-600 text-sm mt-1">Masukkan NIP atau Nama Anda untuk mengunduh kembali sertifikat sosialisasi.</p>
                </div>
                <a href="index.php" class="text-xs font-medium text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-xl transition flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Kembali ke Absensi</span>
                </a>
            </div>
        </div>

        <!-- Search Form Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
            <form id="search-form" class="space-y-4">
                <div>
                    <label for="search" class="block text-sm font-semibold text-gray-900 mb-1">Cari NIP / Nama Pegawai</label>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="text" id="search" name="search" required
                            class="flex-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm"
                            placeholder="Contoh: 19720211 atau Iwan">
                        <button type="submit" id="btn-search"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-3 rounded-xl transition text-sm shadow-sm flex items-center justify-center gap-1.5 w-full sm:w-auto">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Cari Data</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Hasil Pencarian via AJAX -->
        <div id="result-container" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 space-y-4 hidden">
            <h3 class="font-bold text-gray-900 text-base border-b pb-3">Hasil Pencarian</h3>
            <div id="result-list" class="space-y-3">
                <!-- Data akan dimasukkan oleh jQuery AJAX -->
            </div>
        </div>

    </main>

    <footer class="max-w-2xl w-full mx-auto mt-8 text-center text-xs text-gray-400 space-y-1">
        <p>Portal Pencarian Sertifikat &bull; Sosialisasi Kepegawaian</p>
        <p>Developed by <a href="https://fb.me/rosdiyanto.dede" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-semibold inline-flex items-center gap-1"><i class="fa-brands fa-facebook"></i> Rosdiyanto</a></p>
    </footer>

    <!-- jQuery AJAX Script -->
    <script>
        $(document).ready(function() {
            $('#search-form').on('submit', function(e) {
                e.preventDefault();
                const keyword = $('#search').val().trim();
                if (!keyword) return;

                const $btn = $('#btn-search');
                $btn.prop('disabled', true).text('Mencari...');

                $.ajax({
                    url: 'cari_ajax.php',
                    type: 'GET',
                    data: { search: keyword },
                    dataType: 'json',
                    success: function(response) {
                        $btn.prop('disabled', false).html(`
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Cari Data</span>
                        `);

                        const $container = $('#result-container');
                        const $list = $('#result-list');
                        
                        $list.empty();
                        $container.removeClass('hidden');

                        if (response.status === 'success' && response.data.length > 0) {
                            response.data.forEach(function(item) {
                                const html = `
                                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                        <div class="w-full sm:w-auto overflow-hidden">
                                            <div class="font-bold text-gray-900 text-base break-words">${item.nama_pegawai}</div>
                                            <div class="text-xs text-gray-500 mt-0.5">NIP: <span class="font-mono break-all">${item.nip}</span></div>
                                            <div class="text-xs text-indigo-600 font-medium mt-1">Peran: ${item.peran} &bull; Waktu: ${item.waktu_absen}</div>
                                            <div class="mt-1.5">
                                                ${item.sudah_download == 1 
                                                    ? '<span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full"><i class="fa-solid fa-circle-check"></i> Sudah di-download</span>' 
                                                    : '<span class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full"><i class="fa-solid fa-clock"></i> Belum di-download</span>'
                                                }
                                            </div>
                                        </div>
                                        <a href="download_sertifikat.php?id=${item.id}" target="_blank"
                                            class="inline-flex items-center justify-center space-x-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-4 py-2.5 rounded-xl text-xs transition shadow-sm w-full sm:w-auto shrink-0">
                                            <i class="fa-solid fa-download"></i>
                                            <span>Download</span>
                                        </a>
                                    </div>
                                `;
                                $list.append(html);
                            });
                        } else {
                            $list.html(`<p class="text-sm text-gray-500 italic py-4 text-center">Tidak ditemukan data kehadiran dengan NIP atau Nama tersebut.</p>`);
                        }
                    },
                    error: function() {
                        $btn.prop('disabled', false).html(`
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Cari Data</span>
                        `);
                        alert('Terjadi kesalahan saat mencari data.');
                    }
                });
            });
        });
    </script>
</body>
</html>
