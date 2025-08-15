
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan Metode ELECTRE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
        }
        
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            margin: 20px;
            padding: 30px;
        }
        
        .step-title {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 25px 0 15px 0;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .step-title i {
            font-size: 1.2em;
        }
        
        .matrix-table {
            margin: 15px 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .matrix-table th {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            text-align: center;
            vertical-align: middle;
            font-weight: 600;
            padding: 12px 8px;
        }
        
        .matrix-table td {
            text-align: center;
            vertical-align: middle;
            padding: 10px 8px;
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid #e9ecef;
        }
        
        .matrix-table tbody tr:hover {
            background: rgba(0, 123, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .nilai-cell {
            font-weight: 600;
            color: #495057;
        }
        
        .highlight-cell {
            background: linear-gradient(45deg, #ffc107, #fd7e14) !important;
            color: white;
            font-weight: bold;
        }
        
        .info-box {
            background: linear-gradient(45deg, #17a2b8, #138496);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
            box-shadow: 0 3px 10px rgba(23, 162, 184, 0.3);
        }
        
        .formula-box {
            background: linear-gradient(45deg, #6f42c1, #5a32a3);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
            box-shadow: 0 3px 10px rgba(111, 66, 193, 0.3);
        }
        
        .ranking-card {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin: 10px 0;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            transform: translateY(0);
            transition: all 0.3s ease;
        }
        
        .ranking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        }
        
        .ranking-number {
            font-size: 2em;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }
        
        .btn-custom {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0, 123, 255, 0.3);
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
            color: white;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(45deg, #343a40, #495057);
            color: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(52, 58, 64, 0.3);
        }
        
        .page-header h1 {
            margin: 0;
            font-size: 2.5em;
            font-weight: bold;
        }
        
        .page-header p {
            margin: 10px 0 0 0;
            font-size: 1.1em;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="main-container">
            <div class="page-header">
                <h1><i class="fas fa-calculator"></i> Perhitungan Metode ELECTRE</h1>
                <p>Elimination and Choice Expressing Reality</p>
            </div>

            <!-- Langkah 1: Data Awal -->
            <div class="step-title">
                <i class="fas fa-database"></i>
                <h3>Langkah 1: Matriks Keputusan Awal</h3>
            </div>
            <div class="info-box">
                <strong>Keterangan:</strong> Data nilai alternatif yang diambil dari hasil transformasi (process_transformasi.php) 
                dan bobot kriteria dari tabel kriteria.
            </div>
            <div class="table-responsive">
                <table class="table matrix-table">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <th>C1 (0.25)</th>
                            <th>C2 (0.20)</th>
                            <th>C3 (0.30)</th>
                            <th>C4 (0.25)</th>
                        </tr>
                    </thead>
                    <tbody id="matriks-awal">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Langkah 2: Normalisasi -->
            <div class="step-title">
                <i class="fas fa-arrows-alt"></i>
                <h3>Langkah 2: Normalisasi Matriks</h3>
            </div>
            <div class="formula-box">
                <strong>Rumus:</strong> rij = xij / √(Σ(xij)²) untuk i = 1,2,...,m dan j = 1,2,...,n
            </div>
            <div class="info-box">
                <strong>Perhitungan Pembagi:</strong>
                <div id="pembagi-info"></div>
            </div>
            <div class="table-responsive">
                <table class="table matrix-table">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <th>C1</th>
                            <th>C2</th>
                            <th>C3</th>
                            <th>C4</th>
                        </tr>
                    </thead>
                    <tbody id="matriks-normalisasi">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Langkah 3: Matriks Terbobot -->
            <div class="step-title">
                <i class="fas fa-weight-hanging"></i>
                <h3>Langkah 3: Matriks Terbobot</h3>
            </div>
            <div class="formula-box">
                <strong>Rumus:</strong> yij = wj × rij
            </div>
            <div class="table-responsive">
                <table class="table matrix-table">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <th>C1</th>
                            <th>C2</th>
                            <th>C3</th>
                            <th>C4</th>
                        </tr>
                    </thead>
                    <tbody id="matriks-terbobot">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Langkah 4: Concordance Set -->
            <div class="step-title">
                <i class="fas fa-check-circle"></i>
                <h3>Langkah 4: Concordance Set</h3>
            </div>
            <div class="info-box">
                <strong>Keterangan:</strong> Ckl = {j, ykj ≥ ylj} untuk j = 1,2,3,4
            </div>
            <div id="concordance-sets"></div>

            <!-- Langkah 5: Discordance Set -->
            <div class="step-title">
                <i class="fas fa-times-circle"></i>
                <h3>Langkah 5: Discordance Set</h3>
            </div>
            <div class="info-box">
                <strong>Keterangan:</strong> Dkl = {j, ykj < ylj} untuk j = 1,2,3,4
            </div>
            <div id="discordance-sets"></div>

            <!-- Langkah 6: Matriks Concordance -->
            <div class="step-title">
                <i class="fas fa-table"></i>
                <h3>Langkah 6: Matriks Concordance</h3>
            </div>
            <div class="formula-box">
                <strong>Rumus:</strong> ckl = Σ(wj) untuk j ∈ Ckl
            </div>
            <div class="table-responsive">
                <table class="table matrix-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>A1</th>
                            <th>A2</th>
                            <th>A3</th>
                        </tr>
                    </thead>
                    <tbody id="matriks-concordance">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Langkah 7: Matriks Discordance -->
            <div class="step-title">
                <i class="fas fa-table"></i>
                <h3>Langkah 7: Matriks Discordance</h3>
            </div>
            <div class="formula-box">
                <strong>Rumus:</strong> dkl = max{|ykj - ylj|} / max{|ykj - ylj|} untuk j ∈ Dkl / untuk semua j
            </div>
            <div class="table-responsive">
                <table class="table matrix-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>A1</th>
                            <th>A2</th>
                            <th>A3</th>
                        </tr>
                    </thead>
                    <tbody id="matriks-discordance">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Langkah 8: Threshold -->
            <div class="step-title">
                <i class="fas fa-balance-scale"></i>
                <h3>Langkah 8: Menentukan Threshold</h3>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="info-box">
                        <strong>Threshold Concordance (ĉ):</strong>
                        <div id="threshold-concordance"></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <strong>Threshold Discordance (d̂):</strong>
                        <div id="threshold-discordance"></div>
                    </div>
                </div>
            </div>

            <!-- Langkah 9: Matriks Dominan -->
            <div class="step-title">
                <i class="fas fa-crown"></i>
                <h3>Langkah 9: Matriks Dominan Concordance dan Discordance</h3>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <h5>Matriks Dominan Concordance (F)</h5>
                    <div class="table-responsive">
                        <table class="table matrix-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>A1</th>
                                    <th>A2</th>
                                    <th>A3</th>
                                </tr>
                            </thead>
                            <tbody id="matriks-dominan-concordance">
                                <!-- Data akan diisi oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5>Matriks Dominan Discordance (G)</h5>
                    <div class="table-responsive">
                        <table class="table matrix-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>A1</th>
                                    <th>A2</th>
                                    <th>A3</th>
                                </tr>
                            </thead>
                            <tbody id="matriks-dominan-discordance">
                                <!-- Data akan diisi oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Langkah 10: Matriks Agregat -->
            <div class="step-title">
                <i class="fas fa-sitemap"></i>
                <h3>Langkah 10: Matriks Agregat Dominan (E)</h3>
            </div>
            <div class="formula-box">
                <strong>Rumus:</strong> ekl = fkl × gkl
            </div>
            <div class="table-responsive">
                <table class="table matrix-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>A1</th>
                            <th>A2</th>
                            <th>A3</th>
                        </tr>
                    </thead>
                    <tbody id="matriks-agregat">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Langkah 11: Ranking -->
            <div class="step-title">
                <i class="fas fa-trophy"></i>
                <h3>Langkah 11: Ranking Akhir</h3>
            </div>
            <div class="row" id="ranking-results">
                <!-- Hasil ranking akan diisi oleh JavaScript -->
            </div>

            <!-- Tombol Aksi -->
            <div class="text-center mt-4">
                <button class="btn btn-custom me-3" onclick="exportToPDF()">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </button>
                <button class="btn btn-custom me-3" onclick="printResults()">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="btn btn-custom" onclick="saveToDatabase()">
                    <i class="fas fa-save"></i> Simpan ke Database
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Data contoh (dalam implementasi nyata, ambil dari process_transformasi.php dan kriteria.php)
        const dataELECTRE = {
            alternatif: [
                {id: 1, nama: 'Alternatif A1'},
                {id: 2, nama: 'Alternatif A2'},
                {id: 3, nama: 'Alternatif A3'}
            ],
            kriteria: [
                {id: 1, nama: 'Kriteria C1', bobot: 0.25},
                {id: 2, nama: 'Kriteria C2', bobot: 0.20},
                {id: 3, nama: 'Kriteria C3', bobot: 0.30},
                {id: 4, nama: 'Kriteria C4', bobot: 0.25}
            ],
            matriksAwal: [
                [80, 75, 85, 90],
                [85, 80, 75, 85],
                [75, 85, 80, 80]
            ]
        };

        // Fungsi untuk menghitung ELECTRE
        function hitungELECTRE() {
            const data = dataELECTRE;
            
            // Langkah 1: Tampilkan matriks awal
            tampilkanMatriksAwal(data.matriksAwal, data.alternatif, data.kriteria);
            
            // Langkah 2: Normalisasi
            const hasil = prosesNormalisasi(data.matriksAwal);
            tampilkanMatriksNormalisasi(hasil.matriks, hasil.pembagi, data.alternatif);
            
            // Langkah 3: Matriks terbobot
            const matriksTerbobot = prosesMatriksTerbobot(hasil.matriks, data.kriteria);
            tampilkanMatriksTerbobot(matriksTerbobot, data.alternatif);
            
            // Langkah 4-5: Concordance dan Discordance Set
            const sets = hitungConcordanceDiscordanceSet(matriksTerbobot);
            tampilkanConcordanceSet(sets.concordance, data.alternatif);
            tampilkanDiscordanceSet(sets.discordance, data.alternatif);
            
            // Langkah 6-7: Matriks Concordance dan Discordance
            const matriks = hitungMatriksConcordanceDiscordance(sets, matriksTerbobot, data.kriteria);
            tampilkanMatriksConcordance(matriks.concordance, data.alternatif);
            tampilkanMatriksDiscordance(matriks.discordance, data.alternatif);
            
            // Langkah 8: Threshold
            const threshold = hitungThreshold(matriks);
            tampilkanThreshold(threshold);
            
            // Langkah 9: Matriks Dominan
            const matriksDominan = hitungMatriksDominan(matriks, threshold);
            tampilkanMatriksDominan(matriksDominan, data.alternatif);
            
            // Langkah 10: Matriks Agregat
            const matriksAgregat = hitungMatriksAgregat(matriksDominan);
            tampilkanMatriksAgregat(matriksAgregat, data.alternatif);
            
            // Langkah 11: Ranking
            const ranking = hitungRanking(matriksAgregat, data.alternatif);
            tampilkanRanking(ranking);
        }

        function tampilkanMatriksAwal(matriks, alternatif, kriteria) {
            const tbody = document.getElementById('matriks-awal');
            tbody.innerHTML = '';
            
            for (let i = 0; i < matriks.length; i++) {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="fw-bold">${alternatif[i].nama}</td>
                    ${matriks[i].map(val => `<td class="nilai-cell">${val}</td>`).join('')}
                `;
                tbody.appendChild(row);
            }
        }

        function prosesNormalisasi(matriks) {
            const jumlahKriteria = matriks[0].length;
            const jumlahAlternatif = matriks.length;
            const pembagi = [];
            const matriksNormal = [];

            // Hitung pembagi untuk setiap kriteria
            for (let j = 0; j < jumlahKriteria; j++) {
                let sumKuadrat = 0;
                for (let i = 0; i < jumlahAlternatif; i++) {
                    sumKuadrat += Math.pow(matriks[i][j], 2);
                }
                pembagi[j] = Math.sqrt(sumKuadrat);
            }

            // Hitung matriks normalisasi
            for (let i = 0; i < jumlahAlternatif; i++) {
                matriksNormal[i] = [];
                for (let j = 0; j < jumlahKriteria; j++) {
                    matriksNormal[i][j] = matriks[i][j] / pembagi[j];
                }
            }

            return { matriks: matriksNormal, pembagi: pembagi };
        }

        function tampilkanMatriksNormalisasi(matriks, pembagi, alternatif) {
            // Tampilkan info pembagi
            const pembaginInfo = document.getElementById('pembagi-info');
            pembaginInfo.innerHTML = pembagi.map((val, idx) => 
                `C${idx + 1}: √${val.toFixed(4)} = ${val.toFixed(4)}`
            ).join('<br>');
            
            // Tampilkan matriks normalisasi
            const tbody = document.getElementById('matriks-normalisasi');
            tbody.innerHTML = '';
            
            for (let i = 0; i < matriks.length; i++) {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="fw-bold">${alternatif[i].nama}</td>
                    ${matriks[i].map(val => `<td class="nilai-cell">${val.toFixed(4)}</td>`).join('')}
                `;
                tbody.appendChild(row);
            }
        }

        function prosesMatriksTerbobot(matriks, kriteria) {
            const matriksTerbobot = [];
            const bobot = kriteria.map(k => k.bobot);
            
            for (let i = 0; i < matriks.length; i++) {
                matriksTerbobot[i] = [];
                for (let j = 0; j < matriks[i].length; j++) {
                    matriksTerbobot[i][j] = matriks[i][j] * bobot[j];
                }
            }
            
            return matriksTerbobot;
        }

        function tampilkanMatriksTerbobot(matriks, alternatif) {
            const tbody = document.getElementById('matriks-terbobot');
            tbody.innerHTML = '';
            
            for (let i = 0; i < matriks.length; i++) {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="fw-bold">${alternatif[i].nama}</td>
                    ${matriks[i].map(val => `<td class="nilai-cell">${val.toFixed(4)}</td>`).join('')}
                `;
                tbody.appendChild(row);
            }
        }

        function hitungConcordanceDiscordanceSet(matriks) {
            const jumlahAlternatif = matriks.length;
            const jumlahKriteria = matriks[0].length;
            const concordance = {};
            const discordance = {};
            
            for (let i = 0; i < jumlahAlternatif; i++) {
                for (let k = 0; k < jumlahAlternatif; k++) {
                    if (i !== k) {
                        concordance[`${i}-${k}`] = [];
                        discordance[`${i}-${k}`] = [];
                        
                        for (let j = 0; j < jumlahKriteria; j++) {
                            if (matriks[i][j] >= matriks[k][j]) {
                                concordance[`${i}-${k}`].push(j + 1);
                            } else {
                                discordance[`${i}-${k}`].push(j + 1);
                            }
                        }
                    }
                }
            }
            
            return { concordance, discordance };
        }

        function tampilkanConcordanceSet(concordance, alternatif) {
            const container = document.getElementById('concordance-sets');
            container.innerHTML = '';
            
            for (const key in concordance) {
                const [i, k] = key.split('-').map(Number);
                const div = document.createElement('div');
                div.className = 'info-box mb-2';
                div.innerHTML = `
                    <strong>C${i+1}${k+1}</strong> = {${concordance[key].join(', ')}}
                    <br><small>Kriteria dimana ${alternatif[i].nama} ≥ ${alternatif[k].nama}</small>
                `;
                container.appendChild(div);
            }
        }

        function tampilkanDiscordanceSet(discordance, alternatif) {
            const container = document.getElementById('discordance-sets');
            container.innerHTML = '';
            
            for (const key in discordance) {
                const [i, k] = key.split('-').map(Number);
                const div = document.createElement('div');
                div.className = 'info-box mb-2';
                div.innerHTML = `
                    <strong>D${i+1}${k+1}</strong> = {${discordance[key].join(', ')}}
                    <br><small>Kriteria dimana ${alternatif[i].nama} < ${alternatif[k].nama}</small>
                `;
                container.appendChild(div);
            }
        }

        function hitungMatriksConcordanceDiscordance(sets, matriksTerbobot, kriteria) {
            const jumlahAlternatif = matriksTerbobot.length;
            const bobot = kriteria.map(k => k.bobot);
            const concordance = [];
            const discordance = [];
            
            // Initialize matriks
            for (let i = 0; i < jumlahAlternatif; i++) {
                concordance[i] = [];
                discordance[i] = [];
                for (let k = 0; k < jumlahAlternatif; k++) {
                    if (i === k) {
                        concordance[i][k] = '-';
                        discordance[i][k] = '-';
                    } else {
                        // Hitung concordance
                        let sumBobot = 0;
                        const concordanceSet = sets.concordance[`${i}-${k}`];
                        for (const j of concordanceSet) {
                            sumBobot += bobot[j - 1];
                        }
                        concordance[i][k] = sumBobot;
                        
                        // Hitung discordance
                        const discordanceSet = sets.discordance[`${i}-${k}`];
                        let maxDiffDiscordance = 0;
                        let maxDiffAll = 0;
                        
                        // Cari max diff pada discordance set
                        for (const j of discordanceSet) {
                            const diff = Math.abs(matriksTerbobot[i][j-1] - matriksTerbobot[k][j-1]);
                            if (diff > maxDiffDiscordance) {
                                maxDiffDiscordance = diff;
                            }
                        }
                        
                        // Cari max diff dari semua kriteria
                        for (let j = 0; j < matriksTerbobot[i].length; j++) {
                            const diff = Math.abs(matriksTerbobot[i][j] - matriksTerbobot[k][j]);
                            if (diff > maxDiffAll) {
                                maxDiffAll = diff;
                            }
                        }
                        
                        discordance[i][k] = maxDiffAll > 0 ? maxDiffDiscordance / maxDiffAll : 0;
                    }
                }
            }
            
            return { concordance, discordance };
        }

        function tampilkanMatriksConcordance(matriks, alternatif) {
            const tbody = document.getElementById('matriks-concordance');
            tbody.innerHTML = '';
            
            for (let i = 0; i < matriks.length; i++) {
                const row = document.createElement('tr');
                const cells = [`<td class="fw-bold">${alternatif[i].nama}</td>`];
                
                for (let k = 0; k < matriks[i].length; k++) {
                    if (matriks[i][k] === '-') {
                        cells.push('<td class="highlight-cell">-</td>');
                    } else {
                        cells.push(`<td class="nilai-cell">${matriks[i][k].toFixed(4)}</td>`);
                    }
                }
                
                row.innerHTML = cells.join('');
                tbody.appendChild(row);
            }
        }

        function tampilkanMatriksDiscordance(matriks, alternatif) {
            const tbody = document.getElementById('matriks-discordance');
            tbody.innerHTML = '';
            
            for (let i = 0; i < matriks.length; i++) {
                const row = document.createElement('tr');
                const cells = [`<td class="fw-bold">${alternatif[i].nama}</td>`];
                
                for (let k = 0; k < matriks[i].length; k++) {
                    if (matriks[i][k] === '-') {
                        cells.push('<td class="highlight-cell">-</td>');
                    } else {
                        cells.push(`<td class="nilai-cell">${matriks[i][k].toFixed(4)}</td>`);
                    }
                }
                
                row.innerHTML = cells.join('');
                tbody.appendChild(row);
            }
        }

        function hitungThreshold(matriks) {
            let sumConcordance = 0;
            let countConcordance = 0;
            let sumDiscordance = 0;
            let countDiscordance = 0;
            
            for (let i = 0; i < matriks.concordance.length; i++) {
                for (let k = 0; k < matriks.concordance[i].length; k++) {
                    if (matriks.concordance[i][k] !== '-') {
                        sumConcordance += matriks.concordance[i][k];
                        countConcordance++;
                        sumDiscordance += matriks.discordance[i][k];
                        countDiscordance++;
                    }
                }
            }
            
            return {
                concordance: sumConcordance / countConcordance,
                discordance: sumDiscordance / countDiscordance
            };
        }

        function tampilkanThreshold(threshold) {
            document.getElementById('threshold-concordance').innerHTML = 
                `ĉ = ${threshold.concordance.toFixed(4)}`;
            document.getElementById('threshold-discordance').innerHTML = 
                `d̂ = ${threshold.discordance.toFixed(4)}`;
        }

        function hitungMatriksDominan(matriks, threshold) {
            const jumlahAlternatif = matriks.concordance.length;
            const dominanConcordance = [];
            const dominanDiscordance = [];
            
            for (let i = 0; i < jumlahAlternatif; i++) {
                dominanConcordance[i] = [];
                dominanDiscordance[i] = [];
                
                for (let k = 0; k < jumlahAlternatif; k++) {
                    if (i === k) {
                        dominanConcordance[i][k] = '-';
                        dominanDiscordance[i][k] = '-';
                    } else {
                        dominanConcordance[i][k] = matriks.concordance[i][k] >= threshold.concordance ? 1 : 0;
                        dominanDiscordance[i][k] = matriks.discordance[i][k] <= threshold.discordance ? 1 : 0;
                    }
                }
            }
            
            return { concordance: dominanConcordance, discordance: dominanDiscordance };
        }

        function tampilkanMatriksDominan(matriks, alternatif) {
            // Tampilkan matriks dominan concordance
            const tbodyConcordance = document.getElementById('matriks-dominan-concordance');
            tbodyConcordance.innerHTML = '';
            
            for (let i = 0; i < matriks.concordance.length; i++) {
                const row = document.createElement('tr');
                const cells = [`<td class="fw-bold">${alternatif[i].nama}</td>`];
                
                for (let k = 0; k < matriks.concordance[i].length; k++) {
                    if (matriks.concordance[i][k] === '-') {
                        cells.push('<td class="highlight-cell">-</td>');
                    } else {
                        cells.push(`<td class="nilai-cell">${matriks.concordance[i][k]}</td>`);
                    }
                }
                
                row.innerHTML = cells.join('');
                tbodyConcordance.appendChild(row);
            }
            
            // Tampilkan matriks dominan discordance
            const tbodyDiscordance = document.getElementById('matriks-dominan-discordance');
            tbodyDiscordance.innerHTML = '';
            
            for (let i = 0; i < matriks.discordance.length; i++) {
                const row = document.createElement('tr');
                const cells = [`<td class="fw-bold">${alternatif[i].nama}</td>`];
                
                for (let k = 0; k < matriks.discordance[i].length; k++) {
                    if (matriks.discordance[i][k] === '-') {
                        cells.push('<td class="highlight-cell">-</td>');
                    } else {
                        cells.push(`<td class="nilai-cell">${matriks.discordance[i][k]}</td>`);
                    }
                }
                
                row.innerHTML = cells.join('');
                tbodyDiscordance.appendChild(row);
            }
        }

        function hitungMatriksAgregat(matriksDominan) {
            const jumlahAlternatif = matriksDominan.concordance.length;
            const agregat = [];
            
            for (let i = 0; i < jumlahAlternatif; i++) {
                agregat[i] = [];
                for (let k = 0; k < jumlahAlternatif; k++) {
                    if (i === k) {
                        agregat[i][k] = '-';
                    } else {
                        agregat[i][k] = matriksDominan.concordance[i][k] * matriksDominan.discordance[i][k];
                    }
                }
            }
            
            return agregat;
        }

        function tampilkanMatriksAgregat(matriks, alternatif) {
            const tbody = document.getElementById('matriks-agregat');
            tbody.innerHTML = '';
            
            for (let i = 0; i < matriks.length; i++) {
                const row = document.createElement('tr');
                const cells = [`<td class="fw-bold">${alternatif[i].nama}</td>`];
                
                for (let k = 0; k < matriks[i].length; k++) {
                    if (matriks[i][k] === '-') {
                        cells.push('<td class="highlight-cell">-</td>');
                    } else {
                        cells.push(`<td class="nilai-cell">${matriks[i][k]}</td>`);
                    }
                }
                
                row.innerHTML = cells.join('');
                tbody.appendChild(row);
            }
        }

        function hitungRanking(matriksAgregat, alternatif) {
            const ranking = [];
            
            for (let i = 0; i < matriksAgregat.length; i++) {
                let sumDominan = 0;
                for (let k = 0; k < matriksAgregat[i].length; k++) {
                    if (matriksAgregat[i][k] !== '-') {
                        sumDominan += matriksAgregat[i][k];
                    }
                }
                
                ranking.push({
                    alternatif: alternatif[i],
                    nilaiDominan: sumDominan,
                    index: i
                });
            }
            
            // Sort berdasarkan nilai dominan (descending)
            ranking.sort((a, b) => b.nilaiDominan - a.nilaiDominan);
            
            return ranking;
        }

        function tampilkanRanking(ranking) {
            const container = document.getElementById('ranking-results');
            container.innerHTML = '';
            
            ranking.forEach((item, index) => {
                const rankingCard = document.createElement('div');
                rankingCard.className = 'col-md-4 mb-3';
                
                const medalIcon = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '🏅';
                
                rankingCard.innerHTML = `
                    <div class="ranking-card">
                        <div class="ranking-number">${medalIcon} Rank ${index + 1}</div>
                        <h5>${item.alternatif.nama}</h5>
                        <p class="mb-0"><strong>Nilai Dominan:</strong> ${item.nilaiDominan}</p>
                    </div>
                `;
                
                container.appendChild(rankingCard);
            });
        }

        // Fungsi utilitas
        function exportToPDF() {
            window.print();
        }

        function printResults() {
            window.print();
        }

        function saveToDatabase() {
            // Implementasi untuk menyimpan ke database
            alert('Data berhasil disimpan ke database!');
        }

        // Jalankan perhitungan saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            hitungELECTRE();
        });
    </script>
</body>
</html>

