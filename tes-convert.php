<?php
/**
 * Debug Script - Test Google Drive Image Access
 * File: debug_image_access.php
 * 
 * Script ini untuk test apakah gambar dari Google Drive bisa diakses
 */

// Test URL dari contoh user
$testUrl = "https://drive.google.com/file/d/1aiRY3qA-L_rbcO1rm-fHktBAsmwF4TVe/view?usp=sharing";

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Debug - Test Akses Gambar Google Drive</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            padding: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #333;
            margin-bottom: 1rem;
        }
        .test-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #667eea;
        }
        .test-section h3 {
            color: #555;
            margin-bottom: 1rem;
        }
        .url-box {
            background: white;
            padding: 1rem;
            border-radius: 4px;
            border: 1px solid #ddd;
            word-break: break-all;
            font-family: monospace;
            font-size: 0.9rem;
            margin: 0.5rem 0;
        }
        .image-container {
            margin: 1rem 0;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            text-align: center;
        }
        .image-container img {
            max-width: 100%;
            max-height: 400px;
            border: 2px solid #ddd;
            border-radius: 8px;
            margin-top: 0.5rem;
        }
        .status {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            margin: 0.5rem 0;
        }
        .status.success {
            background: #d4edda;
            color: #155724;
        }
        .status.error {
            background: #f8d7da;
            color: #721c24;
        }
        .status.warning {
            background: #fff3cd;
            color: #856404;
        }
        .info-box {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-left: 4px solid #17a2b8;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
        }
        .error-box {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-left: 4px solid #dc3545;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
        }
        code {
            background: #f4f4f4;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            font-family: monospace;
        }
        .checklist {
            list-style: none;
            padding-left: 0;
        }
        .checklist li {
            padding: 0.5rem 0;
            padding-left: 1.5rem;
            position: relative;
        }
        .checklist li:before {
            content: '❌';
            position: absolute;
            left: 0;
        }
        .checklist li.success:before {
            content: '✅';
        }
        .copy-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            margin-left: 0.5rem;
        }
        .copy-btn:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Debug - Test Akses Gambar Google Drive</h1>
";

// Fungsi konversi link
function convertGoogleDriveLink($url) {
    if (empty($url) || $url === '#N/A') {
        return '';
    }
    
    if (strpos($url, 'drive.google.com/uc?') !== false || 
        strpos($url, 'lh3.googleusercontent.com') !== false ||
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
            $fileId = $matches[1];
            return "https://drive.google.com/uc?export=view&id={$fileId}";
        }
    }
    
    return $url;
}

// Extract File ID
preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $testUrl, $matches);
$fileId = isset($matches[1]) ? $matches[1] : 'TIDAK DITEMUKAN';

// Konversi URL
$convertedUrl = convertGoogleDriveLink($testUrl);

echo "
        <div class='test-section'>
            <h3>📋 Informasi URL</h3>
            <p><strong>URL Original:</strong></p>
            <div class='url-box'>{$testUrl}</div>
            
            <p><strong>File ID:</strong></p>
            <div class='url-box'>{$fileId}</div>
            
            <p><strong>URL Setelah Konversi:</strong></p>
            <div class='url-box'>
                {$convertedUrl}
                <button class='copy-btn' onclick='copyToClipboard(\"{$convertedUrl}\")'>📋 Copy</button>
            </div>
        </div>
";

// Test akses ke URL
echo "
        <div class='test-section'>
            <h3>🌐 Test Akses HTTP</h3>
";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $convertedUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_NOBODY, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

