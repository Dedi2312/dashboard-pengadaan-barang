# 🎯 Panduan Deploy Google Apps Script - Step by Step

## Anda Sedang di Halaman Ini ✅

Tampilan yang Anda lihat sudah benar! Sekarang ikuti langkah berikut:

---

## 📋 LANGKAH-LANGKAH DEPLOYMENT:

### **STEP 1: Klik Icon Gear (⚙️)**
Di halaman "Deployment baru" yang Anda lihat:
1. **Klik icon ⚙️ (gear/roda gigi)** di sebelah tulisan "Pilih jenis"
2. Akan muncul dropdown menu

---

### **STEP 2: Pilih "Web app"**
Dari dropdown yang muncul:
1. **Pilih: "Web app"** (Aplikasi web)
2. Tampilan akan berubah menunjukkan konfigurasi Web app

---

### **STEP 3: Isi Konfigurasi**
Setelah pilih "Web app", akan muncul form konfigurasi:

**a) Deskripsi (opsional):**
   - Isi: `Pengadaan Update API v1`
   - Atau biarkan kosong

**b) Execute as (Jalankan sebagai):**
   - **PILIH: Me** (email@anda.com)
   - PENTING: Harus "Me", bukan "User accessing the web app"

**c) Who has access (Siapa yang memiliki akses):**
   - **PILIH: Anyone** (Siapa saja)
   - PENTING: Harus "Anyone" agar bisa diakses dari PHP

---

### **STEP 4: Klik "Deploy"**
1. Klik tombol **"Terapkan"** atau **"Deploy"** di kanan bawah
2. Tunggu beberapa detik

---

### **STEP 5: Authorization (Pertama Kali)**
Jika ini deployment pertama kali, akan muncul popup:

**"Authorization required"**
1. Klik **"Authorize access"** (Beri otorisasi akses)
2. Pilih akun Google Anda
3. Akan muncul warning: **"Google hasn't verified this app"**
4. Klik **"Advanced"** (Lanjutan)
5. Klik **"Go to [Nama Project] (unsafe)"**
6. Review permissions, klik **"Allow"** (Izinkan)

---

### **STEP 6: Copy Web App URL**
Setelah deployment berhasil, akan muncul popup dengan informasi:

**"Deployment berhasil dibuat"**

Di popup tersebut ada:
- **Web app URL**: `https://script.google.com/macros/s/AKfycby...../exec`

**PENTING:** 
- **COPY URL INI!** 
- Anda akan memerlukan URL ini untuk file `update_data.php`
- Simpan di notepad atau tempat aman

Format URL:
```
https://script.google.com/macros/s/AKfycbyXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX/exec
```

---

### **STEP 7: Test URL**
Test apakah URL berfungsi:
1. Buka tab browser baru
2. Paste URL Web App
3. Tekan Enter
4. Harus muncul response JSON:
   ```json
   {
     "status": "ok",
     "message": "Pengadaan Update API is running"
   }
   ```
5. ✅ Jika muncul JSON tersebut = BERHASIL!

---

## 🔄 RINGKASAN KONFIGURASI:

```
┌─────────────────────────────────────┐
│  Deployment Configuration           │
├─────────────────────────────────────┤
│  Type: Web app                      │
│  Description: Pengadaan Update API  │
│  Execute as: Me                     │
│  Who has access: Anyone             │
└─────────────────────────────────────┘
```

---

## ❓ TROUBLESHOOTING:

### **Tidak muncul opsi "Web app"?**
- Pastikan Anda sudah save script terlebih dahulu
- Klik icon Save (disk) atau Ctrl+S
- Coba refresh halaman Apps Script

### **Error "Script function not found"?**
- Pastikan ada function `doPost()` dan `doGet()` di script
- Copy paste ulang code dari file `google-apps-script.js`

### **Error saat authorize?**
- Normal untuk pertama kali
- Ikuti langkah authorization di atas
- Pilih "Advanced" → "Go to ... (unsafe)" → "Allow"

### **URL tidak berfungsi saat ditest?**
- Tunggu 1-2 menit setelah deploy
- Coba akses ulang
- Pastikan deploy status = "Active"

---

## 📸 VISUAL GUIDE:

**Tampilan Saat Ini (yang Anda lihat):**
```
┌────────────────────────────────────────┐
│ Deployment baru                        │
├────────────────────────────────────────┤
│ Pilih jenis        ⚙️  │ Konfigurasi  │
│                                        │
│        [Icon Gear]                     │
│   Pilih jenis deployment               │
│                                        │
│              Batal      Terapkan       │
└────────────────────────────────────────┘
        👆 KLIK ICON INI
```

**Setelah Klik Gear Icon:**
```
┌────────────────────────────────────────┐
│ Pilih jenis: [Web app ▼]              │
│                                        │
│ Deskripsi: ________________            │
│                                        │
│ Execute as: [Me ▼]                     │
│                                        │
│ Who has access: [Anyone ▼]             │
│                                        │
│              Batal      Deploy         │
└────────────────────────────────────────┘
```

---

## ✅ CHECKLIST:

Sebelum klik Deploy, pastikan:
- [ ] Script sudah di-save
- [ ] Pilih type: **Web app**
- [ ] Execute as: **Me**
- [ ] Who has access: **Anyone**
- [ ] Siap untuk authorize (jika pertama kali)

---

## 🎯 LANGKAH SELANJUTNYA:

Setelah dapat Web App URL:
1. ✅ Copy URL
2. ✅ Buka file `update_data.php`
3. ✅ Ganti `YOUR_SCRIPT_ID` dengan URL tersebut
4. ✅ Upload ke server
5. ✅ Test update status di dashboard!

---

## 💡 TIPS:

- **Save URL dengan aman** - Anda akan memerlukan ini
- **Test URL** sebelum lanjut ke step berikutnya
- **Jangan share URL ke publik** - ini adalah endpoint API Anda
- **Jika perlu update script** - Deploy ulang dengan version baru

---

**Sekarang klik icon ⚙️ (gear) dan ikuti langkah-langkahnya!** 🚀
