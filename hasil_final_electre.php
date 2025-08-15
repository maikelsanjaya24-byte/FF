<?php
session_start();
include 'config.php';

// Pastikan user admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil kriteria lengkap dengan atribut ('benefit' atau 'cost') dan bobot
$kriteria = [];
$sqlK = $conn->query("SELECT * FROM kriteria ORDER BY id ASC");
while ($row = $sqlK->fetch_assoc()) {
    $kriteria[] = [
        'id' => $row['id'],
        'nama' => $row['nama'],
        'bobot' => floatval($row['bobot']),
        'atribut' => strtolower($row['atribut']),
    ];
}

// Ambil alternatif
$alternatif = [];
$sqlA = $conn->query("SELECT * FROM alternatif ORDER BY id ASC");
while ($row = $sqlA->fetch_assoc()) {
    $alternatif[] = $row;
}

// Ambil semua nilai alternatif dari tabel nilai
$nilai_map = [];
$res = $conn->query("SELECT * FROM nilai");
while ($row = $res->fetch_assoc()) {
    $nilai_map[$row['id_alternatif']][$row['id_kriteria']] = $row['nilai'];
}

// --- PERHITUNGAN ELECTRE ---
if ($kriteria && $alternatif) {
    // 1. Matriks X (Data Mentah)
    $dataX = [];
    foreach ($alternatif as $alt) {
        $row = [];
        foreach ($kriteria as $k) {
            $val = isset($nilai_map[$alt['id']][$k['id']]) ? $nilai_map[$alt['id']][$k['id']] : 0;
            $row[$k['nama']] = floatval($val);
        }
        $dataX[] = ['nama' => $alt['nama_produk'], 'data' => $row];
    }

    // 2. Matriks R (Normalisasi)
    $matriksR = [];
    $sumSquares = [];
    foreach ($kriteria as $k) {
        $sumSquares[$k['nama']] = 0;
    }
    foreach ($dataX as $row) {
        foreach ($kriteria as $k) {
            $val = $row['data'][$k['nama']];
            $sumSquares[$k['nama']] += pow($val, 2);
        }
    }
    foreach ($dataX as $row) {
        $normalizedRow = [];
        foreach ($kriteria as $k) {
            $val = $row['data'][$k['nama']];
            if ($k['atribut'] == 'benefit') {
                $pembagi = sqrt($sumSquares[$k['nama']]);
                $normalizedRow[$k['nama']] = ($pembagi != 0) ? ($val / $pembagi) : 0;
            } else {
                $nilaiKriteria = array_column(array_map(fn($r) => $r['data'][$k['nama']], $dataX), null);
                $minVal = min($nilaiKriteria);
                $normalizedRow[$k['nama']] = $val == 0 ? 0 : $minVal / $val;
            }
        }
        $matriksR[] = ['nama' => $row['nama'], 'data' => $normalizedRow];
    }

    // 3. Matriks V (Normalisasi Terbobot)
    $matriksV = [];
    foreach ($matriksR as $row) {
        $weightedRow = [];
        foreach ($kriteria as $k) {
            $weightedRow[$k['nama']] = $row['data'][$k['nama']] * $k['bobot'];
        }
        $matriksV[] = ['nama' => $row['nama'], 'data' => $weightedRow];
    }

    // 4. Matriks Concordance dan Discordance
    function getConcordanceIndices($v_i, $v_j, $kriteria) {
        $C = [];
        foreach ($kriteria as $k) {
            if ($v_i[$k['nama']] >= $v_j[$k['nama']]) $C[] = $k['nama'];
        }
        return $C;
    }
    function getDiscordanceIndices($v_i, $v_j, $kriteria) {
        $D = [];
        foreach ($kriteria as $k) {
            if ($v_i[$k['nama']] < $v_j[$k['nama']]) $D[] = $k['nama'];
        }
        return $D;
    }

    $concordanceDominan = [];
    $discordanceDominan = [];

    for ($i=0; $i < count($matriksV); $i++) {
        for ($j=0; $j < count($matriksV); $j++) {
            if ($i == $j) {
                $concordanceDominan[$i][$j] = '-';
                $discordanceDominan[$i][$j] = '-';
            } else {
                $concordanceDominan[$i][$j] = getConcordanceIndices($matriksV[$i]['data'], $matriksV[$j]['data'], $kriteria);
                $discordanceDominan[$i][$j] = getDiscordanceIndices($matriksV[$i]['data'], $matriksV[$j]['data'], $kriteria);
            }
        }
    }

    // 5. Matriks Concordance (nilai bobot)
    $concordanceMatrix = [];
    for ($i=0; $i < count($matriksV); $i++) {
        for ($j=0; $j < count($matriksV); $j++) {
            if ($i == $j) {
                $concordanceMatrix[$i][$j] = '-';
            } else {
                $sum = 0;
                foreach ($concordanceDominan[$i][$j] as $kriteriaNama) {
                    foreach ($kriteria as $k) {
                        if ($k['nama'] == $kriteriaNama) {
                            $sum += $k['bobot'];
                        }
                    }
                }
                $concordanceMatrix[$i][$j] = $sum;
            }
        }
    }

    // 6. Matriks Discordance (nilai)
    $discordanceMatrix = [];
    for ($i=0; $i < count($matriksV); $i++) {
        for ($j=0; $j < count($matriksV); $j++) {
            if ($i == $j) {
                $discordanceMatrix[$i][$j] = '-';
            } else {
                $dominan = $discordanceDominan[$i][$j];
                $diffMaxDominan = 0;
                foreach ($dominan as $kriteriaNama) {
                    $diff = abs($matriksV[$i]['data'][$kriteriaNama] - $matriksV[$j]['data'][$kriteriaNama]);
                    if ($diff > $diffMaxDominan) $diffMaxDominan = $diff;
                }
                $diffMaxAll = 0;
                foreach ($kriteria as $k) {
                    $diff = abs($matriksV[$i]['data'][$k['nama']] - $matriksV[$j]['data'][$k['nama']]);
                    if ($diff > $diffMaxAll) $diffMaxAll = $diff;
                }
                if ($diffMaxAll == 0) {
                    $discordanceMatrix[$i][$j] = 0;
                } else {
                    $discordanceMatrix[$i][$j] = $diffMaxDominan / $diffMaxAll;
                }
            }
        }
    }

    // 7. Threshold Concordance dan Discordance
    $thresholdConcordance = array_sum(array_map(fn($k)=>$k['bobot'], $kriteria)) / 2;
    $thresholdDiscordance = 0.5;

    // 8. Matriks Dominan Concordance dan Discordance
    $dominantConcordance = [];
    $dominantDiscordance = [];

    for ($i=0; $i < count($matriksV); $i++) {
        for ($j=0; $j < count($matriksV); $j++) {
            if ($i == $j) {
                $dominantConcordance[$i][$j] = '-';
                $dominantDiscordance[$i][$j] = '-';
            } else {
                $dominantConcordance[$i][$j] = $concordanceMatrix[$i][$j] >= $thresholdConcordance ? 1 : 0;
                $dominantDiscordance[$i][$j] = $discordanceMatrix[$i][$j] <= $thresholdDiscordance ? 1 : 0;
            }
        }
    }

    // 9. Matriks Agregate Dominance E
    $matriksE = [];
    $sumE = [];
    for ($i=0; $i < count($matriksV); $i++) {
        $sumRow = 0;
        for ($j=0; $j < count($matriksV); $j++) {
            if ($i == $j) {
                $matriksE[$i][$j] = '-';
            } else {
                $matriksE[$i][$j] = ($dominantConcordance[$i][$j] && $dominantDiscordance[$i][$j]) ? 1 : 0;
                $sumRow += $matriksE[$i][$j];
            }
        }
        $sumE[$i] = $sumRow;
    }

    // 10. Ranking
    $ranking = $sumE;
    arsort($ranking);

    // Simpan hasil ke database
    $conn->query("DELETE FROM hasil");
    foreach ($ranking as $altIndex => $score) {
        $altId = $alternatif[$altIndex]['id'];
        $rank = array_search($score, $ranking) + 1;
        $stmt = $conn->prepare("INSERT INTO hasil (id_alternatif, skor, peringkat) VALUES (?, ?, ?)");
        $stmt->bind_param("idi", $altId, $score, $rank);
        $stmt->execute();
    }
}

