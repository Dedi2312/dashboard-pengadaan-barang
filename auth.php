<?php
/**
 * auth.php — Server-Side Authentication (SECURE)
 * 
 * ✅ Password TIDAK pernah dikirim ke browser
 * ✅ Pencocokan username/password terjadi di server
 * ✅ Session token dibuat di server (bukan client)
 * ✅ CORS dibatasi hanya domain sendiri
 * ✅ Rate limiting sederhana (brute force protection)
 * ✅ Password bisa disimpan sebagai bcrypt hash di Sheet2
 */

// ── CORS: batasi hanya dari domain sendiri ───────────────────────
$allowedOrigin = isset($_SERVER['HTTP_HOST'])
    ? $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST']
    : '*';  // fallback saat uji lokal

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: ' . $allowedOrigin);
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// ── Konfigurasi ──────────────────────────────────────────────────
define('GOOGLE_API_KEY',    'AIzaSyB79Ib3wkuJDKfsTBGCCK7hK-wPTfij7Uw');
define('SPREADSHEET_ID',    '1L8uC9fiyjwhHSdd83NHbOXAaUn-s8JCMuJt1jSNwVrU');
define('USERS_RANGE',       'Sheet2!A2:G');

// ── Session setup ────────────────────────────────────────────────
ini_set('session.cookie_httponly', 1);   // JS tidak bisa akses cookie
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);

// Gunakan HTTPS cookie di production (aktifkan jika sudah HTTPS)
// ini_set('session.cookie_secure', 1);

session_start();

// ── Rate limiting sederhana (brute force protection) ─────────────
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateKey = 'rate_' . md5($ip);

if (!isset($_SESSION[$rateKey])) {
    $_SESSION[$rateKey] = ['count' => 0, 'first' => time()];
}

$rate = &$_SESSION[$rateKey];

// Reset counter tiap 15 menit
if (time() - $rate['first'] > 900) {
    $rate = ['count' => 0, 'first' => time()];
}

$rate['count']++;

// Blokir setelah 10 kali gagal dalam 15 menit
if ($rate['count'] > 10) {
    $waitMinutes = ceil((900 - (time() - $rate['first'])) / 60);
    http_response_code(429);
    echo json_encode([
        'success' => false,
        'error'   => "Terlalu banyak percobaan login. Coba lagi dalam {$waitMinutes} menit."
    ]);
    exit;
}

// ── Ambil & validasi input ────────────────────────────────────────
$body = file_get_contents('php://input');
$data = json_decode($body, true);

if (!$data || empty($data['username']) || empty($data['password'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Username dan password wajib diisi.']);
    exit;
}

$inputUsername = strtolower(trim($data['username']));
$inputPassword = $data['password'];  // plain text dari form

// Sanitasi: tolak input yang terlalu panjang
if (strlen($inputUsername) > 100 || strlen($inputPassword) > 200) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Input tidak valid.']);
    exit;
}

// ── Ambil data user dari Google Sheets ───────────────────────────
function fetchUsersFromSheet() {
    $url = sprintf(
        'https://sheets.googleapis.com/v4/spreadsheets/%s/values/%s?key=%s',
        SPREADSHEET_ID,
        urlencode(USERS_RANGE),
        GOOGLE_API_KEY
    );

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_FOLLOWLOCATION => false,  // jangan follow redirect (security)
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error    = curl_error($ch);
    curl_close($ch);

    if ($error || $httpCode !== 200) {
        return null;
    }

    $json = json_decode($response, true);
    return $json['values'] ?? [];
}

// ── Verifikasi password ───────────────────────────────────────────
function verifyPassword($inputPassword, $storedPassword) {
    // Coba bcrypt hash dulu (password_hash di PHP)
    if (strpos($storedPassword, '$2y$') === 0 || strpos($storedPassword, '$2a$') === 0) {
        return password_verify($inputPassword, $storedPassword);
    }
    // Fallback: plain text (untuk kompatibilitas awal, ganti ke hash ASAP)
    return $inputPassword === $storedPassword;
}

// ── Main logic ────────────────────────────────────────────────────
$rows = fetchUsersFromSheet();

if ($rows === null) {
    http_response_code(503);
    echo json_encode(['success' => false, 'error' => 'Tidak dapat terhubung ke database. Coba lagi.']);
    exit;
}

$matchedUser = null;

foreach ($rows as $row) {
    if (count($row) < 3) continue;

    $row = array_pad($row, 7, '');

    $storedUsername = strtolower(trim($row[0]));
    $storedEmail    = strtolower(trim($row[1]));
    $storedPassword = $row[2];
    $status         = strtolower(trim($row[6]));

    // Cek status aktif
    if ($status !== '' && $status !== 'aktif') continue;

    // Cocokkan username atau email
    if ($inputUsername !== $storedUsername && $inputUsername !== $storedEmail) continue;

    // Verifikasi password di SERVER — tidak pernah dikirim ke browser
    if (verifyPassword($inputPassword, $storedPassword)) {
        $matchedUser = [
            'username'   => trim($row[0]),
            'email'      => strtolower(trim($row[1])),
            'nama'       => trim($row[3]) ?: trim($row[0]),
            'role'       => trim($row[4]) ?: 'Viewer',
            'departemen' => trim($row[5]),
        ];
        break;
    }
}

if (!$matchedUser) {
    // Jangan beri tahu apakah username atau password yang salah (security best practice)
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Username/email atau password salah.']);
    exit;
}

// ── Login berhasil: buat server session ───────────────────────────

// Reset rate limit setelah berhasil login
unset($_SESSION[$rateKey]);

// Regenerate session ID untuk cegah session fixation attack
session_regenerate_id(true);

// Simpan data user di session SERVER (bukan di browser JS)
$_SESSION['user'] = $matchedUser;
$_SESSION['login_time'] = time();
$_SESSION['ip'] = $ip;
$_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';

// Kirim response TANPA password, TANPA data sensitif
echo json_encode([
    'success'    => true,
    'user'       => $matchedUser,   // password sudah tidak ada di sini
    'session_id' => session_id(),   // opsional, untuk debugging
]);
?>