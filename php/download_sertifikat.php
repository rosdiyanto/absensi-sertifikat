<?php
// absensi/download_sertifikat.php
require_once 'database_config.php';
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    http_response_code(400);
    die("ID Absensi tidak valid.");
}

try {
    $stmt = $pdo->prepare("SELECT nip, nama_pegawai, waktu_absen FROM tb_absensi WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    $data = $stmt->fetch();

    if (!$data) {
        http_response_code(404);
        die("Data kehadiran tidak ditemukan.");
    }

    $namaPeserta = $data['nama_pegawai'];
    
    // Update status sudah_download menjadi 1 di database
    $stmtUpdate = $pdo->prepare("UPDATE tb_absensi SET sudah_download = 1 WHERE id = ?");
    $stmtUpdate->execute([$id]);

    // Nomor sertifikat fix sesuai permintaan dengan awalan "NO : "
    $noSertifikat = "NO : 6105/2026";

    $payload = [
        "no_sertifikat" => $noSertifikat,
        "nama_peserta"  => $namaPeserta
    ];

    $apiUrl = $_ENV['PYTHON_API_URL'];

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/pdf'
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 && !empty($response)) {
        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $namaPeserta);
        $filename = "Sertifikat_" . $safeName . ".pdf";

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($response));
        
        echo $response;
        exit;
    } else {
        http_response_code(500);
        echo "Gagal menghasilkan sertifikat PDF dari Python API. Response: " . htmlspecialchars($response);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo "Terjadi kesalahan: " . $e->getMessage();
}
?>
