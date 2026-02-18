# 📸 PANDUAN UPLOAD GAMBAR KE GOOGLE DRIVE

Panduan lengkap cara upload gambar/dokumen ke Google Drive dan mendapatkan link untuk ditampilkan di Dashboard Pengadaan.

---

## 🎯 METODE 1: Upload Manual via Google Drive (Paling Mudah)

### Langkah-langkah:

#### 1️⃣ Upload File ke Google Drive

1. Buka **Google Drive**: https://drive.google.com
2. Buat folder khusus (recommended):
   - Klik **"+ New"** > **"New folder"**
   - Nama: `Dokumen Pengadaan Pegadaian`
   - Masuk ke folder tersebut

3. Upload file:
   - Klik **"+ New"** > **"File upload"**
   - Pilih file gambar/PDF (Nota Dinas atau TOR)
   - Tunggu upload selesai

#### 2️⃣ Ubah Sharing Settings

1. **Klik kanan** pada file yang diupload
2. Pilih **"Share"** atau **"Get link"**
3. Di bagian **"General access"**, klik dropdown
4. Pilih **"Anyone with the link"**
5. Pastikan role adalah **"Viewer"** (bukan Editor)
6. Klik **"Copy link"**

#### 3️⃣ Dapatkan File ID

Link yang dicopy akan berbentuk:
```
https://drive.google.com/file/d/1ABC-XYZ123def456ghi789/view?usp=sharing
```

**File ID** adalah bagian setelah `/d/` dan sebelum `/view`:
```
1ABC-XYZ123def456ghi789
```

#### 4️⃣ Format Link untuk Dashboard

Ada **3 cara** memasukkan link ke Google Sheets:

**Cara 1 - Direct Link (Recommended):**
```
https://drive.google.com/uc?export=view&id=1ABC-XYZ123def456ghi789
```

**Cara 2 - Link Asli (Auto Convert):**
```
https://drive.google.com/file/d/1ABC-XYZ123def456ghi789/view
```
✅ PHP akan otomatis convert ke direct link

**Cara 3 - Link dengan ?usp=sharing (Auto Convert):**
```
https://drive.google.com/file/d/1ABC-XYZ123def456ghi789/view?usp=sharing
```
✅ PHP akan otomatis convert ke direct link

#### 5️⃣ Paste ke Google Sheets

1. Buka Google Sheets data pengadaan
2. Di kolom **"Nota Dinas"** (kolom N) atau **"TOR"** (kolom O)
3. Paste link yang sudah didapat
4. Tekan Enter
5. Refresh dashboard untuk melihat gambar!

---

## 🚀 METODE 2: Upload Bulk via Google Drive Folder

Untuk upload banyak file sekaligus:

### Langkah-langkah:

1. **Buat struktur folder:**
   ```
   Dokumen Pengadaan Pegadaian/
   ├── Nota Dinas/
   │   ├── ND-001-Komputer.jpg
   │   ├── ND-002-Proyektor.jpg
   │   └── ...
   └── TOR/
       ├── TOR-001-Komputer.pdf
       ├── TOR-002-Proyektor.pdf
       └── ...
   ```

2. **Upload semua file** ke folder yang sesuai

3. **Share folder** (bukan file satu-satu):
   - Klik kanan pada folder **"Nota Dinas"**
   - Pilih **"Share"** > **"Anyone with the link"** > **"Viewer"**
   - Ulangi untuk folder **"TOR"**

4. **Get link tiap file:**
   - Klik kanan tiap file > **"Get link"**
   - Copy dan paste ke Google Sheets

---

## 📋 METODE 3: Upload via Google Forms (Otomatis)

Untuk memudahkan user submit dengan upload dokumen:

### Setup Google Forms:

1. **Buat Google Form** terhubung ke Google Sheets:
   - Buka Google Forms: https://forms.google.com
   - Buat form baru
   - Tambahkan pertanyaan sesuai kolom sheet

