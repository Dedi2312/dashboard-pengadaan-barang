<?php
/**
 * Google Sheets API Integration for Pengadaan Dashboard
 * File: get_data.php
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Konfigurasi Google Sheets API
define('GOOGLE_API_KEY', 'AIzaSyB79Ib3wkuJDKfsTBGCCK7hK-wPTfij7Uw');
define('SPREADSHEET_ID', '1L8uC9fiyjwhHSdd83NHbOXAaUn-s8JCMuJt1jSNwVrU');
define('RANGE', 'Sheet1!A2:O'); // Sesuaikan dengan kolom yang ada (A-O = 15 kolom)

/**
 * Fungsi untuk mengambil data dari Google Sheets
 */
function getGoogleSheetsData() {
    $apiKey = GOOGLE_API_KEY;
    $spreadsheetId = SPREADSHEET_ID;
    $range = RANGE;
    
    $url = "https://sheets.googleapis.com/v4/spreadsheets/{$spreadsheetId}/values/{$range}?key={$apiKey}";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return [
            'success' => false,
            'error' => 'cURL Error: ' . $error
        ];
    }
    
    if ($httpCode !== 200) {
        return [
            'success' => false,
            'error' => 'HTTP Error: ' . $httpCode,
            'response' => $response
        ];
    }
    
    $data = json_decode($response, true);
    
    if (!isset($data['values'])) {
        return [
            'success' => false,
            'error' => 'No data found in spreadsheet'
        ];
    }
    
    return [
        'success' => true,
        'data' => $data['values']
    ];
}

/**
 * Fungsi untuk konversi Google Drive link ke direct image link
 */
function convertGoogleDriveLink($url) {
    if (empty($url) || $url === '#N/A') {
        return '';
    }
    
    // Jika sudah dalam format direct link, return as is
    if (strpos($url, 'drive.google.com/uc?') !== false || 
        strpos($url, 'lh3.googleusercontent.com') !== false ||
        strpos($url, 'googleusercontent.com') !== false) {
        return $url;
    }
    
    // Pattern untuk extract File ID dari berbagai format Google Drive URL
    $patterns = [
        '/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)\/view/',          // Format: /file/d/ID/view
        '/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)\?/',              // Format: /file/d/ID?usp=...
        '/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/',                // Format: /file/d/ID
        '/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/',                // Format: /open?id=ID
        '/docs\.google\.com\/[a-z]+\/d\/([a-zA-Z0-9_-]+)/',               // Format: /docs/.../d/ID
    ];
    
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $url, $matches)) {
            $fileId = $matches[1];
            $convertedUrl = "https://drive.google.com/uc?export=view&id={$fileId}";
            
            // Log untuk debugging
            error_log("Google Drive Link Conversion: {$url} -> {$convertedUrl}");
            
            return $convertedUrl;
        }
    }
    
    // Jika tidak match pattern manapun, log dan return original
    error_log("Google Drive Link NOT CONVERTED: {$url}");
    return $url;
}

/**
 * Fungsi untuk parse tanggal dari format Google Sheets timestamp
 */
function parseTanggal($timestamp) {
    if (empty($timestamp)) {
        return '';
    }
    
    // Format: 07/01/2026 14:58:14
    $parts = explode(' ', $timestamp);
    if (count($parts) >= 1) {
        return $parts[0]; // Ambil bagian tanggal saja
    }
    
    return $timestamp;
}

/**
 * Fungsi untuk memformat data dari Google Sheets
 * Struktur kolom sesuai dengan Sheet:
 * A: Timestamp
 * B: Email Address
 * C: Unit Departemen User
 * D: Unit Bagian User
 * E: Jenis Pengadaan
 * F: Nama Pengadaan
 * G: Nominal
 * H: Nota Dinas Usulan pengadaan & Penggunaan Anggaran (URL)
 * I: TOR (URL)
 * J: NIK
 * K: Nama Pegawai
 * L: Progress Pengadaan
 * M: Keterangan
 * N: Tanggal Pengajuan
 * O: Tanggal Selesai
 */
function formatDataPengadaan($rawData) {
    $formatted = [];
    
    foreach ($rawData as $index => $row) {
        // Skip baris yang kosong
        if (empty($row) || count($row) < 6) {
            continue;
        }
        
        // Pastikan row memiliki cukup kolom
        $row = array_pad($row, 15, '');
        
        // Simpan link original dan konversi Google Drive links untuk dokumen
        $notaDinasOriginal = $row[7];
        $torOriginal = $row[8];
        $notaDinasUrl = convertGoogleDriveLink($row[7]);
        $torUrl = convertGoogleDriveLink($row[8]);
        
        // Parse nominal (hapus karakter non-numerik)
        $nominal = isset($row[6]) ? (int)preg_replace('/[^0-9]/', '', $row[6]) : 0;
        
        // Tanggal pengajuan - ambil dari kolom Timestamp atau Tanggal Pengajuan
        $tanggalPengajuan = !empty($row[13]) ? parseTanggal($row[13]) : parseTanggal($row[0]);
        
        $item = [
            'Timestamp' => $row[0],
            'Email Address' => $row[1],
            'Unit Departemen User' => $row[2],
            'Unit Bagian User' => $row[3],
            'Jenis Pengadaan' => $row[4],
            'Nama Pengadaan' => $row[5],
            'Nominal' => $nominal,
            'Nota Dinas' => $notaDinasUrl,
            'Nota Dinas Original' => $notaDinasOriginal,
            'TOR' => $torUrl,
            'TOR Original' => $torOriginal,
            'NIK' => ($row[9] === '#N/A' || empty($row[9])) ? '' : $row[9],
            'Nama Pegawai' => ($row[10] === '#N/A' || empty($row[10])) ? '' : $row[10],
            'Progress Pengadaan' => !empty($row[11]) ? $row[11] : 'Pending',
            'Keterangan' => $row[12],
            'Tanggal Pengajuan' => $tanggalPengajuan,
            'Tanggal Selesai' => $row[14],
            'Tanggal Update Status' => '' // Akan diisi ketika status diupdate
        ];
        
        $formatted[] = $item;
    }
    
    return $formatted;
}

/**
 * Main execution
 */
try {
    $result = getGoogleSheetsData();
    
    if (!$result['success']) {
        echo json_encode([
            'success' => false,
            'error' => $result['error'],
            'data' => []
        ]);
        exit;
    }
    
    $formattedData = formatDataPengadaan($result['data']);
    
    echo json_encode([
        'success' => true,
        'data' => $formattedData,
        'total' => count($formattedData),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'data' => []
    ]);
}
?>