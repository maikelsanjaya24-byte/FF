<?php
include 'config.php';
include 'c:/xampp/htdocs/skripsi_electre1/SimpleXLSX.php'; // pastikan path benar

use Shuchkin\SimpleXLSX;

function bersihkanAngka($nilai) {
    $nilai = preg_replace('/[^0-9.,]/', '', $nilai);
    $nilai = str_replace(',', '.', $nilai); // Ganti koma dengan titik untuk desimal
    return is_numeric($nilai) ? floatval($nilai) : 0;
}

if (isset($_FILES['file_excel']) && $_FILES['file_excel']['type'] == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
    if ($xlsx = SimpleXLSX::parse($_FILES['file_excel']['tmp_name'])) {
        $rows = $xlsx->rows();
        $kriteria = $conn->query("SELECT * FROM kriteria ORDER BY id")->fetch_all(MYSQLI_ASSOC);

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            if (count($row) < 14) continue; // skip jika kolom kurang

            $nama_produk     = $row[0];
            $jumlah_core     = bersihkanAngka($row[1]);
            $base_clock      = bersihkanAngka($row[2]);
            $max_turbo       = bersihkanAngka($row[3]);
            $tipe_gpu        = $row[4];

            // Perbaikan Memori GPU
            $memori_gpu_raw = $row[5];
            if (stripos($memori_gpu_raw, 'integrated') !== false || trim($memori_gpu_raw) == '') {
                $memori_gpu = 'Integrated';
            } else {
                $memori_gpu = bersihkanAngka($memori_gpu_raw);
            }

            $ukuran_ram      = bersihkanAngka($row[6]);
            $tipe_ram        = $row[7];
            $penyimpanan     = $row[8];
            $ukuran_layar    = bersihkanAngka($row[9]);
            $resolusi_layar  = $row[10];
            $jenis_layar     = $row[11];
            $baterai         = bersihkanAngka($row[12]);
            $harga           = bersihkanAngka($row[13]);

            $stmt = $conn->prepare("INSERT INTO alternatif (nama_produk, jumlah_core, base_clock, max_turbo, tipe_gpu, memori_gpu, ukuran_ram, tipe_ram, penyimpanan, ukuran_layar, resolusi_layar, jenis_layar, baterai, harga)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) die("Query error: " . $conn->error);

            // Perhatikan: gunakan 's' (string) untuk memori_gpu
            $stmt->bind_param("sdddsssssdsssd", 
                $nama_produk, $jumlah_core, $base_clock, $max_turbo,
                $tipe_gpu, $memori_gpu, $ukuran_ram, $tipe_ram,
                $penyimpanan, $ukuran_layar, $resolusi_layar, $jenis_layar,
                $baterai, $harga
            );
            $stmt->execute();
            $id_alt = $stmt->insert_id;

            foreach ($kriteria as $k) {
                $id_kriteria = $k['id'];
                switch ($id_kriteria) {
                    case 1:  $nilai = $harga; break;
                    case 2:  $nilai = $jumlah_core; break;
                    case 3:  $nilai = $base_clock; break;
                    case 4:  $nilai = $max_turbo; break;
                    case 5:  $nilai = ($tipe_gpu == 'NVIDIA GeForce RTX 3050') ? 3 : (($tipe_gpu == 'Intel Iris Xe graphics') ? 2 : 1); break;
                    case 6:  // Untuk nilai, jika Integrated maka 0, jika angka pakai angkanya
                        $nilai = (is_numeric($memori_gpu)) ? $memori_gpu : 0;
                        break;
                    case 7:  $nilai = $ukuran_ram; break;
                    case 8:  $nilai = ($tipe_ram == 'DDR5') ? 2 : 1; break;
                    case 9:  $nilai = (strpos($penyimpanan, 'SSD') !== false) ? 2 : 1; break;
                    case 10: $nilai = $ukuran_layar; break;
                    case 11: $nilai = ($resolusi_layar == 'QHD') ? 2 : 1; break;
                    case 12: $nilai = (stripos($jenis_layar, 'IPS') !== false) ? 1 : 0.5; break;
                    case 13: $nilai = $baterai; break;
                    default: $nilai = 0;
                }
                $stmt_nilai = $conn->prepare("INSERT INTO nilai (id_alternatif, id_kriteria, nilai) VALUES (?, ?, ?)");
                $stmt_nilai->bind_param("iid", $id_alt, $id_kriteria, $nilai);
                $stmt_nilai->execute();
            }
        }
        header("Location: input_alternatif.php?upload=success");
        exit;
    } else {
        echo "Error membaca file Excel: " . SimpleXLSX::parseError();
    }
}
?>