2. **Tambahkan File Upload Question:**
   - Klik **"+"** untuk tambah pertanyaan
   - Pilih tipe **"File upload"**
   - Set label: "Upload Nota Dinas"
   - Set file types: Images, PDFs
   - Set max file size: 10 MB (atau sesuai kebutuhan)
   - Ulangi untuk "Upload TOR"

3. **Link form ke Google Sheets:**
   - Klik tab **"Responses"**
   - Klik icon Google Sheets
   - Pilih sheet pengadaan Anda
   - Form responses akan otomatis masuk ke sheet

4. **File yang diupload akan:**
   - Tersimpan di Google Drive folder khusus
   - Link otomatis muncul di Google Sheets
   - Format: `https://drive.google.com/open?id=FILE_ID`

---

## 🔧 FORMAT LINK YANG DIDUKUNG

Dashboard secara otomatis mengenali dan konversi format-format ini:

✅ **Format 1 - Sharing Link:**
```
https://drive.google.com/file/d/FILE_ID/view?usp=sharing
```

✅ **Format 2 - Simple Link:**
```
https://drive.google.com/file/d/FILE_ID/view
```

✅ **Format 3 - Open Link:**
```
https://drive.google.com/open?id=FILE_ID
```

✅ **Format 4 - Direct Link (Paling Cepat):**
```
https://drive.google.com/uc?export=view&id=FILE_ID
```

✅ **Format 5 - Docs/Sheets Link:**
```
https://docs.google.com/document/d/FILE_ID/edit
```

❌ **Format yang TIDAK didukung:**
```
https://drive.google.com/drive/folders/FOLDER_ID
(ini folder, bukan file)
```

---

## 🎨 TIPS GAMBAR AGAR TAMPIL BAGUS

### Format File yang Disarankan:

**Untuk Gambar (Nota Dinas, TOR scan):**
- ✅ JPG/JPEG (ukuran kecil, loading cepat)
- ✅ PNG (kualitas bagus)
- ⚠️ WebP (modern, tapi support terbatas)

**Untuk Dokumen:**
- ✅ PDF (untuk dokumen multi-page)
- ⚠️ PDF akan ditampilkan sebagai gambar preview

### Ukuran Optimal:
- **Width**: 800-1200px (lebih dari itu akan lambat)
- **File size**: < 2 MB per file (untuk loading cepat)
- **Aspect ratio**: Bebas (auto-fit di dashboard)

### Tips Scan Dokumen:
1. Scan dengan resolusi **200-300 DPI**
2. Format: **PDF atau JPG**
3. Crop whitespace yang tidak perlu
4. Gunakan tools compress jika file terlalu besar:
   - https://tinypng.com/ (untuk PNG/JPG)
   - https://www.ilovepdf.com/compress_pdf (untuk PDF)

---

## 🛠️ TROUBLESHOOTING GAMBAR

### Gambar tidak muncul / Broken image?

**1. Cek File Sharing Settings:**
- Pastikan file sudah di-share sebagai **"Anyone with the link"**
- Role harus **"Viewer"** (bukan "Restricted")

**2. Cek Link Format:**
- Link harus mengandung File ID yang valid
- Coba akses link di browser incognito
- Jika minta login, berarti sharing belum benar

**3. Test Link Langsung:**
Konversi manual ke direct link:
```
https://drive.google.com/uc?export=view&id=FILE_ID_ANDA
```
Paste di browser, gambar harus langsung muncul

**4. Cek Console Browser:**
- Tekan F12 di dashboard
- Lihat tab "Console" untuk error message
- Cek tab "Network" untuk failed requests

### Gambar loading lambat?

**Solusi:**
1. Compress gambar sebelum upload
2. Gunakan format JPG instead of PNG
3. Resize gambar ke ukuran maksimal 1200px width
4. Pastikan koneksi internet stabil

### "Access denied" / "403 Forbidden"?

