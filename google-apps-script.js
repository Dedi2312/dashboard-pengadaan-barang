/**
 * Google Apps Script - Middleware untuk Update Data (FIXED)
 * File: Code.gs (Deploy sebagai Web App di Google Apps Script)
 * 
 * CARA SETUP:
 * 1. Buka Google Sheets Anda
 * 2. Klik Extensions > Apps Script
 * 3. Paste code ini (REPLACE code lama)
 * 4. Save (Ctrl+S)
 * 5. Jika sudah pernah deploy, klik "Deploy" > "Manage deployments"
 * 6. Klik "Edit" (icon pensil) > "Version: New version" > "Deploy"
 * 7. Jika belum pernah deploy, ikuti panduan di PANDUAN_DEPLOYMENT_GOOGLE_SHEET.md
 */

function doGet(e) {
  return ContentService.createTextOutput(JSON.stringify({
    'status': 'ok',
    'message': 'Pengadaan Update API is running',
    'version': '1.0.2'
  })).setMimeType(ContentService.MimeType.JSON);
}

function doPost(e) {
  try {
    // Parse request body
    var data = JSON.parse(e.postData.contents);
    
    // Validasi data - FIXED: gunakan typeof untuk cek rowIndex karena 0 adalah valid value
    if (typeof data.rowIndex === 'undefined' || data.rowIndex === null || !data.progressPengadaan) {
      return ContentService.createTextOutput(JSON.stringify({
        'success': false,
        'error': 'Missing required fields: rowIndex, progressPengadaan',
        'received': {
          'rowIndex': data.rowIndex,
          'progressPengadaan': data.progressPengadaan
        }
      })).setMimeType(ContentService.MimeType.JSON);
    }
    
    // Buka spreadsheet
    var spreadsheet = SpreadsheetApp.getActiveSpreadsheet();
    var sheet = spreadsheet.getSheetByName('Sheet1');
    
    if (!sheet) {
      return ContentService.createTextOutput(JSON.stringify({
        'success': false,
        'error': 'Sheet "Sheet1" tidak ditemukan'
      })).setMimeType(ContentService.MimeType.JSON);
    }
    
    // Hitung row number (row 2 adalah data pertama, karena row 1 adalah header)
    var sheetRow = parseInt(data.rowIndex) + 2;
    
    // Validasi sheetRow
    if (sheetRow < 2 || isNaN(sheetRow)) {
      return ContentService.createTextOutput(JSON.stringify({
        'success': false,
        'error': 'Invalid rowIndex: ' + data.rowIndex,
        'sheetRow': sheetRow
      })).setMimeType(ContentService.MimeType.JSON);
    }
    
    // Update kolom-kolom yang diperlukan
    // Kolom L (12) = Progress Pengadaan
    // Kolom M (13) = Keterangan
    // Kolom O (15) = Tanggal Selesai
    
    var progressPengadaan = data.progressPengadaan || '';
    var keterangan = data.keterangan || '';
    var tanggalSelesai = data.tanggalSelesai || '';
    
    // Update Progress Pengadaan (Kolom L)
    sheet.getRange(sheetRow, 12).setValue(progressPengadaan);
    
    // Update Keterangan (Kolom M)
    sheet.getRange(sheetRow, 13).setValue(keterangan);
    
    // Update Tanggal Selesai (Kolom O) - hanya jika status Selesai
    if (progressPengadaan === 'Selesai' && tanggalSelesai) {
      sheet.getRange(sheetRow, 15).setValue(tanggalSelesai);
    }
    
    // Log activity
    Logger.log('Updated row ' + sheetRow + ' with status: ' + progressPengadaan);
    
    return ContentService.createTextOutput(JSON.stringify({
      'success': true,
      'message': 'Data berhasil diupdate',
      'rowIndex': data.rowIndex,
      'sheetRow': sheetRow,
      'progressPengadaan': progressPengadaan,
      'keterangan': keterangan,
      'tanggalSelesai': tanggalSelesai,
      'timestamp': new Date().toISOString()
    })).setMimeType(ContentService.MimeType.JSON);
    
  } catch (error) {
    // Log error untuk debugging
    Logger.log('Error in doPost: ' + error.toString());
    Logger.log('Stack: ' + error.stack);
    
    return ContentService.createTextOutput(JSON.stringify({
      'success': false,
      'error': error.toString(),
      'stack': error.stack
    })).setMimeType(ContentService.MimeType.JSON);
  }
}

/**
 * Fungsi helper untuk mendapatkan semua data (optional)
 */
function getAllData() {
  var spreadsheet = SpreadsheetApp.getActiveSpreadsheet();
  var sheet = spreadsheet.getSheetByName('Sheet1');
  var data = sheet.getDataRange().getValues();
  return data;
}

/**
 * Fungsi untuk test API
 */
function testUpdate() {
  // Test dengan rowIndex = 0 (data pertama)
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

/**
 * Fungsi untuk test dengan berbagai rowIndex
 */
function testMultipleRows() {
  var testCases = [
    { rowIndex: 0, progressPengadaan: 'Selesai', keterangan: 'Test row 0' },
    { rowIndex: 1, progressPengadaan: 'Proses Pengadaan', keterangan: 'Test row 1' },
    { rowIndex: 2, progressPengadaan: 'Ditolak', keterangan: 'Test row 2' }
  ];
  
  for (var i = 0; i < testCases.length; i++) {
    var result = doPost({
      postData: {
        contents: JSON.stringify(testCases[i])
      }
    });
    Logger.log('Test case ' + i + ': ' + result.getContent());
  }
}