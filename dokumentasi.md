# 📘 Dokumentasi Setup Update Status ke Google Sheets

## 🎯 Overview

Sistem ini memungkinkan Anda untuk **update status pengadaan langsung dari dashboard** dan menyimpannya ke Google Sheets secara real-time.

---

## 🚀 Cara Setup (3 Langkah Mudah)

### **STEP 1: Setup Google Apps Script**

1. **Buka Google Sheets Anda**
   - URL: https://docs.google.com/spreadsheets/d/1L8uC9fiyjwhHSdd83NHbOXAaUn-s8JCMuJt1jSNwVrU

2. **Buka Apps Script Editor**
   - Klik menu: `Extensions` → `Apps Script`
   - Akan terbuka tab baru dengan editor code

3. **Paste Code Apps Script**
   - Hapus semua code yang ada (function myFunction)
   - Copy dan paste code dari file: `google-apps-script.js`
   - Klik **Save** (icon disk atau Ctrl+S)
   - Beri nama project: `Pengadaan Update API`

4. **Deploy sebagai Web App**
   - Klik tombol **Deploy** → **New deployment**
   - Klik icon **⚙️** (gear) di samping "Select type"
   - Pilih: **Web app**
   - Isi konfigurasi:
     * Description: `Pengadaan Update API v1`
     * Execute as: **Me** (email Anda)
     * Who has access: **Anyone**
   - Klik **Deploy**
   - **PENTING**: Copy **Web App URL** yang muncul
     * Format: `https://script.google.com/macros/s/AKfycby.../exec`
     * Simpan URL ini, kita akan pakai di Step 2

5. **Authorize Access**
   - Saat pertama kali deploy, akan muncul popup "Authorization required"
   - Klik **Authorize access**
   - Pilih akun Google Anda
   - Klik **Advanced** → **Go to Pengadaan Update API (unsafe)**
   - Klik **Allow**

---

### **STEP 2: Update File PHP**

1. **Edit file `update_data.php`**
   - Buka file `update_data.php`
   - Cari baris:
     ```php
     define('APPS_SCRIPT_URL', 'https://script.google.com/macros/s/YOUR_SCRIPT_ID/exec');
     ```
   
2. **Ganti dengan URL Web App Anda**
   - Ganti `YOUR_SCRIPT_ID` dengan URL yang Anda copy di Step 1
   - Contoh:
     ```php
     define('APPS_SCRIPT_URL', 'https://script.google.com/macros/s/AKfycbxXXXXXXXXXXXXXXXXX/exec');
     ```

3. **Save file**

---

### **STEP 3: Upload Files ke Server**

1. **Upload 3 file ini ke server Anda:**
   - `index.html` (file dashboard yang sudah diupdate)
   - `get_data.php` (file untuk read data)
   - `update_data.php` (file untuk update data)

2. **Pastikan ketiga file berada di folder yang sama**

3. **Buka `index.html` di browser**

4. **Test Update Status:**
   - Klik tombol **Edit** (icon pensil) di salah satu row
   - Ubah status
   - Klik **Simpan Perubahan**
   - Cek Google Sheets Anda → data harus terupdate!

---

## ✨ Fitur Update Status

### **1. Update dari Dashboard**
- Tombol **Edit** di setiap row untuk quick update
- Modal form yang user-friendly
- Validasi input sebelum submit

### **2. Auto-fill Tanggal Selesai**
- Jika status diubah ke "Selesai"
- Tanggal selesai otomatis terisi dengan tanggal hari ini
- Bisa diubah manual jika perlu

### **3. Sync Real-time ke Google Sheets**
- Data langsung tersimpan ke Google Sheets
- Tidak perlu refresh manual
- Update kolom:
  * **Kolom L**: Progress Pengadaan
  * **Kolom M**: Keterangan
  * **Kolom O**: Tanggal Selesai

