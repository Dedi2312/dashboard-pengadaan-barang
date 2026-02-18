<?php
/**
 * update_data.php — Update Status Pengadaan (SECURE)
 *
 * ✅ Wajib login DAN role Administrator/Staff (Viewer diblokir di server)
 * ✅ Whitelist nilai progressPengadaan yang diizinkan
 * ✅ Validasi & sanitasi semua input
 * ✅ rowIndex dibatasi: hanya integer positif dalam range wajar
 * ✅ Log disimpan di luar public_html (tidak bisa diakses browser)
 * ✅ CORS dibatasi hanya domain sendiri
 * ✅ Error message tidak bocorkan detail teknis ke client
 */

// ── CORS ─────────────────────────────────────────────────────────
$allowedOrigin = isset($_SERVER['HTTP_HOST'])
    ? $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST']
    : '';

header('Content-Type: application/json; charset=utf-8');
if ($allowedOrigin) {
    header('Access-Control-Allow-Origin: ' . $allowedOrigin);
}
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ── CEK SESSION & ROLE ───────────────────────────────────────────
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);
session_start();

// Harus login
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

// Cek role: hanya Administrator dan Staff yang boleh update
$userRole = $_SESSION['user']['role'] ?? 'Viewer';
$allowedRoles = ['Administrator', 'Staff'];

if (!in_array($userRole, $allowedRoles, true)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Akses ditolak. Role Viewer tidak dapat mengubah data.']);
    exit;
}

// ── Hanya POST ────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

// ── Konfigurasi ──────────────────────────────────────────────────
define('APPS_SCRIPT_URL', 'https://script.google.com/macros/s/AKfycbyOrD_1Tn1LIcAziBOXjmfFanCIXU4mJMIrnzo3qMBm7UHxGCMxPleR_Q1LJrMdkNBb/exec');

// Whitelist nilai progress yang diizinkan — TIDAK bisa diisi sembarang
define('ALLOWED_PROGRESS', [
    'Pending',
    'Proses Pengadaan',
    'Proses Persetujuan',
    'Selesai',
    'Ditolak',
    'Ditunda',
]);

// ── Logging AMAN (di luar public_html) ───────────────────────────
function logActivity($message, $data = null) {
    // Simpan log DI LUAR folder public agar tidak bisa diakses browser
    // Sesuaikan path ini dengan struktur server Anda
    // Contoh: jika public_html ada di /home/user/public_html/
    //         maka log di  /home/user/logs/pengadaan_update.log
    $logDir  = dirname(__DIR__) . '/logs';  // satu level di atas public_html
    $logFile = $logDir . '/pengadaan_update.log';

    // Buat direktori jika belum ada
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0750, true);
    }

    $user      = $_SESSION['user']['username'] ?? 'unknown';
    $ip        = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $timestamp = date('Y-m-d H:i:s');
    $entry     = "[$timestamp] [user:$user] [ip:$ip] $message";

    if ($data !== null) {
        // Hapus field sensitif sebelum log
        $safeData = $data;
        unset($safeData['password']);
        $entry .= ' | ' . json_encode($safeData, JSON_UNESCAPED_UNICODE);
    }

    @file_put_contents($logFile, $entry . PHP_EOL, FILE_APPEND | LOCK_EX);
}

// ── Parse & Validasi Input ───────────────────────────────────────
$body = file_get_contents('php://input');
$data = json_decode($body, true);

if (!$data || json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Format data tidak valid.']);
    exit;
}

// Validasi rowIndex: harus integer, >= 0, tidak boleh terlalu besar
if (!isset($data['rowIndex']) || !is_numeric($data['rowIndex'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'rowIndex tidak valid.']);
    exit;
}

$rowIndex = (int)$data['rowIndex'];

if ($rowIndex < 0 || $rowIndex > 9999) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'rowIndex di luar batas.']);
    exit;
}

