<?php
/**
 * Input Alternatif Laptop
 * Halaman untuk mengelola data alternatif laptop dalam sistem SPK ELECTRE
 */

// Start session and check admin login
session_start();
require_once 'config.php';

// Redirect to login if not authenticated as admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Initialize variables
$import_export_enabled = true;
$import_message = '';

// Ambil semua kriteria dari database
$kriteria_query = $conn->query("SELECT * FROM kriteria ORDER BY id ASC");
$kriteria_list = [];
while ($row = $kriteria_query->fetch_assoc()) {
    $kriteria_list[] = $row;
}

// --- HANDLE IMPORT CSV ---
if (isset($_POST['import_csv']) && $import_export_enabled) {
    if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === 0) {
        $file_name = $_FILES['csv_file']['tmp_name'];
        $file_extension = strtolower(pathinfo($_FILES['csv_file']['name'], PATHINFO_EXTENSION));
        
        // Check if file is CSV
        if ($file_extension !== 'csv') {
            $_SESSION['message'] = "Hanya file CSV yang didukung.";
            $_SESSION['message_type'] = "error";
        } else {
            $file = fopen($file_name, 'r');
            $count = 0;
            $conn->begin_transaction();
            
            try {
                // Skip header row
                fgetcsv($file);
                
                while (($row = fgetcsv($file)) !== FALSE) {
                    // Skip empty rows
                    if (empty(trim(implode('', $row)))) {
                        continue;
                    }
                    
                    // Map CSV columns sesuai struktur database
                    $nama_produk = trim($row[0] ?? '');
                    $jumlah_core = intval($row[1] ?? 0);
                    $base_clock = floatval($row[2] ?? 0);
                    $max_turbo = floatval($row[3] ?? 0);
                    $tipe_gpu = trim($row[4] ?? '');
                    $memori_gpu = trim($row[5] ?? '');
                    $ukuran_ram = intval($row[6] ?? 0);
                    $tipe_ram = trim($row[7] ?? '');
                    $penyimpanan = trim($row[8] ?? '');
                    $ukuran_layar = floatval($row[9] ?? 0);
                    $resolusi_layar = trim($row[10] ?? '');
                    $jenis_layar = trim($row[11] ?? '');
                    $baterai = trim($row[12] ?? '');
                    $harga = intval(preg_replace('/[^0-9]/', '', $row[13] ?? '0'));
                    
                    if (!empty($nama_produk)) {
                        // Insert into alternatif table
                        $stmt = $conn->prepare("INSERT INTO alternatif (nama_produk, jumlah_core, base_clock, max_turbo, tipe_gpu, memori_gpu, ukuran_ram, tipe_ram, penyimpanan, ukuran_layar, resolusi_layar, jenis_layar, baterai, harga) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("siddssiissdssi", $nama_produk, $jumlah_core, $base_clock, $max_turbo, $tipe_gpu, $memori_gpu, $ukuran_ram, $tipe_ram, $penyimpanan, $ukuran_layar, $resolusi_layar, $jenis_layar, $baterai, $harga);
                        $stmt->execute();
                        
                        $count++;
                    }
                }
                
                $conn->commit();
                fclose($file);
                
                $_SESSION['message'] = "Import berhasil! $count data alternatif telah ditambahkan.";
                $_SESSION['message_type'] = "success";
                header("Location: view_alternatif.php");
                exit;
                
            } catch (Exception $e) {
                $conn->rollback();
                if (isset($file) && is_resource($file)) {
                    fclose($file);
                }
                $_SESSION['message'] = "Gagal import: " . $e->getMessage();
                $_SESSION['message_type'] = "error";
            }
        }
    } else {
        $_SESSION['message'] = "Silakan pilih file CSV yang valid.";
        $_SESSION['message_type'] = "error";
    }
}

