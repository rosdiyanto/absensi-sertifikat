<?php
// absensi/cek_nip.php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$nip = isset($_GET['nip']) ? trim($_GET['nip']) : '';

if (empty($nip)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Parameter NIP wajib diisi.'
    ]);
    exit;
}

$apiUrl = $_ENV['SIMASN_API_URL'];
$apiKey = $_ENV['SIMASN_API_KEY'];

$target_url = $apiUrl . '?nip=' . urlencode($nip);

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => $target_url,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_SSL_VERIFYPEER => false,
  CURLOPT_SSL_VERIFYHOST => false,
  CURLOPT_HTTPHEADER => array(
    'x-api-key: ' . $apiKey,
  ),
));

$response = curl_exec($curl);
$err = curl_error($curl);

if ($err) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'cURL Error: ' . $err
    ]);
    exit;
}

echo $response;
?>
