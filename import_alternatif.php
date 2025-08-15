<?php
session_start();
include 'config.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Include SimpleXLSX library
require_once 'lib/simplexlsx/src/Shuchkin/SimpleXLSX.php';

// Proses import Excel (.xlsx)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excel_file'])) {
    $file = $_FILES['excel_file'];
    
    // Validasi file
    if ($file['error'] !== UPLOAD_ERR_OK) {
        header("Location: view_input_alternatif.php?message=Error upload file");
        exit;
    }
    
    $fileType = pathinfo($file['name'], PATHINFO_EXTENSION);
    if ($fileType !== 'xlsx') {
        header("Location: view_input_alternatif.php?message=File harus berformat Excel (.xlsx)");
        exit;
    }
    
    try {
        $xlsx = \Shuchkin\SimpleXLSX::parse($file['tmp_name']);
        if (!$xlsx) {
            header("Location: view_input_alternatif.php?message=Gagal membaca file Excel");
            exit;
        }
        
        $rows = $xlsx->rows();
        $success_count = 0;
        $error_count = 0;
        
        // Skip header row (row 0)
        foreach ($rows as $i => $row) {
            if ($i === 0) continue; // skip header
            
            // Pastikan ada cukup kolom
            if (count($row) >= 2) {
                $nama_alternatif = trim($row[1] ?? '');
                
                if (!empty($nama_alternatif)) {
                    // Escape untuk keamanan
                    $nama_alternatif = $conn->real_escape_string($nama_alternatif);
                    
                    // Cek apakah alternatif sudah ada
                    $check = $conn->query("SELECT id FROM alternatif WHERE nama = '$nama_alternatif'");
                    
                    if ($check->num_rows == 0) {
                        // Insert alternatif baru
                        $sql = "INSERT INTO alternatif (nama) VALUES ('$nama_alternatif')";
                        
                        if ($conn->query($sql)) {
                            $success_count++;
                        } else {
                            $error_count++;
                        }
                    } else {
                        $error_count++; // Alternatif sudah ada
                    }
                }
            }
        }
        
        $message = "Import selesai. $success_count alternatif berhasil ditambahkan, $error_count gagal.";
        header("Location: view_input_alternatif.php?message=" . urlencode($message));
        exit;
        
    } catch (Exception $e) {
        header("Location: view_input_alternatif.php?message=Error: " . urlencode($e->getMessage()));
        exit;
    }
}

// Redirect jika bukan POST
header("Location: view_input_alternatif.php");
exit;
?>