if ($error) {
    echo "<div class='error-box'><strong>❌ Error:</strong> {$error}</div>";
} else {
    if ($httpCode == 200) {
        echo "<span class='status success'>✅ HTTP {$httpCode} - OK</span>";
        echo "<p>Content-Type: <code>{$contentType}</code></p>";
        
        if (strpos($contentType, 'image') !== false) {
            echo "<p>✅ Content-Type adalah gambar!</p>";
        } else {
            echo "<div class='error-box'>⚠️ Content-Type bukan gambar! Ini mungkin masalah permission di Google Drive.</div>";
        }
    } else if ($httpCode == 403) {
        echo "<span class='status error'>❌ HTTP {$httpCode} - Forbidden</span>";
        echo "<div class='error-box'>
            <strong>Masalah Permission!</strong>
            <p>File di Google Drive tidak bisa diakses publik. Solusi:</p>
            <ol>
                <li>Buka file di Google Drive</li>
                <li>Klik kanan → <strong>Share</strong></li>
                <li>Ubah dari <code>Restricted</code> ke <code>Anyone with the link</code></li>
                <li>Permission: <code>Viewer</code></li>
                <li>Copy link baru dan paste ke Google Sheet</li>
            </ol>
        </div>";
    } else if ($httpCode == 404) {
        echo "<span class='status error'>❌ HTTP {$httpCode} - Not Found</span>";
        echo "<div class='error-box'>File tidak ditemukan. Pastikan link Google Drive benar.</div>";
    } else {
        echo "<span class='status warning'>⚠️ HTTP {$httpCode}</span>";
    }
}

echo "
        </div>
";

// Test render gambar
echo "
        <div class='test-section'>
            <h3>🖼️ Test Render Gambar</h3>
            <div class='image-container'>
                <p><strong>Preview:</strong></p>
                <img src='{$convertedUrl}' 
                     alt='Test Image' 
                     onload='document.getElementById(\"img-status\").innerHTML = \"<span class=\\\"status success\\\">✅ Gambar berhasil dimuat!</span>\"'
                     onerror='document.getElementById(\"img-status\").innerHTML = \"<span class=\\\"status error\\\">❌ Gambar GAGAL dimuat!</span><div class=\\\"error-box\\\">Gambar tidak bisa di-render. Ini berarti:<ul><li>File bukan gambar</li><li>File tidak public</li><li>Link salah</li></ul></div>\"'>
                <div id='img-status'>
                    <span class='status warning'>⏳ Loading...</span>
                </div>
            </div>
        </div>
";

// Checklist troubleshooting
echo "
        <div class='test-section'>
            <h3>✅ Checklist Troubleshooting</h3>
            <div class='info-box'>
                <p><strong>Jika gambar TIDAK muncul, periksa hal berikut:</strong></p>
                <ul class='checklist'>
                    <li id='check-1'>File di Google Drive bersifat <strong>Public</strong> (Anyone with the link)</li>
                    <li id='check-2'>Permission file adalah <strong>Viewer</strong> (bukan Editor)</li>
                    <li id='check-3'>Format file adalah gambar (JPG, PNG, GIF, WebP)</li>
                    <li id='check-4'>Link yang di-copy adalah link <strong>Share</strong>, bukan link dari address bar</li>
                    <li id='check-5'>Tidak ada firewall atau proxy yang memblokir akses Google Drive</li>
                    <li id='check-6'>Browser tidak memblokir konten dari Google Drive</li>
                </ul>
            </div>
        </div>
";

// Solusi alternatif
echo "
        <div class='test-section'>
            <h3>💡 Solusi Alternatif</h3>
            <div class='info-box'>
                <p><strong>Jika masalah tetap berlanjut:</strong></p>
                <ol>
                    <li><strong>Test manual:</strong> Buka <a href='{$convertedUrl}' target='_blank'>link ini</a> di tab baru. Jika muncul gambar, konversi berhasil.</li>
                    <li><strong>Upload ulang:</strong> Hapus file lama di Google Drive, upload ulang, lalu share lagi.</li>
                    <li><strong>Gunakan Google Photos:</strong> Upload ke Google Photos, lalu ambil direct link.</li>
                    <li><strong>Gunakan hosting gambar:</strong> Upload ke Imgur, ImageBB, atau hosting gambar gratis lainnya.</li>
                </ol>
            </div>
        </div>
";

echo "
    </div>
    
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('✅ URL berhasil di-copy!');
            });
        }
        
        // Auto-check berdasarkan hasil
        setTimeout(function() {
            const img = document.querySelector('.image-container img');
            if (img.complete && img.naturalWidth > 0) {
                document.getElementById('check-3').classList.add('success');
                document.getElementById('check-4').classList.add('success');
            }
        }, 2000);
    </script>
</body>
</html>
";
?>