// --- HANDLE MANUAL INPUT ---
if (isset($_POST['add_manual'])) {
    $nama_produk = trim($_POST['nama_produk'] ?? '');
    $jumlah_core = intval($_POST['jumlah_core'] ?? 0);
    $base_clock = floatval($_POST['base_clock'] ?? 0);
    $max_turbo = floatval($_POST['max_turbo'] ?? 0);
    $tipe_gpu = trim($_POST['tipe_gpu'] ?? '');
    $memori_gpu = trim($_POST['memori_gpu'] ?? '');
    $ukuran_ram = intval($_POST['ukuran_ram'] ?? 0);
    $tipe_ram = trim($_POST['tipe_ram'] ?? '');
    $penyimpanan = trim($_POST['penyimpanan'] ?? '');
    $ukuran_layar = floatval($_POST['ukuran_layar'] ?? 0);
    $resolusi_layar = trim($_POST['resolusi_layar'] ?? '');
    $jenis_layar = trim($_POST['jenis_layar'] ?? '');
    $baterai = trim($_POST['baterai'] ?? '');
    $harga = intval($_POST['harga'] ?? 0);

    if ($nama_produk) {
        try {
            // Insert alternatif
            $stmt = $conn->prepare("INSERT INTO alternatif (nama_produk, jumlah_core, base_clock, max_turbo, tipe_gpu, memori_gpu, ukuran_ram, tipe_ram, penyimpanan, ukuran_layar, resolusi_layar, jenis_layar, baterai, harga) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("siddssiissdssi", $nama_produk, $jumlah_core, $base_clock, $max_turbo, $tipe_gpu, $memori_gpu, $ukuran_ram, $tipe_ram, $penyimpanan, $ukuran_layar, $resolusi_layar, $jenis_layar, $baterai, $harga);
            $stmt->execute();
            
            $_SESSION['message'] = "Data alternatif '$nama_produk' berhasil ditambahkan!";
            $_SESSION['message_type'] = "success";
            header("Location: view_alternatif.php");
            exit;
        } catch (Exception $e) {
            $_SESSION['message'] = "Gagal menambahkan data: " . $e->getMessage();
            $_SESSION['message_type'] = "error";
        }
    } else {
        $import_message = "Nama produk harus diisi.";
    }
}

// --- HANDLE DOWNLOAD TEMPLATE ---
if (isset($_GET['download_template'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="template_alternatif.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Create header row sesuai struktur database
    $header = [
        'Nama Produk', 'Jumlah Core', 'Base Clock (GHz)', 'Max Turbo (GHz)', 
        'Tipe GPU', 'Memori GPU', 'Ukuran RAM (GB)', 'Tipe RAM', 
        'Penyimpanan', 'Ukuran Layar (inch)', 'Resolusi Layar', 
        'Jenis Layar', 'Baterai', 'Harga (Rp)'
    ];
    fputcsv($output, $header);
    
    // Add sample data row
    $sample = [
        'Contoh Laptop Gaming', '8', '2.8', '4.8', 
        'NVIDIA GTX 1650', '4GB', '16', 'DDR4', 
        '512GB SSD', '15.6', '1920x1080', 
        'IPS', '68Wh', '17399000'
    ];
    fputcsv($output, $sample);
    
    fclose($output);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Alternatif - SPK ELECTRE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-content {
            padding: 2rem 0;
            min-height: 100vh;
        }
        
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .page-header h1 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 0.5rem;
            font-size: 2.5rem;
        }
        
        .page-header p {
            color: #6c757d;
            font-size: 1.1rem;
            margin: 0;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 1.5rem 2rem;
        }
        
        .card-header h5 {
            margin: 0;
            font-weight: 600;
            font-size: 1.3rem;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn {
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }
        
        .btn-success {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.6);
        }
        
        .btn-secondary {
            background: linear-gradient(45deg, #6c757d, #495057);
            border: none;
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.6);
        }
        
        .btn-info {
            background: linear-gradient(45deg, #17a2b8, #138496);
            border: none;
            box-shadow: 0 5px 15px rgba(23, 162, 184, 0.4);
        }
        
        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(23, 162, 184, 0.6);
        }
        
        .alert {
            border: none;
            border-radius: 15px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
        }
        
        .alert-info {
            background: linear-gradient(45deg, #17a2b8, #138496);
            color: white;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1><i class="fas fa-laptop me-3"></i>Input Alternatif Laptop</h1>
                <p>Tambahkan data laptop untuk analisis menggunakan metode ELECTRE</p>
            </div>

           <!-- Alert Messages -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?= $_SESSION['message_type'] == 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
        <i class="fas fa-<?= $_SESSION['message_type'] == 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
        <?= $_SESSION['message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php unset($_SESSION['message'], $_SESSION['message_type']); endif; ?>