### **4. Fallback Mechanism**
- Jika koneksi ke Google Sheets gagal
- Data tetap tersimpan di browser (temporary)
- User tetap bisa lihat perubahan
- Bisa di-sync ulang setelah koneksi normal

---

## 🔧 Troubleshooting

### **Error: "APPS_SCRIPT_URL belum diganti"**
**Solusi:** Pastikan Anda sudah mengganti URL di file `update_data.php` dengan URL Web App yang benar.

---

### **Error: "Authorization required"**
**Solusi:** 
1. Buka Google Apps Script
2. Klik Deploy → Manage deployments
3. Klik Edit → Authorize access lagi

---

### **Error: "Sheet 'Sheet1' tidak ditemukan"**
**Solusi:** 
1. Pastikan nama sheet di Google Sheets adalah **Sheet1**
2. Atau edit code Apps Script, ganti `'Sheet1'` dengan nama sheet Anda

---

### **Data tidak terupdate di Google Sheets**
**Solusi:**
1. Cek Console browser (F12) untuk error message
2. Test URL Apps Script langsung di browser
3. Pastikan sheet tidak sedang diedit oleh user lain
4. Cek apakah Apps Script deployment masih aktif

---

### **Status terupdate di dashboard tapi tidak di Google Sheets**
**Solusi:**
1. Cek file `update_data.php` sudah di-upload
2. Cek APPS_SCRIPT_URL sudah benar
3. Test manual dengan Postman/curl ke URL Apps Script

---

## 📊 Struktur Data yang Diupdate

```
Row di Google Sheets = rowIndex + 2
(karena row 1 adalah header, data mulai dari row 2)

Kolom yang diupdate:
- Kolom L (index 12): Progress Pengadaan
- Kolom M (index 13): Keterangan  
- Kolom O (index 15): Tanggal Selesai (hanya jika status = Selesai)
```

---

## 🔐 Security Notes

1. **Web App Access**: Set ke "Anyone" supaya bisa diakses dari PHP
2. **Data Validation**: Validasi dilakukan di Apps Script
3. **Rate Limiting**: Google Apps Script ada limit 20 requests per second
4. **Logs**: Semua update tercatat di Apps Script execution logs

---

## 📝 Testing

### **Test 1: Manual Test di Apps Script**
```javascript
function testUpdate() {
  var testData = {
    rowIndex: 0,
    progressPengadaan: 'Selesai',
    keterangan: 'Test update dari Apps Script',
    tanggalSelesai: '15/02/2026'
  };
  
  var result = doPost({
    postData: {
      contents: JSON.stringify(testData)
    }
  });
  
  Logger.log(result.getContent());
}
```

Jalankan function `testUpdate()` di Apps Script untuk test.

---

### **Test 2: Test dari Browser Console**
```javascript
fetch('https://your-domain.com/update_data.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    rowIndex: 0,
    progressPengadaan: 'Selesai',
    keterangan: 'Test dari browser',
    tanggalSelesai: '15/02/2026'
  })
})
.then(res => res.json())
.then(data => console.log(data));
```

---

## 🎉 Success Indicators

✅ Update modal terbuka dengan data yang benar
✅ Bisa pilih status dan isi keterangan
✅ Tombol "Simpan Perubahan" tidak error
✅ Muncul alert "Status berhasil diupdate"
✅ Data di tabel dashboard terupdate
✅ Data di Google Sheets terupdate
✅ Statistik di dashboard terupdate

---

## 📞 Support

Jika ada pertanyaan atau masalah:
1. Cek dokumentasi ini lagi
2. Lihat error message di Console browser (F12)
3. Lihat Execution logs di Apps Script
4. Test dengan function `testUpdate()` di Apps Script

---

## 🔄 Update History

- **v1.0** (15/02/2026): Initial release dengan basic update functionality
- Support untuk update Status, Keterangan, dan Tanggal Selesai
- Sync real-time ke Google Sheets via Apps Script

---

**Created by:** Claude Assistant  
**Last Updated:** February 15, 2026