<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - SPK ELECTRE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }

    .sidebar {
      height: 100vh;
      background: linear-gradient(180deg, #6a11cb, #2575fc);
      color: white;
      padding: 20px 10px;
    }

    .sidebar h4 {
      font-weight: bold;
    }

    .sidebar a {
      color: white;
      display: block;
      padding: 8px 15px;
      margin-bottom: 5px;
      text-decoration: none;
      border-radius: 6px;
    }

    .sidebar a:hover, .sidebar .active {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .submenu a {
      font-size: 0.95rem;
      padding-left: 30px;
    }

    .card-icon {
      font-size: 2rem;
    }

    .menu-label {
      font-size: 0.85rem;
      font-weight: bold;
      margin-top: 15px;
      margin-bottom: 5px;
      color: #ddd;
    }
  </style>
</head>
<body>

<?php date_default_timezone_set('Asia/Jakarta'); ?>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-3 col-lg-2 sidebar">
      <h4 class="mb-4"><i class="fas fa-bolt me-2"></i>ELECTRE</h4>
      <div class="menu-label">MANAJEMEN DATA</div>
      <a href="kriteria.php"><i class="fas fa-tasks me-2"></i> Kriteria</a>

      <!-- Dropdown Alternatif Laptop -->
      <a class="dropdown-toggle" data-bs-toggle="collapse" href="#submenuAlternatif" role="button" aria-expanded="false" aria-controls="submenuAlternatif">
        <i class="fas fa-laptop me-2"></i> Alternatif Laptop
      </a>
      <div class="collapse" id="submenuAlternatif">
        <div class="submenu ps-2">
          <a href="input_alternatif.php"><i class="fas fa-plus-circle me-1"></i> Input Alternatif</a>
          <a href="view_input_alternatif.php"><i class="fas fa-list me-1"></i> Daftar Alternatif</a>
        </div>
      </div>

      <a href="proses_transformasi.php"><i class="fas fa-sync-alt me-2"></i> Transformasi</a>

      <div class="menu-label">PERHITUNGAN</div>
      <a href="process_electre.php" class="active"><i class="fas fa-bolt me-2"></i> Proses ELECTRE <span class="badge bg-warning text-dark ms-1">Baru!</span></a>
      <a href="hasil_akhir.php"><i class="fas fa-trophy me-2"></i> Hasil Akhir</a>

      <div class="menu-label">SISTEM</div>
      <a href="tambah_admin.php"><i class="fas fa-user-plus me-2"></i> Tambah Akun</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <!-- Konten Dashboard -->
    <div class="col-md-9 col-lg-10 p-4">
      <h3 class="fw-bold">Dashboard Admin</h3>
      <p>Selamat datang, <strong>Administrator</strong></p>
      <p><small id="jam-wib"><?= date("d/m/Y H:i") ?> WIB</small></p>

      <div class="row g-3 mt-4">
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <div class="card-body text-center">
              <div class="card-icon text-primary mb-2"><i class="fas fa-tasks"></i></div>
              <h4 class="mb-1">13</h4>
              <p class="mb-0">Total Kriteria</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <div class="card-body text-center">
              <div class="card-icon text-success mb-2"><i class="fas fa-laptop"></i></div>
              <h4 class="mb-1">0</h4>
              <p class="mb-0">Total Laptop</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <div class="card-body text-center">
              <div class="card-icon text-info mb-2"><i class="fas fa-trophy"></i></div>
              <h4 class="mb-1">0</h4>
              <p class="mb-0">Hasil Ranking</p>
            </div>
          </div>
        </div>
      </div>
    </div> <!-- end konten -->

  </div> <!-- end row -->
</div> <!-- end container -->

<!-- JavaScript untuk jam realtime WIB -->
<script>
  function updateWaktuWIB() {
    const now = new Date();
    const options = {
      timeZone: 'Asia/Jakarta',
      hour12: false,
      year: 'numeric', month: '2-digit', day: '2-digit',
      hour: '2-digit', minute: '2-digit'
    };
    const formatter = new Intl.DateTimeFormat('id-ID', options);
    document.getElementById("jam-wib").innerHTML = formatter.format(now) + " WIB";
  }
  setInterval(updateWaktuWIB, 60000); // update tiap 60 detik
  updateWaktuWIB(); // jalankan saat pertama kali
</script>

</body>
</html>
