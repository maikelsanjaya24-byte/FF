<?php
/**
 * Daftar Alternatif Laptop
 * Halaman untuk menampilkan dan mengelola daftar alternatif laptop dalam sistem SPK ELECTRE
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
$import_export_enabled = false;
$import_message = '';

// Check if SimpleXLSX library is available
$simpleXLSXPath = __DIR__ . '/lib/simplexlsx/src/Shuchkin/SimpleXLSX.php';
$simpleXLSXGenPath = __DIR__ . '/lib/simplexlsx/src/Shuchkin/SimpleXLSXGen.php';

if (file_exists($simpleXLSXPath) && file_exists($simpleXLSXGenPath)) {
    require_once $simpleXLSXPath;
    require_once $simpleXLSXGenPath;
    $import_export_enabled = true;
}

// --- HANDLE EXPORT EXCEL ---
if (isset($_GET['export_excel']) && $import_export_enabled) {
    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header("Content-Disposition: attachment; filename=alternatif_export_" . date('Ymd_His') . ".xlsx");
    $result = $conn->query("SELECT nama_produk, jumlah_core, base_clock, max_turbo, tipe_gpu, memori_gpu, ukuran_ram, tipe_ram, penyimpanan, ukuran_layar, resolusi_layar, jenis_layar, baterai, harga FROM alternatif ORDER BY id ASC");
    $data = [];
    $data[] = ['Nama Produk', 'Jumlah Core', 'Base Clock Speed', 'Max Turbo Speed', 'Tipe GPU', 'Memori GPU', 'Ukuran RAM', 'Tipe RAM', 'Penyimpanan', 'Ukuran Layar', 'Resolusi Layar', 'Jenis Layar', 'Baterai', 'Harga'];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            $row['nama_produk'],
            $row['jumlah_core'],
            $row['base_clock'],
            $row['max_turbo'],
            $row['tipe_gpu'],
            $row['memori_gpu'],
            $row['ukuran_ram'],
            $row['tipe_ram'],
            $row['penyimpanan'],
            $row['ukuran_layar'],
            $row['resolusi_layar'],
            $row['jenis_layar'],
            $row['baterai'],
            number_format($row['harga'], 0, ',', '.')
        ];
    }
    \Shuchkin\SimpleXLSXGen::fromArray($data)->downloadAs('alternatif_export.xlsx');
    exit;
}

// --- HANDLE DELETE ALTERNATIF ---
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM alternatif WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = "Data alternatif berhasil dihapus.";
    } else {
        $error = "Gagal menghapus data alternatif.";
    }
}

// --- HANDLE DELETE ALL ---
if (isset($_POST['delete_all'])) {
    if ($conn->query("DELETE FROM alternatif")) {
        $success = "Semua data alternatif berhasil dihapus.";
    } else {
        $error = "Gagal menghapus semua data alternatif.";
    }
}

$error = '';
$success = '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alternatif - SPK ELECTRE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        
        .container-fluid {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0;
        }
        
        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            animation: slideIn 0.6s ease-out;
            width: 100%;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header-section {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .header-section h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .header-section p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
            font-size: 1.2rem;
        }
        
        .content-section {
            padding: 2rem;
        }
        
        .info-box {
            background: linear-gradient(135deg, #e8f5e8 0%, #f0f8ff 100%);
            border-left: 5px solid #4caf50;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(76, 175, 80, 0.1);
        }
        
        .info-box h3 {
            color: #4caf50;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .info-box p {
            color: #333;
            font-size: 1.05rem;
            margin-bottom: 0;
        }
        
        .btn {
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            border: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a0db2 0%, #1c6ae4 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(106, 17, 203, 0.3);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%);
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #388e3c 0%, #689f38 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(76, 175, 80, 0.3);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        }
        
        .btn-secondary:hover {
            background: linear-gradient(135deg, #545b62 0%, #4e555b 100%);
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #212529;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #e0a800 0%, #d39e00 100%);
            transform: translateY(-2px);
            color: #212529;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef476f 0%, #d62f57 100%);
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #d62f57 0%, #b8204a 100%);
            transform: translateY(-2px);
        }
        
        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            font-weight: 500;
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            color: #0c5460;
        }
        
        .img-thumb {
            max-width: 80px;
            max-height: 60px;
            border-radius: 8px;
            object-fit: cover;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .navigation-buttons {
            display: flex;
            gap: 1rem;
            justify-content: space-between;
            margin-top: 3rem;
            flex-wrap: wrap;
        }
        
        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #495057;
            border-collapse: collapse;
        }
        
        .table thead th {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem;
            border-bottom: 2px solid #e9ecef;
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid #e9ecef;
        }
        
        .table tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.03);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            color: white;
            padding: 1.25rem 1.5rem;
            border-bottom: none;
        }
        
        .card-title {
            margin: 0;
            font-weight: 600;
            font-size: 1.25rem;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
        }
        
        .stat-card h4 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-card p {
            margin: 0;
            opacity: 0.9;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .header-section {
                padding: 1.5rem;
            }
            
            .header-section h1 {
                font-size: 2rem;
            }
            
            .content-section {
                padding: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .navigation-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="main-card">
            <div class="header-section">
                <h1><i class="fas fa-list me-3"></i>Daftar Alternatif Laptop</h1>
                <p>Sistem Pendukung Keputusan ELECTRE</p>
            </div>
            
            <div class="content-section">
                <!-- Alert Messages -->
                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($success) && $success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= htmlspecialchars($success) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Stats Cards -->
                <div class="stats-cards">
                    <div class="stat-card">
                        <h4>
                            <?php
                            $count_result = $conn->query("SELECT COUNT(*) as total FROM alternatif");
                            $count = $count_result->fetch_assoc()['total'];
                            echo $count;
                            ?>
                        </h4>
                        <p><i class="fas fa-laptop me-2"></i>Total Alternatif</p>
                    </div>
                    
                    <div class="stat-card">
                        <h4>
                            <?php
                            $avg_result = $conn->query("SELECT AVG(harga) as avg_harga FROM alternatif");
                            $avg_harga = $avg_result->fetch_assoc()['avg_harga'];
                            echo $avg_harga ? 'Rp ' . number_format($avg_harga, 0, ',', '.') : 'Rp 0';
                            ?>
                        </h4>
                        <p><i class="fas fa-money-bill-wave me-2"></i>Rata-rata Harga</p>
                    </div>
                    
                    <div class="stat-card">
                        <h4>
                            <?php
                            $min_result = $conn->query("SELECT MIN(harga) as min_harga FROM alternatif");
                            $min_harga = $min_result->fetch_assoc()['min_harga'];
                            echo $min_harga ? 'Rp ' . number_format($min_harga, 0, ',', '.') : 'Rp 0';
                            ?>
                        </h4>
                        <p><i class="fas fa-arrow-down me-2"></i>Harga Terendah</p>
                    </div>
                    
                    <div class="stat-card">
                        <h4>
                            <?php
                            $max_result = $conn->query("SELECT MAX(harga) as max_harga FROM alternatif");
                            $max_harga = $max_result->fetch_assoc()['max_harga'];
                            echo $max_harga ? 'Rp ' . number_format($max_harga, 0, ',', '.') : 'Rp 0';
                            ?>
                        </h4>
                        <p><i class="fas fa-arrow-up me-2"></i>Harga Tertinggi</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="input_alternatif.php" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Alternatif Baru
                    </a>
                    
                    <?php if ($import_export_enabled): ?>
                    <a href="?export_excel=1" class="btn btn-success">
                        <i class="fas fa-file-export me-2"></i>Export Excel
                    </a>
                    <?php endif; ?>
                    
                    <button type="button" class="btn btn-danger" onclick="if(confirm('Apakah Anda yakin ingin menghapus SEMUA data alternatif? Data tidak dapat dikembalikan!')) { document.getElementById('deleteAllForm').submit(); }">
                        <i class="fas fa-trash me-2"></i>Hapus Semua Data
                    </button>
                    
                    <form id="deleteAllForm" method="post" style="display: none;">
                        <input type="hidden" name="delete_all" value="1">
                    </form>
                </div>

                <!-- Info Box -->
                <div class="info-box">
                    <h3><i class="fas fa-info-circle me-2"></i> Daftar Alternatif Laptop</h3>
                    <p>Berikut adalah daftar semua alternatif laptop yang telah diinput ke dalam sistem. Anda dapat melihat detail lengkap setiap laptop, mengedit data, atau menghapus data yang tidak diperlukan. Data ini akan digunakan dalam proses perhitungan ELECTRE untuk menentukan laptop terbaik.</p>
                </div>

                <!-- Data Table -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-laptop me-2"></i> Data Alternatif Laptop Lengkap
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 3%;">No</th>
                                        <th style="width: 15%;">Nama Produk</th>
                                        <th style="width: 6%;">Gambar</th>
                                        <th style="width: 6%;">Core</th>
                                        <th style="width: 8%;">Base Clock</th>
                                        <th style="width: 8%;">Max Turbo</th>
                                        <th style="width: 12%;">GPU</th>
                                        <th style="width: 7%;">Memori GPU</th>
                                        <th style="width: 6%;">RAM</th>
                                        <th style="width: 8%;">Storage</th>
                                        <th style="width: 6%;">Layar</th>
                                        <th style="width: 6%;">Baterai</th>
                                        <th style="width: 10%;">Harga</th>
                                        <th style="width: 8%;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $resultAlternatif = $conn->query("SELECT * FROM alternatif ORDER BY nama_produk ASC");
                                    $no = 1;
                                    if ($resultAlternatif && $resultAlternatif->num_rows > 0) {
                                        while ($row = $resultAlternatif->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $no++ . "</td>";
                                            echo "<td><strong>" . htmlspecialchars($row['nama_produk']) . "</strong></td>";
                                            echo "<td>";
                                            if ($row['image'] && file_exists('uploads/'.$row['image'])) {
                                                echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' class='img-thumb' alt='Gambar Laptop'>";
                                            } else {
                                                echo "<img src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/bbfafe9f-f1d0-4235-a13c-c4638d3272bf.png' alt='Modern laptop with RGB lighting and premium metallic finish' class='img-thumb'>";
                                            }
                                            echo "</td>";
                                            echo "<td>" . htmlspecialchars($row['jumlah_core']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['base_clock']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['max_turbo']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['tipe_gpu']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['memori_gpu']) . "</td>";
                                            echo "<td>" . $row['ukuran_ram'] . " GB " . htmlspecialchars($row['tipe_ram']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['penyimpanan']) . "</td>";
                                            echo "<td>" . $row['ukuran_layar'] . "\" " . htmlspecialchars($row['resolusi_layar']) . " " . htmlspecialchars($row['jenis_layar']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['baterai']) . "</td>";
                                            echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
                                            echo "<td class='text-center'>";
                                            echo "<a href='input_alternatif.php?id=" . $row['id'] . "' class='btn btn-sm btn-warning me-1'><i class='fas fa-edit'></i></a>";
                                            echo "<button class='btn btn-sm btn-danger' onclick=\"if(confirm('Apakah Anda yakin ingin menghapus data ini?')){ window.location.href='?delete=" . $row['id'] . "'; }\"><i class='fas fa-trash'></i></button>";
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='14' class='text-center text-muted'>";
                                        echo "<div class='py-4'>";
                                        echo "<img src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/9b40885f-dbd3-4bc4-81d4-fb04be10989c.png' alt='Empty state illustration showing no data with laptop icons and question marks' class='mb-3' style='max-width: 200px; opacity: 0.6;'>";
                                        echo "<h5 class='text-muted'>Tidak ada data alternatif</h5>";
                                        echo "<p class='text-muted'>Mulai dengan menambahkan data laptop pertama Anda</p>";
                                        echo "<a href='input_alternatif.php' class='btn btn-primary btn-sm'>";
                                        echo "<i class='fas fa-plus me-2'></i>Tambah Alternatif Pertama";
                                        echo "</a>";
                                        echo "</div>";
                                        echo "</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="navigation-buttons">
                    <a href="input_alternatif.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Input Alternatif
                    </a>
                    
                    <a href="proses_transformasi.php" class="btn btn-primary">
                        <i class="fas fa-sync-alt me-2"></i>Lanjut ke Transformasi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                var alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
</body>
</html>

