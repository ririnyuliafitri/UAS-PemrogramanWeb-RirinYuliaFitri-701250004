<?php
// Halaman utama: form input nilai dan tabel data mahasiswa
session_start();
require_once 'config/koneksi.php';
require_once 'classes/Mahasiswa.php';

// Membuat koneksi database
$database = new Database();
$db = $database->getConnection();

// Membuat objek mahasiswa
$mahasiswa = new Mahasiswa($db);

// Proses menyimpan data mahasiswa
if (isset($_POST['simpan'])) {
    $_SESSION['pesan'] = $mahasiswa->tambah(
        $_POST['nim'],
        $_POST['nama'],
        $_POST['jurusan'],
        $_POST['nilai_tugas'],
        $_POST['nilai_uts'],
        $_POST['nilai_uas']
    );
    header("Location: index.php");
    exit;
}

$pesan = $_SESSION['pesan'] ?? "";
unset($_SESSION['pesan']);

// Mengambil data mahasiswa
$dataMahasiswa = $mahasiswa->tampilkan();

// Ringkasan (perulangan foreach)
$jumlah = count($dataMahasiswa);
$total = 0;
$tertinggi = 0;
foreach ($dataMahasiswa as $r) {
    $total += $r['nilai_akhir'];
    if ($r['nilai_akhir'] > $tertinggi) {
        $tertinggi = $r['nilai_akhir'];
    }
}
$rata = $jumlah > 0 ? $total / $jumlah : 0;
$warna = ['A' => 'success', 'B' => 'primary', 'C' => 'info', 'D' => 'warning', 'E' => 'danger'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengelolaan Nilai Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold">🎓 Sistem Informasi Nilai Mahasiswa</span>
    </div>
</nav>

<div class="container">

    <?php if ($pesan !== ""): ?>
        <div class="alert alert-<?= strpos($pesan, 'berhasil') !== false ? 'success' : 'danger' ?>">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm text-center"><div class="card-body">
                <div class="text-muted">Jumlah Mahasiswa</div>
                <div class="display-6 fw-bold"><?= $jumlah ?></div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-center"><div class="card-body">
                <div class="text-muted">Rata-rata Nilai Akhir</div>
                <div class="display-6 fw-bold text-primary"><?= number_format($rata, 2) ?></div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-center"><div class="card-body">
                <div class="text-muted">Nilai Tertinggi</div>
                <div class="display-6 fw-bold text-success"><?= number_format($tertinggi, 2) ?></div>
            </div></div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold">Form Input Nilai Mahasiswa</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Mahasiswa</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nilai Tugas</label>
                    <input type="number" name="nilai_tugas" class="form-control" min="0" max="100" step="0.01" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nilai UTS</label>
                    <input type="number" name="nilai_uts" class="form-control" min="0" max="100" step="0.01" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nilai UAS</label>
                    <input type="number" name="nilai_uas" class="form-control" min="0" max="100" step="0.01" required>
                </div>
                <div class="col-12">
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-5">
        <div class="card-header fw-bold">Data Nilai Mahasiswa</div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th><th>NIM</th><th>Nama</th>
                        <th>Jurusan</th><th>Nilai Akhir</th><th>Nilai Huruf</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($dataMahasiswa)): ?>
                    <tr><td colspan="6" class="text-center">Belum ada data mahasiswa.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($dataMahasiswa as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nim']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['jurusan']) ?></td>
                        <td><?= htmlspecialchars($row['nilai_akhir']) ?></td>
                        <td>
                            <span class="badge bg-<?= $warna[$row['nilai_huruf']] ?? 'secondary' ?> fs-6">
                                <?= htmlspecialchars($row['nilai_huruf']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>