<?php
session_start();
include 'config.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fungsi untuk backup data alternatif
function backupAlternatif($conn) {
    $backup_data = [
        'alternatif' => [],
        'nilai_alternatif' => []
    ];
    
    // Backup data alternatif
    $alternatif = $conn->query("SELECT * FROM alternatif ORDER BY id");
    while ($row = $alternatif->fetch_assoc()) {
        $backup_data['alternatif'][] = $row;
    }
    
    // Backup nilai alternatif
    $nilai = $conn->query("SELECT * FROM nilai_alternatif ORDER BY alternatif_id, kriteria_id");
    while ($row = $nilai->fetch_assoc()) {
        $backup_data['nilai_alternatif'][] = $row;
    }
    
    return $backup_data;
}

// Fungsi untuk restore data alternatif
function restoreAlternatif($conn, $backup_data) {
    // Kosongkan tabel terlebih dahulu
    $conn->query("DELETE FROM nilai_alternatif");
    $conn->query("DELETE FROM alternatif");
    
    // Reset auto increment
    $conn->query("ALTER TABLE alternatif AUTO_INCREMENT = 1");
    
    // Restore data alternatif
    foreach ($backup_data['alternatif'] as $alt) {
        $sql = "INSERT INTO alternatif (id, nama) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $alt['id'], $alt['nama']);
        $stmt->execute();
    }
    
    // Restore nilai alternatif
    foreach ($backup_data['nilai_alternatif'] as $nilai) {
        $sql = "INSERT INTO nilai_alternatif (alternatif_id, kriteria_id, nilai) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iid", $nilai['alternatif_id'], $nilai['kriteria_id'], $nilai['nilai']);
        $stmt->execute();
    }
    
    return true;
}

// Handle backup request
if (isset($_GET['action']) && $_GET['action'] === 'backup') {
    $backup_data = backupAlternatif($conn);
    
    // Set header untuk download JSON
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="backup_alternatif_' . date('Y-m-d_H-i-s') . '.json"');
    
    echo json_encode($backup_data, JSON_PRETTY_PRINT);
    exit;
}

// Handle restore request
if (isset($_FILES['backup_file']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['backup_file'];
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $fileContent = file_get_contents($file['tmp_name']);
        $backup_data = json_decode($fileContent, true);
        
        if ($backup_data && isset($backup_data['alternatif']) && isset($backup_data['nilai_alternatif'])) {
            if (restoreAlternatif($conn, $backup_data)) {
                header("Location: view_input_alternatif.php?message=Backup berhasil direstore");
            } else {
                header("Location: view_input_alternatif.php?message=Gagal restore backup");
            }
        } else {
            header("Location: view_input_alternatif.php?message=File backup tidak valid");
        }
    } else {
        header("Location: view_input_alternatif.php?message=Error upload file");
    }
    exit;
}

// Redirect jika tidak ada action
header("Location: view_input_alternatif.php");
exit;
?>
