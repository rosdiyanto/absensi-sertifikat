<?php
// absensi/index.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Sosialisasi Kepegawaian</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-blue-50 to-sky-100 min-h-screen flex flex-col justify-between py-4 sm:py-6 px-3 sm:px-4">

    <!-- Container Utama ala Google Form -->
    <main class="max-w-2xl w-full mx-auto space-y-4">
        
        <!-- Header Card / Banner Google Form Style -->
        <div class="bg-white rounded-2xl shadow-sm border-t-8 border-indigo-600 overflow-hidden">
            <div class="p-5 sm:p-8">
                <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">Daftar Hadir Resmi</span>
                <h1 class="text-xl sm:text-3xl font-bold text-gray-900 mt-3">Sosialisasi Kepegawaian</h1>
                <p class="text-gray-600 text-xs sm:text-sm mt-2 leading-relaxed">
                    Silakan masukkan NIP Anda dan klik tombol <strong>Cek NIP</strong> untuk memverifikasi data pegawai sebelum mengirim kehadiran.
                </p>
                <div class="mt-4 pt-4 border-t border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between text-xs text-gray-500 gap-2">
                    <span id="current-date" class="font-medium text-gray-700"></span>
                    <span class="text-red-500 font-medium">* Wajib diisi</span>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <form id="attendance-form" class="space-y-4">
            
            <!-- Alert Notifikasi -->
            <div id="alert-box" class="hidden p-4 rounded-2xl text-sm font-medium shadow-sm transition-all duration-300"></div>

            <!-- Card Download Sertifikat (Muncul setelah sukses absen) -->
            <div id="sertifikat-card" class="hidden bg-emerald-600 text-white rounded-2xl p-5 sm:p-6 shadow-md text-center space-y-3">
                <i class="fa-solid fa-award text-4xl text-emerald-200"></i>
                <h3 class="text-lg font-bold">Absensi Berhasil Dicatat!</h3>
                <p class="text-emerald-100 text-xs">Sertifikat kehadiran Anda telah diterbitkan secara otomatis.</p>
                <div>
                    <a id="btn-download-sertifikat" href="#" target="_blank"
                        class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 bg-white text-emerald-800 hover:bg-emerald-50 font-semibold px-6 py-3 rounded-xl text-sm transition shadow">
                        <i class="fa-solid fa-download"></i>
                        <span>Download</span>
                    </a>
                </div>
            </div>

            <!-- Card Input NIP dengan Tombol Cek -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-8 space-y-4">
                <div>
                    <label for="nip" class="block text-sm font-semibold text-gray-900 mb-1">
                        NIP (Nomor Induk Pegawai) <span class="text-red-500">*</span>
                    </label>
                    <p class="text-xs text-gray-500 mb-3">Masukkan 18 digit NIP Anda, lalu klik tombol verifikasi di samping atau bawah.</p>
                    
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="text" id="nip" name="nip" required maxlength="18"
                            class="w-full flex-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-base font-mono tracking-wider"
                            placeholder="Contoh: 198501012010011001">
                        <button type="button" id="btn-cek-nip"
                            class="w-full sm:w-auto bg-gray-800 hover:bg-gray-900 text-white font-medium px-5 py-3 rounded-xl transition duration-200 text-sm flex items-center justify-center space-x-1.5 shadow-sm">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Cek NIP</span>
                        </button>
                    </div>
                </div>

                <!-- Info Pegawai yang muncul setelah tombol Cek NIP diklik -->
                <div id="pegawai-info" class="hidden bg-emerald-50/70 border border-emerald-200 rounded-2xl p-4 sm:p-5 space-y-3 text-sm shadow-sm transition-all duration-300">
                    <div class="flex items-center justify-between border-b border-emerald-200/60 pb-3">
                        <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                            Data Pegawai Terverifikasi
                        </span>
                        <span class="text-emerald-700 bg-emerald-200/80 font-semibold px-2.5 py-0.5 rounded-full text-[10px] tracking-wide">Valid</span>
                    </div>
                    
                    <div class="space-y-2 text-gray-700 text-xs sm:text-sm">
                        <div class="flex flex-col sm:flex-row sm:items-baseline">
                            <span class="w-28 text-xs font-medium text-gray-500 uppercase tracking-wide">Nama</span>
                            <span id="info-nama" class="flex-1 font-bold text-gray-900 text-sm sm:text-base"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-baseline">
                            <span class="w-28 text-xs font-medium text-gray-500 uppercase tracking-wide">Jabatan</span>
                            <span id="info-jabatan" class="flex-1 font-semibold text-gray-800"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-baseline">
                            <span class="w-28 text-xs font-medium text-gray-500 uppercase tracking-wide">Unit Kerja</span>
                            <span id="info-unit" class="flex-1 text-gray-800"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-baseline">
                            <span class="w-28 text-xs font-medium text-gray-500 uppercase tracking-wide">Unor</span>
                            <span id="info-unor" class="flex-1 text-gray-800"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Pilih Peran / Jabatan Khusus -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-8 space-y-4">
                <label class="block text-sm font-semibold text-gray-900 mb-1">
                    Pilih Peran / Posisi dalam Acara <span class="text-red-500">*</span>
                </label>
                <p class="text-xs text-gray-500 mb-3">Pilih salah satu posisi Anda yang bertugas dalam kegiatan ini.</p>
                
                <div class="space-y-3">
                    <label class="flex items-center p-3.5 sm:p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition group">
                        <input type="radio" name="peran" value="Operator Kepegawaian" required class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                        <span class="ml-3 text-xs sm:text-sm font-medium text-gray-800 group-hover:text-indigo-600">Operator Kepegawaian</span>
                    </label>
                    <label class="flex items-center p-3.5 sm:p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition group">
                        <input type="radio" name="peran" value="Kasubag Umum/TU" required class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                        <span class="ml-3 text-xs sm:text-sm font-medium text-gray-800 group-hover:text-indigo-600">Kasubag Umum/TU</span>
                    </label>
                </div>
            </div>

            <!-- Tombol Kirim Google Form Style -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="riwayat.php" class="w-full sm:w-auto text-xs font-semibold text-emerald-600 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-4 py-3 rounded-xl transition flex items-center justify-center gap-1.5 text-center">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Lupa / Cari Sertifikat Sebelumnya?</span>
                </a>
                <div class="w-full sm:w-auto flex items-center justify-end gap-2">
                    <button type="reset" id="btn-reset" class="w-1/3 sm:w-auto text-sm font-medium text-gray-600 hover:text-gray-900 px-4 py-3 transition text-center">
                        Hapus
                    </button>
                    <button type="submit" id="submit-btn"
                        class="w-2/3 sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-xl transition duration-200 shadow-md hover:shadow-lg text-sm flex items-center justify-center space-x-2">
                        <span>Kirim Kehadiran</span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </form>

    </main>

    <!-- Footer -->
    <footer class="max-w-2xl w-full mx-auto mt-8 text-center text-xs text-gray-400 space-y-1 px-2">
        <p>Diberdayakan oleh Sistem Kepegawaian &bull; Formulir Absensi Digital</p>
        <p>Developed by <a href="https://fb.me/rosdiyanto.dede" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-semibold inline-flex items-center gap-1"><i class="fa-brands fa-facebook"></i> Rosdiyanto</a></p>
    </footer>

    <!-- jQuery AJAX Script -->
    <script>
        $(document).ready(function() {
            // Tanggal otomatis di header
            const now = new Date();
            const optionsDate = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            $('#current-date').text(now.toLocaleDateString('id-ID', optionsDate));

            let verifiedData = null;

            // Event Klik Tombol Cek NIP
            $('#btn-cek-nip').on('click', function() {
                const nip = $('#nip').val().trim();
                if (!nip) {
                    showAlert('Silakan masukkan NIP terlebih dahulu sebelum mengecek.', 'error');
                    $('#nip').focus();
                    return;
                }

                const $btn = $(this);
                $btn.prop('disabled', true).text('Memeriksa...');
                $('#sertifikat-card').addClass('hidden');

                $.ajax({
                    url: 'cek_nip.php',
                    type: 'GET',
                    data: { nip: nip },
                    dataType: 'json',
                    success: function(result) {
                        $btn.prop('disabled', false).html(`
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Cek NIP</span>
                        `);

                        if (result.status === 'success') {
                            verifiedData = result.data;
                            $('#info-nama').text(verifiedData.nama_pegawai);
                            $('#info-jabatan').text(verifiedData.nomenklatur_jabatan);
                            $('#info-unit').text(verifiedData.nomenklatur_pada);
                            $('#info-unor').text(verifiedData.nama_unor || '-');
                            $('#pegawai-info').removeClass('hidden');
                            showAlert('Data pegawai berhasil ditemukan dan diverifikasi!', 'success');
                        } else {
                            verifiedData = null;
                            $('#pegawai-info').addClass('hidden');
                            showAlert(result.message || 'NIP tidak ditemukan.', 'error');
                        }
                    },
                    error: function() {
                        $btn.prop('disabled', false).html(`
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Cek NIP</span>
                        `);
                        showAlert('Gagal terhubung ke server verifikasi NIP.', 'error');
                    }
                });
            });

            // Handle Submit Form Absensi
            $('#attendance-form').on('submit', function(e) {
                e.preventDefault();

                const nip = $('#nip').val().trim();
                const peranSelected = $('input[name="peran"]:checked').val();

                if (!nip) {
                    showAlert('Mohon masukkan NIP Anda.', 'error');
                    return;
                }

                if (!verifiedData) {
                    showAlert('Silakan klik tombol "Cek NIP" terlebih dahulu untuk memverifikasi data Anda.', 'error');
                    return;
                }

                if (!peranSelected) {
                    showAlert('Silakan pilih peran Anda dalam acara.', 'error');
                    return;
                }

                const $submitBtn = $('#submit-btn');
                $submitBtn.prop('disabled', true).text('Mengirim...');

                $.ajax({
                    url: 'simpan_absensi.php',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        nip: nip,
                        peran: peranSelected
                    }),
                    dataType: 'json',
                    success: function(res) {
                        $submitBtn.prop('disabled', false).html(`
                            <span>Kirim Kehadiran</span>
                            <i class="fa-solid fa-paper-plane"></i>
                        `);

                        if (res.status === 'success') {
                            showAlert(res.message, 'success');
                            
                            // Tampilkan card download sertifikat
                            $('#btn-download-sertifikat').attr('href', res.data.sertifikat_url);
                            $('#sertifikat-card').removeClass('hidden');
                            $('#sertifikat-card')[0].scrollIntoView({ behavior: 'smooth' });

                            // Reset form
                            $('#attendance-form')[0].reset();
                            $('#pegawai-info').addClass('hidden');
                            verifiedData = null;
                        } else {
                            showAlert(res.message || 'Terjadi kesalahan saat menyimpan absensi.', 'error');
                        }
                    },
                    error: function(xhr) {
                        $submitBtn.prop('disabled', false).html(`
                            <span>Kirim Kehadiran</span>
                            <i class="fa-solid fa-paper-plane"></i>
                        `);
                        let errorMsg = 'Gagal mengirim data ke server.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        showAlert(errorMsg, 'error');
                    }
                });
            });

            $('#btn-reset').on('click', function() {
                $('#pegawai-info').addClass('hidden');
                $('#sertifikat-card').addClass('hidden');
                verifiedData = null;
            });

            function showAlert(message, type) {
                const $alert = $('#alert-box');
                $alert.removeClass('hidden bg-emerald-50 text-emerald-800 border-emerald-200 bg-red-50 text-red-800 border-red-200');
                
                if (type === 'success') {
                    $alert.addClass('p-4 rounded-2xl text-sm font-medium shadow-sm bg-emerald-50 text-emerald-800 border border-emerald-200');
                } else {
                    $alert.addClass('p-4 rounded-2xl text-sm font-medium shadow-sm bg-red-50 text-red-800 border border-red-200');
                }
                $alert.html(message);
                $alert[0].scrollIntoView({ behavior: 'smooth' });

                setTimeout(() => {
                    $alert.addClass('hidden');
                }, 15000);
            }
        });
    </script>
</body>
</html>
