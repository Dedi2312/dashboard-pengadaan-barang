# 🚀 QUICK START GUIDE - 5 Menit Setup!

Panduan cepat untuk menjalankan Dashboard Pengadaan Pegadaian dengan Google Sheets API.

---

## ⚡ LANGKAH CEPAT (5 Menit!)

### 1️⃣ Setup Google Sheets (2 menit)

1. **Buat Google Sheets baru**: https://sheets.google.com
2. **Copy template**: Import file `template_data_pengadaan.csv` 
   - File > Import > Upload > Select file
3. **Share sheet**: 
   - Klik "Share" > "Anyone with the link" > Akses: Viewer
4. **Catat Spreadsheet ID** dari URL:
   ```
   https://docs.google.com/spreadsheets/d/[INI_SPREADSHEET_ID]/edit
   ```

### 2️⃣ Setup Google API (2 menit)

1. **Buka**: https://console.cloud.google.com
2. **Buat project baru**: "Pegadaian Dashboard"
3. **Enable API**: APIs & Services > Library > Cari "Google Sheets API" > Enable
4. **Buat API Key**: APIs & Services > Credentials > "+ CREATE CREDENTIALS" > API key
5. **Copy API Key** yang muncul

### 3️⃣ Konfigurasi File (1 menit)

Edit file `get_data.php`, ganti baris 11-13:

```php
define('GOOGLE_API_KEY', 'PASTE_API_KEY_ANDA_DISINI');
define('SPREADSHEET_ID', 'PASTE_SPREADSHEET_ID_ANDA_DISINI');
define('RANGE', 'Sheet1!A2:O');
```

### 4️⃣ Upload & Test

**Localhost (XAMPP/WAMP):**
```bash
# Copy folder ke:
C:\xampp\htdocs\dashboard-pengadaan\

# Buka browser:
http://localhost/dashboard-pengadaan/
```

**Hosting Online:**
1. Upload semua file via FTP/cPanel
2. Akses: `http://yourdomain.com/dashboard-pengadaan/`

### 5️⃣ Test API

Buka di browser:
```
http://localhost/dashboard-pengadaan/get_data.php
```

✅ **Sukses** jika muncul JSON seperti:
```json
{
  "success": true,
  "data": [...],
  "total": 7
}
```

❌ **Error?** Lihat bagian Troubleshooting di `README_SETUP.md`

---

## 📁 STRUKTUR FILE

```
dashboard-pengadaan/
│
├── index.html                      # Dashboard utama
├── get_data.php                    # API endpoint (EDIT FILE INI!)
├── drive-link-converter.html       # Tool converter Google Drive links
├── template_data_pengadaan.csv     # Template import Google Sheets
├── README_SETUP.md                 # Panduan lengkap
├── PANDUAN_UPLOAD_GAMBAR.md        # Panduan upload gambar Google Drive
├── QUICK_START.md                  # File ini
├── .htaccess                       # Config Apache (opsional)
├── .gitignore                      # Git ignore
└── config.example.php              # Template config (untuk advanced)
```

---

## 🎯 YANG PERLU DIEDIT

Hanya **1 file** yang perlu diedit:

### ✏️ `get_data.php` (Baris 11-13)

**SEBELUM:**
```php
define('GOOGLE_API_KEY', 'YOUR_API_KEY_HERE');
define('SPREADSHEET_ID', 'YOUR_SPREADSHEET_ID_HERE');
define('RANGE', 'Sheet1!A2:O');
```

**SESUDAH:**
```php
define('GOOGLE_API_KEY', 'AIzaSyABC123def456GHI789jkl012MNO345pqr');
define('SPREADSHEET_ID', '1ABC-DEF123xyz456');
define('RANGE', 'Sheet1!A2:O');
```

---

## ✅ CHECKLIST SETUP

- [ ] Google Sheets sudah dibuat
- [ ] Google Sheets sudah di-share (Anyone with link - Viewer)
- [ ] Spreadsheet ID sudah dicatat
- [ ] Project Google Cloud sudah dibuat
- [ ] Google Sheets API sudah di-enable
- [ ] API Key sudah dibuat dan dicopy
- [ ] File `get_data.php` sudah diedit (API Key & Spreadsheet ID)
- [ ] File sudah diupload ke server/localhost
- [ ] Test `get_data.php` menampilkan JSON
- [ ] Dashboard `index.html` bisa diakses dan menampilkan data

---

## 🐛 TROUBLESHOOTING CEPAT

### Data tidak muncul?
1. Cek console browser (F12)
2. Akses langsung `get_data.php` di browser
3. Pastikan Google Sheets sudah public (Anyone with link)

### Error "API key not valid"?
1. Tunggu 5-10 menit setelah membuat API Key
2. Pastikan Google Sheets API sudah di-enable
3. Cek API Key tidak ada spasi atau karakter tambahan

### Error "Spreadsheet not found"?
1. Cek Spreadsheet ID benar (dari URL)
2. Pastikan sheet sudah di-share
3. Coba akses sheet di browser incognito

---

## 📞 BUTUH BANTUAN?

Baca panduan lengkap di: `README_SETUP.md`

---

## 🎉 SELESAI!

Dashboard siap digunakan! 

**Tips Selanjutnya:**
- Tambah data di Google Sheets
- Klik "Refresh" di dashboard untuk update
- Export data ke PDF/Excel
- Customize tampilan sesuai kebutuhan

---

**Good Luck! 🚀**

---

## 📸 BONUS: Upload Gambar dari Google Drive

Dashboard ini mendukung gambar langsung dari Google Drive!

### Cara Cepat:

1. **Upload gambar/PDF ke Google Drive**
2. **Klik kanan** > "Get link" > "Anyone with link"
3. **Copy link** (contoh: `https://drive.google.com/file/d/1ABC123xyz/view`)
4. **Paste di Google Sheets** (kolom Nota Dinas atau TOR)
5. **Refresh dashboard** - Gambar otomatis muncul!

### Tool Converter:

Gunakan file **`drive-link-converter.html`** untuk convert banyak link sekaligus:
- Buka file di browser
- Paste semua link Google Drive
- Klik "Convert Links"
- Copy hasil dan paste ke Google Sheets

### Format Link yang Didukung:

✅ `https://drive.google.com/file/d/FILE_ID/view`
✅ `https://drive.google.com/file/d/FILE_ID/view?usp=sharing`
✅ `https://drive.google.com/open?id=FILE_ID`
✅ `https://drive.google.com/uc?export=view&id=FILE_ID`

📖 **Panduan lengkap:** Lihat `PANDUAN_UPLOAD_GAMBAR.md`

---

**Selamat mencoba! 🎉**
