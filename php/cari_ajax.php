<?php
// absensi/cari_ajax.php
header('Content-Type: application/json; charset=utf-8');
require_once 'database_config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (empty($search)) {
    echo json_encode(['status' => 'success', 'data' => []]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, nip, nama_pegawai, peran, waktu_absen, sudah_download FROM tb_absensi WHERE nip LIKE ? OR nama_pegawai LIKE ? ORDER BY id DESC LIMIT 10");
    $stmt->execute(["%$search%", "%$search%"]);
    $rows = $stmt->fetchAll();

    echo json_encode([
        'status' => 'success',
        'data' => $rows
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
