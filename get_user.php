<?php
/**
 * Ambil Data User dari Google Sheets Sheet2
 * File: get_users.php
 *
 * Struktur Sheet2 (baris 1 = header):
 * A: Username
 * B: Email
 * C: Password       ← Simpan plain text atau hash (bcrypt direkomendasikan)
 * D: Nama Lengkap
 * E: Role           (Administrator / Staff / Viewer)
 * F: Departemen
 * G: Status         (Aktif / Nonaktif)
 *
 * CATATAN KEAMANAN:
 * - Sebaiknya gunakan bcrypt untuk password di Sheet2.
 *   Contoh: gunakan fungsi =TO_TEXT(hashnya) atau simpan hash manual.
 * - File ini hanya boleh diakses dari server, BUKAN diekspos langsung ke publik.
 * - Pertimbangkan menambahkan IP whitelist atau htaccess protection.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// ============================================================
// KONFIGURASI - Sama dengan get_data.php
// ============================================================
define('GOOGLE_API_KEY',   'AIzaSyB79Ib3wkuJDKfsTBGCCK7hK-wPTfij7Uw');
define('SPREADSHEET_ID',   '1L8uC9fiyjwhHSdd83NHbOXAaUn-s8JCMuJt1jSNwVrU');

// Sheet2: mulai baris 2 (A2:G), kolom A-G = 7 kolom
define('USERS_SHEET_RANGE', 'Sheet2!A2:G');

/**
 * Ambil raw data dari Google Sheets via Sheets API v4
 */
function getUsersFromGoogleSheets() {
    $apiKey       = GOOGLE_API_KEY;
    $spreadsheetId = SPREADSHEET_ID;
    $range        = USERS_SHEET_RANGE;

    $url = "https://sheets.googleapis.com/v4/spreadsheets/{$spreadsheetId}/values/{$range}?key={$apiKey}";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,            $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT,        20);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error    = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['success' => false, 'error' => 'cURL Error: ' . $error];
    }

    if ($httpCode !== 200) {
        return ['success' => false, 'error' => 'HTTP Error: ' . $httpCode];
    }

    $data = json_decode($response, true);

    if (!isset($data['values'])) {
        // Sheet2 mungkin kosong / belum dibuat
        return ['success' => true, 'data' => []];
    }

    return ['success' => true, 'data' => $data['values']];
}

/**
 * Format raw rows menjadi array user yang bersih
 *
 * Kolom mapping:
 * [0] Username
 * [1] Email
 * [2] Password (plain atau bcrypt hash)
 * [3] Nama Lengkap
 * [4] Role
 * [5] Departemen
 * [6] Status (Aktif / Nonaktif)
 */
function formatUsers($rawRows) {
    $users = [];

    foreach ($rawRows as $row) {
        // Abaikan baris yang tidak punya minimal username + password
        if (empty($row) || count($row) < 3) {
            continue;
        }

        $row = array_pad($row, 7, '');

        $status = strtolower(trim($row[6]));

        // Hanya izinkan user dengan status Aktif (atau kosong = default aktif)
        if ($status !== '' && $status !== 'aktif') {
            continue;
        }

        $users[] = [
            'username'   => trim($row[0]),
            'email'      => strtolower(trim($row[1])),
            'password'   => $row[2],          // Dikirim ke client untuk dicocokkan
            'nama'       => trim($row[3]),
            'role'       => trim($row[4]) ?: 'Viewer',
            'departemen' => trim($row[5]),
            'status'     => 'aktif',
        ];
    }

    return $users;
}

// ============================================================
// MAIN
// ============================================================
try {
    $result = getUsersFromGoogleSheets();

    if (!$result['success']) {
        echo json_encode([
            'success' => false,
            'error'   => $result['error'],
            'data'    => [],
        ]);
        exit;
    }

    $users = formatUsers($result['data']);

    // PENTING: Jangan kirim password ke client dalam produksi!
    // Untuk saat ini, password dikirim agar bisa dicocokkan di sisi client (login.html).
    // Jika ingin lebih aman, pindahkan pencocokan password ke sini (server-side)
    // dan ubah endpoint ini menjadi POST endpoint yang menerima username+password.

    echo json_encode([
        'success' => true,
        'data'    => $users,
        'total'   => count($users),
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error'   => $e->getMessage(),
        'data'    => [],
    ]);
}
?>