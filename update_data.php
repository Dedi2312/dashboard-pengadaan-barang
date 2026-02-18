<?php
/**
 * Update Data ke Google Sheets via Google Apps Script (FIXED v1.0.3)
 * File: update_data.php
 * 
 * CHANGELOG v1.0.3:
 * - Enable logging otomatis untuk debugging
 * - Better error response handling
 * - Added validation untuk Google Apps Script response
 * - Fixed HTTP 400 error handling
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// URL Google Apps Script Web App
define('APPS_SCRIPT_URL', 'https://script.google.com/macros/s/AKfycbyOrD_1Tn1LIcAziBOXjmfFanCIXU4mJMIrnzo3qMBm7UHxGCMxPleR_Q1LJrMdkNBb/exec');

/**
 * Fungsi untuk logging dengan auto-enable
 */
function logDebug($message, $data = null) {
    $logFile = __DIR__ . '/update_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message";
    if ($data !== null) {
        $logMessage .= "\n" . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
    $logMessage .= "\n" . str_repeat('-', 80) . "\n";
    
    // Auto-enable logging untuk debugging
    @file_put_contents($logFile, $logMessage, FILE_APPEND);
}

/**
 * Fungsi untuk update data via Google Apps Script
 */
function updateViaAppsScript($rowIndex, $progressPengadaan, $keterangan, $tanggalSelesai) {
    // Siapkan data
    $postData = [
        'rowIndex' => $rowIndex,
        'progressPengadaan' => $progressPengadaan,
        'keterangan' => $keterangan,
        'tanggalSelesai' => $tanggalSelesai
    ];
    
    logDebug('📤 Sending data to Apps Script', $postData);
    
    // Inisialisasi cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, APPS_SCRIPT_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen(json_encode($postData))
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
    
    // Eksekusi request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    $curlInfo = curl_getinfo($ch);
    curl_close($ch);
    
    logDebug('📥 cURL Response', [
        'httpCode' => $httpCode,
        'error' => $error,
        'response' => substr($response, 0, 500), // Limit response untuk log
        'effective_url' => $curlInfo['url']
    ]);
    
    // ===== FIX: Cek error dengan lebih detail =====
    if ($error) {
        logDebug('❌ cURL Error occurred', $error);
        return [
            'success' => false,
            'error' => 'Koneksi gagal: ' . $error
        ];
    }
    
    // ===== FIX: Handle berbagai HTTP status code =====
    if ($httpCode === 302 || $httpCode === 301) {
        logDebug('⚠️ Redirect detected', ['httpCode' => $httpCode]);
        return [
            'success' => false,
            'error' => 'URL Google Apps Script mengalami redirect. Pastikan menggunakan URL /exec bukan /dev'
        ];
    }
    
    if ($httpCode === 403) {
        logDebug('⚠️ Permission denied', ['httpCode' => $httpCode]);
        return [
            'success' => false,
            'error' => 'Akses ditolak. Pastikan Google Apps Script Web App permission = "Anyone"'
        ];
    }
    
    if ($httpCode !== 200) {
        logDebug('❌ HTTP Error', [
            'httpCode' => $httpCode,
            'response' => $response
        ]);
        return [
            'success' => false,
            'error' => 'HTTP Error: ' . $httpCode . ' - Pastikan Google Apps Script sudah di-deploy dengan benar'
        ];
    }
    
    // ===== FIX: Parse response dengan validasi =====
    $result = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        logDebug('❌ Invalid JSON response', [
            'json_error' => json_last_error_msg(),
            'raw_response' => $response
        ]);
        return [
            'success' => false,
            'error' => 'Response tidak valid dari Google Apps Script',
            'detail' => json_last_error_msg()
        ];
    }
    
    // ===== FIX: Validasi response structure =====
    if (!isset($result['success'])) {
        logDebug('⚠️ Response tanpa status success', $result);
        // Coba detect dari field lain
        if (isset($result['error'])) {
            return [
                'success' => false,
                'error' => $result['error']
            ];
        }
        // Jika tidak ada error, anggap success
        return [
            'success' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $result
        ];
    }
    
    logDebug('✅ Apps Script Response', $result);
    
    return $result;
}

/**
 * Main execution
 */
try {
    logDebug('🚀 Request received', [
        'method' => $_SERVER['REQUEST_METHOD'],
        'remote_addr' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ]);
    
    // Cek method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Method not allowed. Use POST.');
    }
    
    // Ambil data dari request
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    logDebug('📝 Received data', [
        'raw_json_length' => strlen($json),
        'parsed_data' => $data
    ]);
    
    if (!$data) {
        throw new Exception('Invalid JSON data: ' . json_last_error_msg());
    }
    
    // Validasi data - PENTING: rowIndex bisa 0 (data pertama)
    if (!isset($data['rowIndex']) && $data['rowIndex'] !== 0) {
        throw new Exception('Missing field: rowIndex');
    }
    
    if (!isset($data['progressPengadaan']) || empty($data['progressPengadaan'])) {
        throw new Exception('Missing field: progressPengadaan');
    }
    
    $rowIndex = (int)$data['rowIndex'];
    $progressPengadaan = $data['progressPengadaan'];
    $keterangan = isset($data['keterangan']) ? $data['keterangan'] : '';
    $tanggalSelesai = isset($data['tanggalSelesai']) ? $data['tanggalSelesai'] : '';
    
    // Jika status Selesai dan tanggal selesai kosong, set tanggal hari ini
    if ($progressPengadaan === 'Selesai' && empty($tanggalSelesai)) {
        $tanggalSelesai = date('d/m/Y');
    }
    
    logDebug('🔄 Processing update', [
        'rowIndex' => $rowIndex,
        'status' => $progressPengadaan
    ]);
    
    // Update via Apps Script
    $result = updateViaAppsScript($rowIndex, $progressPengadaan, $keterangan, $tanggalSelesai);
    
    // Log hasil
    logDebug('✅ Final result', $result);
    
    // ===== FIX: Set HTTP status code yang tepat =====
    if ($result['success']) {
        http_response_code(200);
    } else {
        http_response_code(400);
    }
    
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    $errorResult = [
        'success' => false,
        'error' => $e->getMessage()
    ];
    
    logDebug('❌ Exception caught', [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
    
    http_response_code(400);
    echo json_encode($errorResult, JSON_UNESCAPED_UNICODE);
}
?>