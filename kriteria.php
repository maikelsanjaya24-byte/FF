<?php
session_start();
include 'config.php';

// Pastikan user admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Proses hapus kriteria
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    // Hapus nilai terkait kriteria
    $conn->query("DELETE FROM nilai WHERE kriteria_id = $delete_id");
    // Hapus kriteria
    if ($conn->query("DELETE FROM kriteria WHERE id = $delete_id")) {
        header("Location: kriteria.php?message=Kriteria berhasil dihapus");
        exit;
    } else {
        header("Location: kriteria.php?message=Gagal menghapus kriteria");
        exit;
    }
}

// Ambil semua kriteria
$kriteria = $conn->query("SELECT * FROM kriteria ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kriteria - Sistem ELECTRE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .main-content { background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(102,126,234,0.10); margin: 40px auto 0 auto; max-width: 1200px; padding: 40px 30px 30px 30px; }
        .page-title { color: #667eea; font-weight: 700; margin-bottom: 30px; }
        .breadcrumb { background: none; padding: 0; margin-bottom: 30px; }
        .card { border-radius: 16px; box-shadow: 0 2px 8px rgba(102,126,234,0.08); margin-bottom: 25px; }
        .card-header { border-radius: 16px 16px 0 0; font-weight: 600; background: #f8f9fa; }
        .form-control, .form-select { border-radius: 8px; border: 2px solid #e9ecef; }
        .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25); }
        .btn { font-weight: 600; border-radius: 8px; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
        .btn-success { background: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%); border: none; }
        .btn-warning { background: linear-gradient(135deg, #ff9800 0%, #ffc107 100%); border: none; color: white; }
        .btn-danger { background: linear-gradient(135deg, #f44336 0%, #e91e63 100%); border: none; }
        .table th { background: #f8f9fa; font-weight: 700; }
        .badge { font-size: 0.9rem; padding: 8px 16px; border-radius: 20px; }
        .badge-benefit { background: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%); color: white; }
        .badge-cost { background: linear-gradient(135deg, #f44336 0%, #e91e63 100%); color: white; }
        .info-box { background: #e3f2fd; border-radius: 14px; padding: 20px; margin-bottom: 30px; }
        .info-box h3 { color: #667eea; font-weight: 700; margin-bottom: 10px; }
        @media (max-width: 767px) { .main-content { padding: 18px 2vw; } .page-title { font-size: 1.2rem; } }
    </style>
</head>
<body>
<div class="main-content">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Manajemen Kriteria</li>
        </ol>
    </nav>
    
    <h1 class="page-title"><i class="fas fa-list-check"></i> Manajemen Kriteria</h1>

    <?php if (isset($_GET['message'])): ?>
    <div class="alert alert-success alert-dismissible">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="info-box">
        <h3><i class="fas fa-info-circle"></i> Penjelasan Kriteria</h3>
        <p>Kriteria adalah faktor-faktor yang digunakan untuk mengevaluasi laptop. Setiap kriteria memiliki bobot berdasarkan hasil wawancara. Kriteria akan ditampilkan sebagai C1, C2, C3, dst dalam perhitungan ELECTRE.</p>
        <ul>
            <li><strong>Bobot:</strong> Kepentingan kriteria (total bobot = 1.0)</li>
        </ul>
    </div>

    <!-- Form Tambah Kriteria -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-plus"></i> Tambah Kriteria Baru</h5>
        </div>
        <div class="card-body">
            <form action="input_kriteria.php" method="POST">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" required placeholder="Contoh: Harga, RAM, Processor">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="bobot" class="form-label">Bobot <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="bobot" name="bobot" step="0.01" min="0" max="1" required placeholder="0.00 - 1.00">
                            <small class="text-muted">Total bobot semua kriteria = 1.0</small>
                        </div>
                    </div>
                    
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Kriteria -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-table"></i> Daftar Kriteria (C1, C2, C3, dst)</h5>
            <div>
                <span class="badge bg-primary">Total: <?= $kriteria->num_rows ?> Kriteria</span>
            </div>
        </div>
        <div class="card-body">
            <?php if ($kriteria->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Bobot</th>
                            
                            <th>Persentase</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $total_bobot = 0;
                        while ($row = $kriteria->fetch_assoc()): 
                            $total_bobot += $row['bobot'];
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong>C<?= $no-1 ?></strong></td>
                            <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                            <td><span class="badge bg-info"><?= $row['bobot'] ?></span></td>
                            
                            <td><?= number_format($row['bobot'] * 100, 1) ?>%</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['id'] ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-info">
                            <td colspan="3"><strong>Total Bobot</strong></td>
                            <td><strong><?= number_format($total_bobot, 2) ?></strong></td>
                            <td colspan="3">
                                <?php if ($total_bobot == 1.0): ?>
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Valid</span>
                                <?php else: ?>
                                    <span class="badge bg-warning"><i class="fas fa-exclamation-triangle"></i> Total harus = 1.0</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-4">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada kriteria</h5>
                <p class="text-muted">Silakan tambah kriteria terlebih dahulu untuk memulai perhitungan ELECTRE.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

<!-- Action Buttons -->
<div class="text-center mt-4">
    <a href="admin_dashboard.php" class="btn btn-success btn-lg">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
    <!-- Bagian download template Excel dihapus sesuai permintaan -->
</div>
</div>

<!-- Edit Modals -->
<?php 
$kriteria->data_seek(0);
$no = 1;
while ($row = $kriteria->fetch_assoc()): 
?>
<div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Kriteria C<?= $no ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="input_kriteria.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <div class="mb-3">
                        <label for="nama<?= $row['id'] ?>" class="form-label">Nama Kriteria</label>
                        <input type="text" class="form-control" id="nama<?= $row['id'] ?>" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="bobot<?= $row['id'] ?>" class="form-label">Bobot</label>
                        <input type="number" class="form-control" id="bobot<?= $row['id'] ?>" name="bobot" step="0.01" min="0" max="1" value="<?= $row['bobot'] ?>" required>
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modals -->
<div class="modal fade" id="deleteModal<?= $row['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Kriteria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus kriteria <strong><?= htmlspecialchars($row['nama']) ?></strong>?</p>
                <p class="text-danger"><small>Perhatian: Menghapus kriteria akan menghapus semua nilai yang terkait!</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="delete_kriteria.php" method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $no++; endwhile; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
