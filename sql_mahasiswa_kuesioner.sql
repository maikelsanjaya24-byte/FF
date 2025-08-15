-- Tabel mahasiswa
CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    angkatan YEAR NOT NULL
);

-- Tabel jawaban kuesioner mahasiswa
CREATE TABLE IF NOT EXISTS jawaban_kuesioner_mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_mahasiswa INT NOT NULL,
    id_kriteria INT NOT NULL,
    nilai FLOAT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria) REFERENCES kriteria(id) ON DELETE CASCADE
);

-- Index untuk performa query
CREATE INDEX idx_jawaban_mahasiswa ON jawaban_kuesioner_mahasiswa(id_mahasiswa);
CREATE INDEX idx_jawaban_kriteria ON jawaban_kuesioner_mahasiswa(id_kriteria);
