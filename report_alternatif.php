<?php
session_start();
include 'config.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data untuk laporan
$total_alternatif = $conn->query("SELECT COUNT(*) as total FROM alternatif")->fetch_assoc()['total'];
$total_kriteria = $conn->query("SELECT COUNT(*) as total FROM kriteria")->fetch_assoc()['total'];

// Ambil statistik alternatif
$alternatif_stats = $conn->query("
    SELECT 
        a.id,
        a.nama,
        COUNT(na.kriteria_id) as jumlah_kriteria,
        AVG(na.nilai) as rata_rata_nilai,
        MIN(na.nilai) as nilai_min,
        MAX(na.nilai) as nilai_max
    FROM alternatif a
    LEFT JOIN nilai_alternatif na ON a.id = na.alternatif_id
    GROUP BY a.id, a.nama
    ORDER BY a.id
");

// Ambil distribusi nilai per kriteria
$kriteria_distribusi = $conn->query("
    SELECT 
        k.id,
        k.nama,
        k.bobot,
        COUNT(na.alternatif_id) as jumlah_alternatif,
        AVG(na.nilai) as rata_rata_nilai,
        MIN(na.nilai) as nilai_min,
        MAX(na.nilai) as nilai_max,
        STDDEV(na.nilai) as std_deviasi
    FROM kriteria k
    LEFT JOIN nilai_alternatif na ON k.id = na.kriteria_id
    GROUP BY k.id, k.nama, k.bobot
    ORDER BY k.id
");

// Ambil alternatif dengan nilai terbaik per kriteria
$best_per_kriteria = $conn->query("
    SELECT 
        k.nama as kriteria_nama,
        a.nama as alternatif_nama,
        na.nilai
    FROM nilai_alternatif na
    JOIN kriteria k ON na.kriteria_id = k.id
    JOIN alternatif a ON na.alternatif_id = a.id
    WHERE na.nilai = (
        SELECT MAX(nilai) 
        FROM nilai_alternatif 
        WHERE kriteria_id = k.id
    )
    ORDER BY k.id
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Alternatif - Sistem ELECTRE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h2>Laporan Data Alternatif</h2>
        
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Alternatif</h5>
                        <h2><?= $total_alternatif ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Kriteria</h5>
                        <h2><?= $total_kriteria ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Nilai</h5>
                        <h2><?= $total_alternatif * $total_kriteria ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5 class="card-title">Kesempurnaan Data</h5>
                        <h2><?= ($total_alternatif > 0 && $total_kriteria > 0) ? '100%' : '0%' ?></h2>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <h4>Statistik Alternatif</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <th>Jml Kriteria</th>
                            <th>Rata-rata</th>
                            <th>Min</th>
                            <th>Max</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($stat = $alternatif_stats->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($stat['nama']) ?></td>
                                <td><?= $stat['jumlah_kriteria'] ?></td>
                                <td><?= number_format($stat['rata_rata_nilai'], 2) ?></td>
                                <td><?= number_format($stat['nilai_min'], 2) ?></td>
                                <td><?= number_format($stat['nilai_max'], 2) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="col-md-6">
                <h4>Distribusi Nilai per Kriteria</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Bobot</th>
                            <th>Rata-rata</th>
                            <th>Std Dev</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($dist = $kriteria_distribusi->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($dist['nama']) ?></td>
                                <td><?= $dist['bobot'] ?></td>
                                <td><?= number_format($dist['rata_rata_nilai'], 2) ?></td>
                                <td><?= number_format($dist['std_deviasi'], 2) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <h4>Alternatif Terbaik per Kriteria</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Alternatif Terbaik</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($best = $best_per_kriteria->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($best['kriteria_nama']) ?></td>
                                <td><?= htmlspecialchars($best['alternatif_nama']) ?></td>
                                <td><?= number_format($best['nilai'], 2) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="col-md-6">
                <h4>Grafik Distribusi Nilai</h4>
                <canvas id="nilaiChart" width="400" height="200"></canvas>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="view_input_alternatif.php" class="btn btn-primary">Kembali ke Input Alternatif</a>
            <a href="export_alternatif.php" class="btn btn-success">Export Data</a>
            <a href="report_alternatif.php?format=print" class="btn btn-info" onclick="window.print()">Cetak Laporan</a>
        </div>
    </div>

    <script>
        // Grafik distribusi nilai
        <?php
        $kriteria_distribusi->data_seek(0);
        $labels = [];
        $data = [];
        while ($dist = $kriteria_distribusi->fetch_assoc()) {
            $labels[] = $dist['nama'];
            $data[] = $dist['rata_rata_nilai'];
        }
        ?>
        
        const ctx = document.getElementById('nilaiChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Rata-rata Nilai',
                    data: <?= json_encode($data) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
