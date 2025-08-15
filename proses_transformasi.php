<?php

include 'config.php';

// Ambil data alternatif
$result = $conn->query("SELECT * FROM alternatif ORDER BY id ASC");

// Fungsi untuk menghitung skor transformasi berdasarkan tabel referensi
function hitungSkorTransformasi($nilai, $tipe) {
    // Handle NULL or empty values
    if ($nilai === null || $nilai === '' || $nilai === 0) {
        return 1; // Default minimum score
    }
    
    // Convert to appropriate type
    if (is_string($nilai)) {
        $nilai = trim($nilai);
    }
    
    switch($tipe) {
        case 'harga':
            // Cost - semakin murah semakin tinggi skor
            $nilai = (int)$nilai;
            if ($nilai >= 7000000 && $nilai <= 7999999) return 6;
            elseif ($nilai >= 8000000 && $nilai <= 8999999) return 5;
            elseif ($nilai >= 9000000 && $nilai <= 9999999) return 4;
            elseif ($nilai >= 10000000 && $nilai <= 10999999) return 3;
            elseif ($nilai >= 11000000 && $nilai <= 11999999) return 2;
            else return 1;
            
        case 'core':
            // Benefit - semakin banyak core semakin tinggi skor
            $nilai = (int)$nilai;
            if ($nilai >= 8) return 6;
            elseif ($nilai >= 6) return 5;
            elseif ($nilai >= 4) return 4;
            elseif ($nilai >= 2) return 3;
            else return 2;
            
        case 'base_clock':
            // Benefit - semakin tinggi clock semakin tinggi skor
            $nilai = (float)$nilai;
            if ($nilai >= 3.6) return 6;
            elseif ($nilai >= 3.1) return 5;
            elseif ($nilai >= 2.6) return 4;
            elseif ($nilai >= 2.1) return 3;
            elseif ($nilai >= 1.6) return 2;
            else return 1;
            
        case 'max_turbo':
            // Benefit - semakin tinggi turbo semakin tinggi skor
            $nilai = (float)$nilai;
            if ($nilai >= 4.6) return 6;
            elseif ($nilai >= 4.1) return 5;
            elseif ($nilai >= 3.6) return 4;
            elseif ($nilai >= 3.1) return 3;
            elseif ($nilai >= 2.6) return 2;
            else return 1;
            
        case 'gpu':
            // Benefit - RTX > GTX > MX > UHD
            if (empty($nilai)) return 1;
            $nilai = strtoupper(trim($nilai));
            if (strpos($nilai, 'RTX') !== false) return 6;
            elseif (strpos($nilai, 'GTX') !== false) return 4;
            elseif (strpos($nilai, 'MX') !== false) return 3;
            elseif (strpos($nilai, 'UHD') !== false) return 1;
            else return 2;
            
        case 'vram':
            // Benefit - semakin besar VRAM semakin tinggi skor
            $nilai = (int)$nilai;
            if ($nilai >= 8) return 6;
            elseif ($nilai >= 6) return 5;
            elseif ($nilai >= 4) return 4;
            elseif ($nilai >= 2) return 3;
            else return 2;
            
        case 'ram':
            // Benefit - semakin besar RAM semakin tinggi skor
            $nilai = (int)$nilai;
            if ($nilai >= 16) return 6;
            elseif ($nilai >= 12) return 5;
            elseif ($nilai >= 8) return 4;
            elseif ($nilai >= 4) return 3;
            else return 2;
            
        case 'ram_type':
            // Benefit - DDR5 > DDR4 > DDR3
            if (empty($nilai)) return 1;
            $nilai = strtoupper(trim($nilai));
            if (strpos($nilai, 'DDR5') !== false) return 6;
            elseif (strpos($nilai, 'DDR4') !== false) return 4;
            elseif (strpos($nilai, 'DDR3') !== false) return 2;
            else return 1;
            
        case 'storage':
            // Benefit - NVMe > SSD > HDD
            if (empty($nilai)) return 1;
            $nilai = strtoupper(trim($nilai));
            if (strpos($nilai, 'NVME') !== false) return 6;
            elseif (strpos($nilai, 'SSD') !== false) return 4;
            elseif (strpos($nilai, 'HDD') !== false) return 2;
            else return 3;
            
        case 'screen':
            // Benefit - semakin besar screen semakin tinggi skor
            $nilai = (float)$nilai;
            if ($nilai >= 17) return 6;
            elseif ($nilai >= 16) return 5;
            elseif ($nilai >= 15) return 4;
            elseif ($nilai >= 14) return 3;
            elseif ($nilai >= 13) return 2;
            else return 1;
            
        case 'resolution':
            // Benefit - 4K > 2K > FHD > HD
            if (empty($nilai)) return 1;
            $nilai = strtoupper(trim($nilai));
            if (strpos($nilai, '4K') !== false || strpos($nilai, '3840') !== false) return 6;
            elseif (strpos($nilai, '2K') !== false || strpos($nilai, '2560') !== false) return 5;
            elseif (strpos($nilai, 'FHD') !== false || strpos($nilai, '1920') !== false) return 4;
            elseif (strpos($nilai, 'HD') !== false || strpos($nilai, '1366') !== false) return 2;
            else return 3;
            
        case 'screen_type':
            // Benefit - IPS > VA > TN
            if (empty($nilai)) return 1;
            $nilai = strtoupper(trim($nilai));
            if (strpos($nilai, 'IPS') !== false) return 6;
            elseif (strpos($nilai, 'VA') !== false) return 4;
            elseif (strpos($nilai, 'TN') !== false) return 2;
            else return 3;
            
        case 'battery':
            // Benefit - semakin besar kapasitas semakin tinggi skor
            $nilai = (int)$nilai;
            if ($nilai >= 90) return 6;
            elseif ($nilai >= 80) return 5;
            elseif ($nilai >= 70) return 4;
            elseif ($nilai >= 60) return 3;
            elseif ($nilai >= 50) return 2;
            else return 1;
            
        default:
            return 1;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Transformasi Data Alternatif</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 8px 32px rgba(80, 80, 160, 0.10);
    }
    .card-header {
      border-radius: 16px 16px 0 0 !important;
    }
    .table th, .table td {
      vertical-align: middle !important;
      font-size: 1rem;
    }
    .table th {
      background: #eafaf1;
      color: #222;
      font-weight: 600;
    }
    .table th.bg-danger {
      background: #f8d7da !important;
      color: #b02a37 !important;
    }
    .table th, .table td {
      text-align: center;
    }
    .btn-warning {
      font-weight: 600;
    }
    .btn-success {
      font-weight: 600;
    }
    .table thead th {
      white-space: nowrap;
    }
    .card-header .btn {
      float: right;
      margin-left: 8px;
    }
  </style>
</head>
<body>
<div class="container mt-4">
  <a href="admin_dashboard.php" class="btn btn-success mb-3">
    <i class="bi bi-arrow-left-circle"></i> Kembali 
  </a>

  <h3 class="text-success fw-bold">
    <i class="bi bi-arrow-left-right"></i> Transformasi Data Alternatif
  </h3>

  <div class="alert alert-primary mt-3">
    <h5><i class="bi bi-info-circle-fill"></i> Informasi Transformasi</h5>
    <p>Data alternatif telah ditransformasi menjadi skor numerik (1–6) untuk setiap kriteria berdasarkan tabel referensi:</p>
    <ul>
      <li><b>C1 – Harga</b>: Cost (semakin murah semakin tinggi skor)</li>
      <li><b>C2 – Core</b>: Benefit (semakin banyak core semakin tinggi skor)</li>
      <li><b>C3 – Base Clock</b>: Benefit (semakin tinggi clock semakin tinggi skor)</li>
      <li><b>C4 – Turbo</b>: Benefit (semakin tinggi turbo semakin tinggi skor)</li>
      <li><b>C5 – GPU Type</b>: Benefit (RTX > GTX > MX > UHD)</li>
      <li><b>C6 – VRAM</b>: Benefit (semakin besar VRAM semakin tinggi skor)</li>
      <li><b>C7 – RAM</b>: Benefit (semakin besar RAM semakin tinggi skor)</li>
      <li><b>C8 – RAM Type</b>: Benefit (DDR5 > DDR4 > DDR3)</li>
      <li><b>C9 – Storage</b>: Benefit (NVMe > SSD > HDD)</li>
      <li><b>C10 – Screen Size</b>: Benefit (semakin besar semakin tinggi skor)</li>
      <li><b>C11 – Resolution</b>: 4K > 2K > FHD > HD</li>
      <li><b>C12 – Screen Type</b>: IPS > VA > TN</li>
      <li><b>C13 – Battery</b>: semakin besar kapasitas semakin tinggi skor</li>
    </ul>
  </div>

  <div class="card mb-4 border-success">
    <div class="card-header bg-success text-white fw-bold">
      <i class="bi bi-table"></i> Hasil Transformasi Data Alternatif
      <a href="process_electre.php" class="btn btn-warning btn-sm fw-bold">
        <i class="bi bi-calculator"></i> Lanjut ke ELECTRE
      </a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered m-0 text-center align-middle">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Nama Produk</th>
              <th class="bg-danger text-white">C1 Harga</th>
              <th>C2 Core</th>
              <th>C3 Base Clock</th>
              <th>C4 Turbo</th>
              <th>C5 GPU</th>
              <th>C6 VRAM</th>
              <th>C7 RAM</th>
              <th>C8 RAM Type</th>
              <th>C9 Storage</th>
              <th>C10 Screen</th>
              <th>C11 Resolution</th>
              <th>C12 Type</th>
              <th>C13 Battery</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                $no = 1;
                while ($row = $result->fetch_assoc()) {
                    // Hitung skor transformasi untuk setiap kriteria
                    $skor = [
                        'harga' => hitungSkorTransformasi($row['harga'] ?? null, 'harga'),
                        'core' => hitungSkorTransformasi($row['jumlah_core'] ?? null, 'core'),
                        'base_clock' => hitungSkorTransformasi($row['base_clock'] ?? null, 'base_clock'),
                        'max_turbo' => hitungSkorTransformasi($row['max_turbo'] ?? null, 'max_turbo'),
                        'gpu' => hitungSkorTransformasi($row['tipe_gpu'] ?? null, 'gpu'),
                        'vram' => hitungSkorTransformasi($row['memori_gpu'] ?? null, 'vram'),
                        'ram' => hitungSkorTransformasi($row['ukuran_ram'] ?? null, 'ram'),
                        'ram_type' => hitungSkorTransformasi($row['tipe_ram'] ?? null, 'ram_type'),
                        'storage' => hitungSkorTransformasi($row['penyimpanan'] ?? null, 'storage'),
                        'screen' => hitungSkorTransformasi($row['ukuran_layar'] ?? null, 'screen'),
                        'resolution' => hitungSkorTransformasi($row['resolusi_layar'] ?? null, 'resolution'),
                        'screen_type' => hitungSkorTransformasi($row['jenis_layar'] ?? null, 'screen_type'),
                        'battery' => hitungSkorTransformasi($row['baterai'] ?? null, 'battery')
                    ];
                    
                    echo "<tr>";
                    echo "<td>{$no}</td>";
                    echo "<td>{$row['nama_produk']}</td>";
                    echo "<td>{$skor['harga']}</td>";
                    echo "<td>{$skor['core']}</td>";
                    echo "<td>{$skor['base_clock']}</td>";
                    echo "<td>{$skor['max_turbo']}</td>";
                    echo "<td>{$skor['gpu']}</td>";
                    echo "<td>{$skor['vram']}</td>";
                    echo "<td>{$skor['ram']}</td>";
                    echo "<td>{$skor['ram_type']}</td>";
                    echo "<td>{$skor['storage']}</td>";
                    echo "<td>{$skor['screen']}</td>";
                    echo "<td>{$skor['resolution']}</td>";
                    echo "<td>{$skor['screen_type']}</td>";
                    echo "<td>{$skor['battery']}</td>";
                    echo "</tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='15'>Data alternatif belum tersedia.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <a href="process_electre.php" class="btn btn-lg btn-success d-block w-100 fw-bold">
    <i class="bi bi-calculator"></i> Lanjut ke Perhitungan ELECTRE
  </a>
</div>
</body>
</html>
