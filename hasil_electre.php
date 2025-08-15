<?php
session_start();
include 'config.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Pastikan ada data perhitungan
if (!isset($_SESSION['electre_data'])) {
    header("Location: view_input_alternatif.php?message=Tidak ada data perhitungan");
    exit;
}

$data = $_SESSION['electre_data'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Perhitungan ELECTRE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-responsive {
            font-size: 0.9em;
        }
        .step-title {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 20px 0 10px 0;
        }
        .matrix-table {
            margin: 15px 0;
        }
        .matrix-table th, .matrix-table td {
            text-align: center;
            