// Ambil hasil akhir dari database
$hasil = $conn->query("SELECT hasil.*, alternatif.nama_produk AS nama_alternatif, alternatif.harga, alternatif.ukuran_ram as ram, alternatif.base_clock as processor, alternatif.baterai, alternatif.tipe_gpu as grafis 
                       FROM hasil 
                       JOIN alternatif ON hasil.id_alternatif = alternatif.id 
                       ORDER BY hasil.peringkat ASC");

$ranking_data = [];
if ($hasil && $hasil->num_rows > 0) {
    while ($row = $hasil->fetch_assoc()) {
        $ranking_data[] = $row;
    }
}

// Hitung statistik
$total_alternatif = count($ranking_data);
$best_score = $total_alternatif > 0 ? max(array_column($ranking_data, 'skor')) : 0;
$worst_score = $total_alternatif > 0 ? min(array_column($ranking_data, 'skor')) : 0;
$avg_score = $total_alternatif > 0 ? array_sum(array_column($ranking_data, 'skor')) / $total_alternatif : 0;

// Handle Export Excel
if (isset($_POST['export_excel'])) {
    require_once 'SimpleXLSXGen.php';
    
    $xlsx = new SimpleXLSXGen();
    
    // Sheet 1: Hasil Ranking
    $ranking_excel = [];
    $ranking_excel[] = ['Peringkat', 'Nama Laptop', 'Skor ELECTRE', 'Harga', 'RAM (GB)', 'Processor (GHz)', 'Baterai (mAh)', 'Grafis'];
    
    foreach ($ranking_data as $row) {
        $ranking_excel[] = [
            $row['peringkat'],
            $row['nama_alternatif'],
            round($row['skor'], 4),
            $row['harga'],
            $row['ram'],
            $row['processor'],
            $row['baterai'],
            $row['grafis']
        ];
    }
    
    // Sheet 2: Matriks Keputusan
    $matrix_excel = [];
    $header = ['Nama Laptop'];
    foreach ($kriteria as $idx => $k) {
        $header[] = 'C' . ($idx + 1) . ' - ' . $k['nama'] . ' (Bobot: ' . $k['bobot'] . ')';
    }
    $matrix_excel[] = $header;
    
    foreach ($dataX as $row) {
        $excel_row = [$row['nama']];
        foreach ($kriteria as $k) {
            $excel_row[] = $row['data'][$k['nama']];
        }
        $matrix_excel[] = $excel_row;
    }
    
    // Sheet 3: Matriks Normalisasi
    $normalized_excel = [];
    $normalized_excel[] = $header;
    
    foreach ($matriksR as $row) {
        $excel_row = [$row['nama']];
        foreach ($kriteria as $k) {
            $excel_row[] = round($row['data'][$k['nama']], 4);
        }
        $normalized_excel[] = $excel_row;
    }
    
    // Sheet 4: Matriks Terbobot
    $weighted_excel = [];
    $weighted_excel[] = $header;
    
    foreach ($matriksV as $row) {
        $excel_row = [$row['nama']];
        foreach ($kriteria as $k) {
            $excel_row[] = round($row['data'][$k['nama']], 4);
        }
        $weighted_excel[] = $excel_row;
    }
    
    $xlsx->addSheet($ranking_excel, 'Hasil Ranking');
    $xlsx->addSheet($matrix_excel, 'Matriks Keputusan');
    $xlsx->addSheet($normalized_excel, 'Matriks Normalisasi');
    $xlsx->addSheet($weighted_excel, 'Matriks Terbobot');
    
    $filename = 'hasil_electre_laptop_' . date('Y-m-d_H-i-s') . '.xlsx';
    $xlsx->downloadAs($filename);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Akhir ELECTRE - Rekomendasi Laptop Terbaik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .main-content { background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(102,126,234,0.10); margin: 40px auto 0 auto; max-width: 1400px; padding: 40px 30px 30px 30px; }
        .page-title { color: #4caf50; font-weight: 700; margin-bottom: 30px; }
        .breadcrumb { background: none; padding: 0; margin-bottom: 30px; }
        .hero-section { background: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%); border-radius: 20px; padding: 40px; color: white; text-align: center; margin-bottom: 30px; }
        .hero-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; }
        .hero-subtitle { font-size: 1.2rem; opacity: 0.9; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #f8f9fa; border-radius: 16px; padding: 25px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .stat-number { font-size: 2.5rem; font-weight: 700; color: #667eea; margin-bottom: 5px; }
        .stat-label { color: #666; font-weight: 600; }
        .ranking-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden; }
        .ranking-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; }
        .ranking-number { font-size: 3rem; font-weight: 700; opacity: 0.8; }
        .ranking-title { font-size: 1.5rem; font-weight: 700; margin-bottom: 5px; }
        .ranking-score { font-size: 1.1rem; opacity: 0.9; }
        .ranking-body { padding: 25px; }
        .spec-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .spec-item { background: #f8f9fa; border-radius: 10px; padding: 15px; text-align: center; }
        .spec-value { font-size: 1.2rem; font-weight: 700; color: #667eea; margin-bottom: 5px; }
        .spec-label { font-size: 0.9rem; color: #666; }
        .badge { font-size: 0.9rem; padding: 8px 16px; border-radius: 20px; }
        .badge-best { background: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%); color: white; }
        .badge-good { background: linear-gradient(135deg, #ff9800 0%, #ffc107 100%); color: white; }
        .badge-avg { background: linear-gradient(135deg, #9e9e9e 0%, #757575 100%); color: white; }
        .info-box { background: #e8f5e9; border-radius: 14px; padding: 20px; margin-bottom: 30px; }
        .info-box h3 { color: #4caf50; font-weight: 700; margin-bottom: 10px; }
        .btn { font-weight: 600; border-radius: 8px; }
        .btn-success { background: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%); border: none; }
        .btn-outline-primary { border-color: #667eea; color: #667eea; }
        .btn-outline-primary:hover { background: #667eea; color: #fff; }
        .btn-excel { background: linear-gradient(135deg, #217346 0%, #1e6b3d 100%); border: none; color: white; }
        .table-responsive { border-radius: 10px; overflow: hidden; }
        .table th { background: #f8f9fa; font-weight: 700; }
        @media (max-width: 767px) { 
            .main-content { padding: 18px 2vw; } 
            .hero-title { font-size: 1.8rem; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
<div class="main-content">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Hasil ELECTRE</li>
        </ol>
    </nav>
    
    <!-- Hero Section -->
    <div class="hero-section">
        <h1 class="hero-title"><i class="fas fa-trophy"></i> Hasil Akhir ELECTRE</h1>
        <p class="hero-subtitle">Rekomendasi Laptop Terbaik Berdasarkan Analisis Multi-Kriteria</p>
    </div>

    <!-- Statistik -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $total_alternatif ?></div>
            <div class="stat-label">Total Alternatif</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($best_score, 4) ?></div>
            <div class="stat-label">Skor Tertinggi</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($avg_score, 4) ?></div>
            <div class="stat-label">Rata-rata Skor</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($worst_score, 4) ?></div>
            <div class="stat-label">Skor Terendah</div>
        </div>
    </div>

    <div class="info-box">
        <h3><i class="fas fa-info-circle"></i> Penjelasan Hasil</h3>
        <p>Berikut adalah ranking laptop berdasarkan perhitungan metode ELECTRE. Laptop dengan peringkat 1 adalah rekomendasi terbaik dengan skor tertinggi. Semakin tinggi skor, semakin baik performa laptop secara keseluruhan.</p>
    </div>

    <!-- Action Buttons -->
    <div class="text-center mb-4">
        <form method="post" style="display: inline;">
            <button type="submit" name="export_excel" class="btn btn-excel btn-lg">
                <i class="fas fa-file-excel"></i> Export ke Excel
            </button>
        </form>
        <a href="process_electre.php" class="btn btn-outline-primary btn-lg">
            <i class="fas fa-calculator"></i> Lihat Detail Perhitungan
        </a>
        <a href="admin_dashboard.php" class="btn btn-success btn-lg">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Tabel Hasil -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-table"></i> Tabel Hasil Ranking ELECTRE</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Laptop</th>
                            <th>Skor ELECTRE</th>
                            <th>Harga</th>
                            <th>RAM (GB)</th>
                            <th>Processor (GHz)</th>
                            <th>Baterai (mAh)</th>
                            <th>Grafis</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ranking_data as $index => $row): ?>
                        <tr>
                            <td><strong>#<?= $row['peringkat'] ?></strong></td>
                            <td><strong><?= htmlspecialchars($row['nama_alternatif']) ?></strong></td>
                            <td><span class="badge bg-primary"><?= number_format($row['skor'], 4) ?></span></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td><?= $row['ram'] ?> GB</td>
                            <td><?= $row['processor'] ?> GHz</td>
                            <td><?= $row['baterai'] ?> mAh</td>
                            <td><?= htmlspecialchars($row['grafis']) ?></td>
                            <td>
                                <?php if ($index === 0): ?>
                                    <span class="badge badge-best"><i class="fas fa-crown"></i> Terbaik</span>
                                <?php elseif ($index === 1): ?>
                                    <span class="badge badge-good"><i class="fas fa-medal"></i> Kedua</span>
                                <?php elseif ($index === 2): ?>
                                    <span class="badge badge-good"><i class="fas fa-award"></i> Ketiga</span>
                                <?php else: ?>
                                    <span class="badge badge-avg">Peringkat <?= $row['peringkat'] ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Matriks Keputusan -->
    <?php if (isset($dataX)): ?>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Matriks Keputusan (C1, C2, C3, dst)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama Laptop</th>
                            <?php foreach ($kriteria as $idx => $k): ?>
                            <th>C<?= ($idx + 1) ?><br><small><?= $k['nama'] ?><br>(Bobot: <?= $k['bobot'] ?>)</small></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataX as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                            <?php foreach ($kriteria as $k): ?>
                            <td><?= $row['data'][$k['nama']] ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Ranking Cards -->
    <h3 class="mt-4 mb-3"><i class="fas fa-star"></i> Detail Laptop Terbaik</h3>
    <?php foreach ($ranking_data as $index => $row): ?>
        <div class="ranking-card">
            <div class="ranking-header">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <div class="ranking-number">#<?= $row['peringkat'] ?></div>
                    </div>
                    <div class="col-md-7">
                        <div class="ranking-title"><?= htmlspecialchars($row['nama_alternatif']) ?></div>
                        <div class="ranking-score">Skor: <?= number_format($row['skor'], 4) ?></div>
                    </div>
                    <div class="col-md-3 text-end">
                        <?php if ($index === 0): ?>
                            <span class="badge badge-best"><i class="fas fa-crown"></i> Terbaik</span>
                        <?php elseif ($index === 1): ?>
                            <span class="badge badge-good"><i class="fas fa-medal"></i> Kedua</span>
                        <?php elseif ($index === 2): ?>
                            <span class="badge badge-good"><i class="fas fa-award"></i> Ketiga</span>
                        <?php else: ?>
                            <span class="badge badge-avg">Peringkat <?= $row['peringkat'] ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="ranking-body">
                <div class="spec-grid">
                    <div class="spec-item">
                        <div class="spec-value">Rp <?= number_format($row['harga'], 0, ',', '.') ?></div>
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
                
                <?php if ($index === 0): ?>
                    <div class="alert alert-success">
                        <h6><i class="fas fa-star"></i> Rekomendasi Utama</h6>
                        <p class="mb-0">Laptop ini memiliki skor tertinggi dan direkomendasikan sebagai pilihan terbaik berdasarkan analisis kriteria yang telah ditentukan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 