**Penyebab:** File belum di-share
**Solusi:**
1. Buka file di Google Drive
2. Klik "Share"
3. Ubah ke "Anyone with the link"
4. Pastikan role "Viewer"
5. Tunggu 1-2 menit untuk propagasi

---

## 📊 CONTOH PENGISIAN DI GOOGLE SHEETS

### Baris Data Lengkap dengan Gambar:

| Kolom | Isi | Keterangan |
|-------|-----|------------|
| A (Timestamp) | 2024-02-10 10:30:00 | Waktu input |
| B (Tanggal Pengajuan) | 10/02/2024 | Format DD/MM/YYYY |
| C (Departemen) | Departemen IT | Nama departemen |
| D (Bagian) | Bagian Infrastruktur | Nama bagian |
| E (Nama Pengadaan) | Pengadaan Server | Nama barang |
| F (Jenis) | Pengadaan Langsung | Jenis |
| G (Nominal) | 150000000 | Angka saja |
| H (Email) | it@pegadaian.co.id | Email PIC |
| I (NIK) | 123456 | NIK |
| J (Nama Pegawai) | Ahmad Fauzi | Nama PIC |
| K (Status) | Proses Pengadaan | Status |
| L (Tgl Update) | 2024-02-12 14:30:00 | Waktu update |
| M (Keterangan) | Sedang proses | Notes |
| **N (Nota Dinas)** | **https://drive.google.com/file/d/1ABC123/view** | **LINK GAMBAR** |
| **O (TOR)** | **https://drive.google.com/file/d/1XYZ789/view** | **LINK GAMBAR** |

---

## 🎯 QUICK CHECKLIST

Sebelum paste link ke Google Sheets:

- [ ] File sudah diupload ke Google Drive
- [ ] File sudah di-share: "Anyone with the link" + "Viewer"
- [ ] Link sudah dicopy (Ctrl+C)
- [ ] Link mengandung File ID yang valid
- [ ] Test link di browser incognito (harus bisa dibuka tanpa login)
- [ ] Paste link ke kolom yang benar (N untuk Nota Dinas, O untuk TOR)
- [ ] Refresh dashboard untuk lihat hasilnya

---

## 💡 TIPS PRO

### 1. Naming Convention File:
```
ND-[Nomor]-[Nama Pengadaan]-[Tanggal].jpg
Contoh: ND-001-Komputer-20240210.jpg

TOR-[Nomor]-[Nama Pengadaan]-[Tanggal].pdf
Contoh: TOR-001-Komputer-20240210.pdf
```

### 2. Struktur Folder Drive:
```
📁 Dokumen Pengadaan Pegadaian/
  📁 2024/
    📁 Februari/
      📁 Nota Dinas/
        📄 ND-001-Komputer-20240210.jpg
      📁 TOR/
        📄 TOR-001-Komputer-20240210.pdf
```

### 3. Batch Get Links:
Untuk get links banyak file sekaligus:
1. Install extension: "Get link for multiple files" (Chrome)
2. Select multiple files di Drive
3. Click extension untuk copy semua links
4. Paste ke Excel/Sheets untuk organize

### 4. Google Apps Script (Advanced):
Buat script untuk auto-generate direct links:
```javascript
function getDirectLink(driveUrl) {
  var fileId = driveUrl.match(/[-\w]{25,}/);
  if (fileId) {
    return 'https://drive.google.com/uc?export=view&id=' + fileId[0];
  }
  return '';
}
```

---

## 🚀 SELESAI!

Sekarang Anda bisa upload gambar ke Google Drive dan menampilkannya di dashboard!

**Langkah selanjutnya:**
1. Upload dokumen ke Google Drive
2. Get sharing link
3. Paste ke Google Sheets
4. Refresh dashboard
5. Gambar muncul! 🎉

---

**Ada pertanyaan?** Cek bagian Troubleshooting atau hubungi tim support.

© 2024 Dashboard Pengadaan Pegadaian | Google Drive Integration
