<?php
/**
 * check_session.php — Validasi session server-side
 * Dipanggil oleh index.html setiap kali halaman dibuka
 * 
 * Return: JSON { valid: bool, user: {...} }
 * Jika session tidak valid → index.html redirect ke login.html
 */

$allowedOrigin = isset($_SERVER['HTTP_HOST'])
    ? $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST']
    : '*';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: ' . $allowedOrigin);
header('Access-Control-Allow-Credentials: true');

ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);
// ini_set('session.cookie_secure', 1); // aktifkan jika HTTPS

session_start();

// Cek apakah session ada dan valid
if (!isset($_SESSION['user']) || !isset($_SESSION['login_time'])) {
    echo json_encode(['valid' => false]);
    exit;
}

// Timeout session: 8 jam idle
$sessionTimeout = 8 * 60 * 60;
if (time() - $_SESSION['login_time'] > $sessionTimeout) {
    session_destroy();
    echo json_encode(['valid' => false, 'reason' => 'Session expired']);
    exit;
}

// Opsional: cek apakah IP berubah (cegah session hijacking)
// Nonaktifkan jika user berada di jaringan yang sering ganti IP (proxy/NAT)
if (isset($_SESSION['ip']) && $_SESSION['ip'] !== ($_SERVER['REMOTE_ADDR'] ?? '')) {
    session_destroy();
    echo json_encode(['valid' => false, 'reason' => 'IP mismatch']);
    exit;
}

// Perbarui waktu aktivitas terakhir
$_SESSION['login_time'] = time();

// Kirim data user (tanpa password)
echo json_encode([
    'valid' => true,
    'user'  => $_SESSION['user'],
]);
?>