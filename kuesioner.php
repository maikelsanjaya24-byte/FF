<?php
session_start();
require_once 'config.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil data kriteria dan alternatif
$kriteria = [];
$alternatif = [];

try {
    $stmt = $pdo->query("SELECT * FROM kriteria ORDER BY id_kriteria");
    $kriteria = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $pdo->query("SELECT * FROM alternatif ORDER BY id_alternatif");
    $alternatif = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Proses kuesioner jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo->beginTransaction();
        
        $id_responden = uniqid('RSP_');
        $nama_responden = $_POST['nama_responden'];
        $tanggal = date('Y-m-d H:i:s');
        
        // Simpan data responden
        $stmt = $pdo->prepare("INSERT INTO responden (id_responden, nama, tanggal) VALUES (?, ?, ?)");
        $stmt->execute([$id_responden, $nama_responden, $tanggal]);
        
        // Simpan jawaban kuesioner
        foreach ($_POST['nilai'] as $id_alternatif => $kriteria_nilai) {
            foreach ($kriteria_nilai as $id_kriteria => $nilai) {
                $stmt = $pdo->prepare("INSERT INTO kuesioner_jawaban 
                                    (id_responden, id_alternatif, id_kriteria, nilai) 
                                    VALUES (?, ?, ?, ?)");
                $stmt->execute([$id_responden, $id_alternatif, $id_kriteria, $nilai]);
            }
        }
        
        $pdo->commit();
        $_SESSION['success'] = "Kuesioner berhasil disimpan!";
        header("Location: kuesioner.php");
        exit();
        
    } catch(PDOException $e) {
        $pdo->rollBack();
        $error = "Error: " . $e->getMessage();
    }
}

// Ambil data kuesioner yang sudah diisi
$kuesioner_data = [];
try {
    $stmt = $pdo->query("SELECT r.*, COUNT(DISTINCT kj.id_alternatif) as jumlah_alternatif 
                        FROM responden r 
                        LEFT JOIN kuesioner_jawaban kj ON r.id_responden = kj.id_responden 
                        GROUP BY r.id_responden 
                        ORDER BY r.tanggal DESC");
    $kuesioner_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Handle error
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner Penilaian - Sistem ELECTRE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border: none;
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        .btn-primary {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
        }
        .alternatif-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .rating-stars {
            color: #ffc107;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-poll"></i> Kuesioner ELECTRE
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin_dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-clipboard-list"></i> Form Kuesioner Penilaian
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="kuesionerForm">
                            <div class="mb-3">
                                <label for="nama_responden" class="form-label">
                                    <i class="fas fa-user"></i> Nama Responden
                                </label>
                                <input type="text" class="form-control" id="nama_responden" name="nama_responden" required>
                            </div>

                            <?php foreach ($alternatif as $alt): ?>
                                <div class="alternatif-card">
                                    <h6 class="text-primary">
                                        <i class="fas fa-building"></i> <?= htmlspecialchars($alt['nama_alternatif']) ?>
                                    </h6>
                                    <p class="text-muted small"><?= htmlspecialchars($alt['deskripsi'] ?? '') ?></p>
                                    
                                    <?php foreach ($kriteria as $krit): ?>
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <?= htmlspecialchars($krit['nama_kriteria']) ?>
                                                <small class="text-muted">
                                                    (<?= $krit['tipe'] ?> - <?= $krit['bobot'] ?>%)
                                                </small>
                                            </label>
                                            <div class="input-group">
                                                <input type="number" 
                                                       class="form-control" 
                                                       name="nilai[<?= $alt['id_alternatif'] ?>][<?= $krit['id_kriteria'] ?>]"
                                                       min="1" 
                                                       max="5" 
                                                       step="0.1"
                                                       required
                                                       placeholder="1-5">
                                                <span class="input-group-text">
                                                    <div class="rating-stars">
                                                        <i class="fas fa-star"></i>
                                                    </div>
                                                </span>
                                            </div>
                                            <small class="text-muted">
                                                1 = Sangat Buruk, 5 = Sangat Baik
                                            </small>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-save"></i> Simpan Kuesioner
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-history"></i> Riwayat Kuesioner
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($kuesioner_data) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