// Validasi progressPengadaan: harus dari whitelist
if (empty($data['progressPengadaan']) || !in_array($data['progressPengadaan'], ALLOWED_PROGRESS, true)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error'   => 'Nilai status tidak valid. Pilih dari: ' . implode(', ', ALLOWED_PROGRESS)
    ]);
    exit;
}

$progressPengadaan = $data['progressPengadaan'];

// Sanitasi keterangan: hilangkan tag HTML, batasi panjang
$keterangan = isset($data['keterangan'])
    ? substr(strip_tags(trim($data['keterangan'])), 0, 500)
    : '';

// Validasi tanggalSelesai: harus format dd/mm/yyyy atau kosong
$tanggalSelesai = '';
if (!empty($data['tanggalSelesai'])) {
    $ts = trim($data['tanggalSelesai']);
    // Terima format yyyy-mm-dd (dari input[type=date]) atau dd/mm/yyyy
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $ts)) {
        // Konversi yyyy-mm-dd → dd/mm/yyyy
        $parts = explode('-', $ts);
        $tanggalSelesai = $parts[2] . '/' . $parts[1] . '/' . $parts[0];
    } elseif (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $ts)) {
        $tanggalSelesai = $ts;
    }
    // Format tidak dikenal → biarkan kosong (diabaikan)
}

// Auto-isi tanggal selesai jika status Selesai
if ($progressPengadaan === 'Selesai' && empty($tanggalSelesai)) {
    $tanggalSelesai = date('d/m/Y');
}

// ── Kirim ke Google Apps Script ──────────────────────────────────
function updateViaAppsScript($rowIndex, $progressPengadaan, $keterangan, $tanggalSelesai) {
    $postData = json_encode([
        'rowIndex'          => $rowIndex,
        'progressPengadaan' => $progressPengadaan,
        'keterangan'        => $keterangan,
        'tanggalSelesai'    => $tanggalSelesai,
    ]);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => APPS_SCRIPT_URL,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $postData,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($postData),
        ],
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 3,
        CURLOPT_TIMEOUT        => 30,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error    = curl_error($ch);
    curl_close($ch);

    if ($error) {
        error_log('[update_data] cURL error: ' . $error);
        return ['success' => false, 'error' => 'Koneksi ke layanan update gagal.'];
    }

    if ($httpCode === 403) {
        return ['success' => false, 'error' => 'Akses ke Apps Script ditolak. Cek permission deployment.'];
    }

    if ($httpCode !== 200) {
        error_log('[update_data] HTTP ' . $httpCode);
        return ['success' => false, 'error' => 'Layanan update tidak tersedia (HTTP ' . $httpCode . ').'];
    }

    $result = json_decode($response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log('[update_data] Invalid JSON response: ' . substr($response, 0, 200));
        return ['success' => false, 'error' => 'Respons tidak valid dari layanan update.'];
    }

    if (!isset($result['success'])) {
        // Jika tidak ada field success tapi tidak ada error, anggap berhasil
        return isset($result['error'])
            ? ['success' => false, 'error' => $result['error']]
            : ['success' => true, 'message' => 'Data berhasil diupdate.'];
    }

    return $result;
}

// ── Main ──────────────────────────────────────────────────────────
try {
    logActivity('Update request', [
        'rowIndex'          => $rowIndex,
        'progressPengadaan' => $progressPengadaan,
    ]);

    $result = updateViaAppsScript($rowIndex, $progressPengadaan, $keterangan, $tanggalSelesai);

    if ($result['success']) {
        logActivity('Update SUCCESS', ['rowIndex' => $rowIndex, 'status' => $progressPengadaan]);
        http_response_code(200);
    } else {
        logActivity('Update FAILED', ['rowIndex' => $rowIndex, 'error' => $result['error'] ?? '']);
        http_response_code(400);
    }

    // Refresh session timeout
    $_SESSION['login_time'] = time();

    echo json_encode($result, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    error_log('[update_data] Exception: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Terjadi kesalahan server.']);
}
?>