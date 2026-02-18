<?php
/**
 * get_data.php — Ambil Data Pengadaan dari Google Sheets (SECURE)
 *
 * ✅ Wajib login (cek session PHP)
 * ✅ CORS dibatasi hanya domain sendiri
 * ✅ API key tidak pernah terekspos ke browser
 * ✅ Error message tidak bocorkan detail teknis
 */

// ── CORS: hanya izinkan dari domain sendiri ──────────────────────
$allowedOrigin = isset($_SERVER['HTTP_HOST'])
    ? $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST']
    : '';

header('Content-Type: application/json; charset=utf-8');
if ($allowedOrigin) {
    header('Access-Control-Allow-Origin: ' . $allowedOrigin);
}
header('Access-Control-Allow-Credentials: true');
header('Cache-Control: no-store, no-cache, must-revalidate');

// ── CEK SESSION LOGIN ────────────────────────────────────────────
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);
session_start();

if (!isset($_SESSION['user']) || !isset($_SESSION['login_time'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized. Silakan login terlebih dahulu.']);
    exit;
}

// Cek session timeout (8 jam)
if (time() - $_SESSION['login_time'] > 8 * 3600) {
    session_destroy();
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Session expired. Silakan login ulang.']);
    exit;
}

// Refresh waktu aktif
$_SESSION['login_time'] = time();

// ── Konfigurasi ──────────────────────────────────────────────────
define('GOOGLE_API_KEY',  'AIzaSyB79Ib3wkuJDKfsTBGCCK7hK-wPTfij7Uw');
define('SPREADSHEET_ID',  '1L8uC9fiyjwhHSdd83NHbOXAaUn-s8JCMuJt1jSNwVrU');
define('SHEET_RANGE',     'Sheet1!A2:O');

// ── Ambil data dari Google Sheets ────────────────────────────────
function getGoogleSheetsData() {
    $url = sprintf(
        'https://sheets.googleapis.com/v4/spreadsheets/%s/values/%s?key=%s',
        SPREADSHEET_ID,
        urlencode(SHEET_RANGE),
        GOOGLE_API_KEY
    );

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_FOLLOWLOCATION => false,  // jangan follow redirect
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error    = curl_error($ch);
    curl_close($ch);

    if ($error) {
        error_log('[get_data] cURL Error: ' . $error);
        return ['success' => false, 'error' => 'Gagal menghubungi layanan data.'];
    }

    if ($httpCode !== 200) {
        error_log('[get_data] HTTP ' . $httpCode);
        return ['success' => false, 'error' => 'Layanan data tidak tersedia.'];
    }

    $data = json_decode($response, true);

    if (!isset($data['values'])) {
        return ['success' => true, 'data' => []];
    }

    return ['success' => true, 'data' => $data['values']];
}

// ── Konversi Google Drive link ────────────────────────────────────
function convertGoogleDriveLink($url) {
    if (empty($url) || $url === '#N/A') return '';

    if (strpos($url, 'drive.google.com/uc?') !== false ||
        strpos($url, 'googleusercontent.com') !== false) {
        return $url;
    }

    $patterns = [
        '/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)\/view/',
        '/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)\?/',
        '/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/',
        '/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/',
        '/docs\.google\.com\/[a-z]+\/d\/([a-zA-Z0-9_-]+)/',
    ];

    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $url, $matches)) {
            return "https://drive.google.com/uc?export=view&id={$matches[1]}";
        }
    }

    return $url;
}

function parseTanggal($timestamp) {
    if (empty($timestamp)) return '';
    $parts = explode(' ', $timestamp);
    return $parts[0];
}

// ── Format data ───────────────────────────────────────────────────
function formatDataPengadaan($rawData) {
    $formatted = [];

    foreach ($rawData as $row) {
        if (empty($row) || count($row) < 6) continue;

        $row     = array_pad($row, 15, '');
        $nominal = isset($row[6]) ? (int)preg_replace('/[^0-9]/', '', $row[6]) : 0;
        $tanggalPengajuan = !empty($row[13]) ? parseTanggal($row[13]) : parseTanggal($row[0]);

        $formatted[] = [
            'Timestamp'            => $row[0],
            'Email Address'        => $row[1],
            'Unit Departemen User' => $row[2],
            'Unit Bagian User'     => $row[3],
            'Jenis Pengadaan'      => $row[4],
            'Nama Pengadaan'       => $row[5],
            'Nominal'              => $nominal,
            'Nota Dinas'           => convertGoogleDriveLink($row[7]),
            'Nota Dinas Original'  => $row[7],
            'TOR'                  => convertGoogleDriveLink($row[8]),
            'TOR Original'         => $row[8],
            'NIK'                  => ($row[9] === '#N/A' || empty($row[9])) ? '' : $row[9],
            'Nama Pegawai'         => ($row[10] === '#N/A' || empty($row[10])) ? '' : $row[10],
            'Progress Pengadaan'   => !empty($row[11]) ? $row[11] : 'Pending',
            'Keterangan'           => $row[12],
            'Tanggal Pengajuan'    => $tanggalPengajuan,
            'Tanggal Selesai'      => $row[14],
            'Tanggal Update Status' => '',
        ];
    }

    return $formatted;
}

// ── Main ──────────────────────────────────────────────────────────
try {
    $result = getGoogleSheetsData();

    if (!$result['success']) {
        http_response_code(503);
        echo json_encode(['success' => false, 'error' => $result['error'], 'data' => []]);
        exit;
    }

    $formattedData = formatDataPengadaan($result['data']);

    echo json_encode([
        'success'   => true,
        'data'      => $formattedData,
        'total'     => count($formattedData),
        'timestamp' => date('Y-m-d H:i:s'),
    ]);

} catch (Exception $e) {
    error_log('[get_data] Exception: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Terjadi kesalahan server.', 'data' => []]);
}
?>