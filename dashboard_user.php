<?php
session_start();
include 'config.php';
include 'session_check.php';

// Pastikan user sudah login
require_login();

$hasil_terbaru = $conn->query("SELECT hasil.*, alternatif.nama_produk as nama_alternatif, alternatif.harga, alternatif.ukuran_ram as ram, alternatif.base_clock as processor, alternatif.baterai, alternatif.tipe_gpu as grafis 
                               FROM hasil 
                               JOIN alternatif ON hasil.id_alternatif = alternatif.id 
                               ORDER BY hasil.peringkat ASC 
                               LIMIT 10");
if (!$hasil_terbaru) {
    die("Query gagal: " . $conn->error);
}

// Ambil statistik
$total_alternatif_result = $conn->query("SELECT COUNT(*) as total FROM alternatif");
if (!$total_alternatif_result) {
    die("Query gagal: " . $conn->error);
}
$total_alternatif = $total_alternatif_result->fetch_assoc()['total'];

$total_kriteria_result = $conn->query("SELECT COUNT(*) as total FROM kriteria");
if (!$total_kriteria_result) {
    die("Query gagal: " . $conn->error);
}
$total_kriteria = $total_kriteria_result->fetch_assoc()['total'];

$total_hasil_result = $conn->query("SELECT COUNT(*) as total FROM hasil");
if (!$total_hasil_result) {
    die("Query gagal: " . $conn->error);
}
$total_hasil = $total_hasil_result->fetch_assoc()['total'];

// Ambil username
$username = get_username();

// Ambil pesan dari URL parameter
$messages = get_message_from_url();
$success = $messages['success'];
$error = $messages['error'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User - Sistem ELECTRE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .main-content { background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(102,126,234,0.10); margin: 40px auto 0 auto; max-width: 1200px; padding: 40px 30px 30px 30px; }
        .page-title { color: #667eea; font-weight: 700; margin-bottom: 30px; }
        .welcome-section { background: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%); border-radius: 20px; padding: 40px; color: white; text-align: center; margin-bottom: 30px; }
        .welcome-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; }
        .welcome-subtitle { font-size: 1.2rem; opacity: 0.9; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #f8f9fa; border-radius: 16px; padding: 25px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { font-size: 3rem; margin-bottom: 15px; }
        .stat-number { font-size: 2.5rem; font-weight: 700; color: #667eea; margin-bottom: 5px; }
        .stat-label { color: #666; font-weight: 600; }
        .result-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden; }
        .result-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; }
        .result-number { font-size: 3rem; font-weight: 700; opacity: 0.8; }
        .result-title { font-size: 1.5rem; font-weight: 700; margin-bottom: 5px; }
        .result-score { font-size: 1.1rem; opacity: 0.9; }
        .result-body { padding: 25px; }
        .spec-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .spec-item { background: #f8f9fa; border-radius: 10px; padding: 15px; text-align: center; }
        .spec-value { font-size: 1.2rem; font-weight: 700; color: #667eea; margin-bottom: 5px; }
        .spec-label { font-size: 0.9rem; color: #666; }
        .badge { font-size: 0.9rem; padding: 8px 16px; border-radius: 20px; }
        .badge-best { background: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%); color: white; }
        .badge-good { background: linear-gradient(135deg, #ff9800 0%, #ffc107 100%); color: white; }
        .badge-avg { background: linear-gradient(135deg, #9e9e9e 0%, #757575 100%); color: white; }
        .btn { font-weight: 600; border-radius: 8px; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
        .btn-success { background: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%); border: none; }
        .info-box { background: #e3f2fd; border-radius: 14px; padding: 20px; margin-bottom: 30px; }
        .info-box h3 { color: #667eea; font-weight: 700; margin-bottom: 10px; }
        @media (max-width: 767px) { 
            .main-content { padding: 18px 2vw; } 
            .welcome-title { font-size: 1.8rem; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
<div class="main-content">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title"><i class="fas fa-user"></i> Dashboard User</h1>
        <div class="d-flex align-items-center">
            <span class="me-3">Selamat datang, <strong><?= htmlspecialchars($username) ?></strong></span>
            <a href="logout.php" class="btn btn-outline-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Welcome Section -->
    <div class="welcome-section">
        <h1 class="welcome-title"><i class="fas fa-laptop"></i> Sistem ELECTRE</h1>
        <p class="welcome-subtitle">Lihat Hasil Rekomendasi Laptop Terbaik</p>
    </div>

    <!-- Statistik -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon text-primary"><i class="fas fa-list-check"></i></div>
            <div class="stat-number"><?= $total_kriteria ?></div>
            <div class="stat-label">Total Kriteria</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon text-success"><i class="fas fa-laptop"></i></div>
            <div class="stat-number"><?= $total_alternatif ?></div>
            <div class="stat-label">Total Laptop</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon text-info"><i class="fas fa-trophy"></i></div>
            <div class="stat-number"><?= $total_hasil ?></div>
            <div class="stat-label">Hasil Ranking</div>
        </div>
    </div>

    <div class="info-box">
        <h3><i class="fas fa-info-circle"></i> Tentang Sistem ELECTRE</h3>
        <p>Sistem ini menggunakan metode ELECTRE (Elimination and Choice Expressing Reality) untuk menentukan laptop terbaik berdasarkan kriteria yang telah ditentukan. Semakin tinggi skor, semakin baik performa laptop secara keseluruhan.</p>
    </div>

    <!-- Hasil Ranking -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-trophy"></i> Hasil Ranking Laptop Terbaik</h5>
        </div>
        <div class="card-body">
            <?php if ($hasil_terbaru->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Laptop</th>
                            <th>Skor ELECTRE</th>
                            <th>Harga</th>
                            <th>RAM</th>
                            <th>Processor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = $hasil_terbaru->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?= $row['peringkat'] ?></strong></td>
                            <td><strong><?= htmlspecialchars($row['nama_alternatif']) ?></strong></td>
                            <td><span class="badge bg-primary"><?= format_angka($row['skor'], 4) ?></span></td>
                            <td><?= format_rupiah($row['harga']) ?></td>
                            <td><?= $row['ram'] ?> GB</td>
                            <td><?= $row['processor'] ?> GHz</td>
                            <td>
                                <?php if ($no === 1): ?>
                                    <span class="badge badge-best"><i class="fas fa-crown"></i> Terbaik</span>
                                <?php elseif ($no === 2): ?>
                                    <span class="badge badge-good"><i class="fas fa-medal"></i> Kedua</span>
                                <?php elseif ($no === 3): ?>
                                    <span class="badge badge-good"><i class="fas fa-award"></i> Ketiga</span>
                                <?php else: ?>
                                    <span class="badge badge-avg">Peringkat <?= $row['peringkat'] ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php $no++; endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-4">
                <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada hasil perhitungan</h5>
                <p class="text-muted">Admin belum melakukan perhitungan ELECTRE.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Detail Laptop Terbaik -->
    <?php if ($hasil_terbaru->num_rows > 0): ?>
    <h3 class="mt-4 mb-3"><i class="fas fa-star"></i> Detail Laptop Terbaik</h3>
    <?php 
    $hasil_terbaru->data_seek(0);
    $no = 1;
    while ($row = $hasil_terbaru->fetch_assoc()): 
    ?>
        <div class="result-card">
            <div class="result-header">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <div class="result-number">#<?= $row['peringkat'] ?></div>
                    </div>
                    <div class="col-md-7">
                        <div class="result-title"><?= htmlspecialchars($row['nama_alternatif']) ?></div>
                        <div class="result-score">Skor: <?= format_angka($row['skor'], 4) ?></div>
                    </div>
                    <div class="col-md-3 text-end">
                        <?php if ($no === 1): ?>
                            <span class="badge badge-best"><i class="fas fa-crown"></i> Terbaik</span>
                        <?php elseif ($no === 2): ?>
                            <span class="badge badge-good"><i class="fas fa-medal"></i> Kedua</span>
                        <?php elseif ($no === 3): ?>
                            <span class="badge badge-good"><i class="fas fa-award"></i> Ketiga</span>
                        <?php else: ?>
                            <span class="badge badge-avg">Peringkat <?= $row['peringkat'] ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="result-body">
                <div class="spec-grid">
                    <div class="spec-item">
                        <div class="spec-value"><?= format_rupiah($row['harga']) ?></div>
                        <div class="spec-label">Harga</div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-value"><?= $row['ram'] ?> GB</div>
                        <div class="spec-label">RAM</div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-value"><?= $row['processor'] ?> GHz</div>
                        <div class="spec-label">Processor</div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-value"><?= $row['baterai'] ?> mAh</div>
                        <div class="spec-label">Baterai</div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-value"><?= htmlspecialchars($row['grafis']) ?></div>
                        <div class="spec-label">Grafis</div>
                    </div>
                </div>
                
                <?php if ($no === 1): ?>
                    <div class="alert alert-success">
                        <h6><i class="fas fa-star"></i> Rekomendasi Utama</h6>
                        <p class="mb-0">Laptop ini memiliki skor tertinggi dan direkomendasikan sebagai pilihan terbaik berdasarkan analisis kriteria yang telah ditentukan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php 
    $no++;
    if ($no > 5) break; // Tampilkan hanya 5 teratas
    endwhile; 
    ?>
    <?php endif; ?>

    <!-- Action Buttons -->
    <div class="text-center mt-4">
        <a href="hasil_final_electre.php" class="btn btn-primary btn-lg">
            <i class="fas fa-eye"></i> Lihat Semua Hasil
        </a>
        <a href="process_electre.php" class="btn btn-success btn-lg">
            <i class="fas fa-calculator"></i> Lihat Proses Perhitungan
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
