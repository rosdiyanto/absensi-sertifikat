<?php
// absensi/simpan_absensi.php
header('Content-Type: application/json; charset=utf-8');

require_once 'database_config.php';
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, true);

$nip = isset($data['nip']) ? trim($data['nip']) : '';
$peran = isset($data['peran']) ? trim($data['peran']) : '';

if (empty($nip) || empty($peran)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'NIP dan Peran wajib diisi.'
    ]);
    exit;
}

try {
    // 1. Cek apakah NIP sudah pernah absen sebelumnya
    $stmtCheck = $pdo->prepare("SELECT id, waktu_absen FROM tb_absensi WHERE nip = ? LIMIT 1");
    $stmtCheck->execute([$nip]);
    $existing = $stmtCheck->fetch();

    if ($existing) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal: NIP ' . $nip . ' sudah pernah melakukan absensi sebelumnya pada ' . $existing['waktu_absen'] . '.'
        ]);
        exit;
    }

    // 2. Verifikasi ulang via cURL ke SIMASN
    $apiUrl = $_ENV['SIMASN_API_URL'];
    $apiKey = $_ENV['SIMASN_API_KEY'];
    $target_url = $apiUrl . '?nip=' . urlencode($nip);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $target_url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_HTTPHEADER => array('x-api-key: ' . $apiKey),
    ));
    $response = curl_exec($curl);
    // curl_close($curl) dihapus karena deprecated di PHP 8.5

    $apiData = json_decode($response, true);

    if (!isset($apiData['status']) || $apiData['status'] !== 'success') {
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal memverifikasi NIP ke server SIMASN.'
        ]);
        exit;
    }

    $pegawai = $apiData['data'];
    $nama_pegawai = $pegawai['nama_pegawai'];
    $nomenklatur_jabatan = $pegawai['nomenklatur_jabatan'];
    $nomenklatur_pada = $pegawai['nomenklatur_pada'];
    $nama_unor = isset($pegawai['nama_unor']) ? $pegawai['nama_unor'] : '';

    // 3. Simpan ke Database
    $stmtInsert = $pdo->prepare("INSERT INTO tb_absensi (nip, nama_pegawai, nomenklatur_jabatan, nomenklatur_pada, nama_unor, peran) VALUES (?, ?, ?, ?, ?, ?)");
    $stmtInsert->execute([$nip, $nama_pegawai, $nomenklatur_jabatan, $nomenklatur_pada, $nama_unor, $peran]);

    $lastId = $pdo->lastInsertId();

    echo json_encode([
        'status' => 'success',
        'message' => 'Kehadiran berhasil dicatat!',
        'data' => [
            'id' => $lastId,
            'nama_pegawai' => $nama_pegawai,
            'peran' => $peran,
            'sertifikat_url' => 'download_sertifikat.php?id=' . $lastId
        ]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
    ]);
}
?>
