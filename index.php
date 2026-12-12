<?php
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Pengelolaan Nilai Mahasiswa</title>
</head>

<body>

    <h1>Sistem Informasi Nilai Mahasiswa</h1>

    <p>Selamat datang di aplikasi pengelolaan nilai mahasiswa.</p>

    <hr>

    <h2>Form Input Nilai Mahasiswa</h2>

    <p>
        <?php echo htmlspecialchars($pesan); ?>
    </p>

    <form method="POST">

        <label>NIM:</label><br>
        <input type="text" name="nim" required>
        <br><br>

        <label>Nama Mahasiswa:</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" required>
        <br><br>

        <label>Nilai Tugas:</label><br>
        <input type="number" name="nilai_tugas" min="0" max="100" step="0.01" required>
        <br><br>

        <label>Nilai UTS:</label><br>
        <input type="number" name="nilai_uts" min="0" max="100" step="0.01" required>
        <br><br>

        <label>Nilai UAS:</label><br>
        <input type="number" name="nilai_uas" min="0" max="100" step="0.01" required>
        <br><br>

        <button type="submit" name="simpan">
            Simpan Data
        </button>

    </form>

    <hr>

    <h2>Data Nilai Mahasiswa</h2>

    <table border="1" cellpadding="8">

        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Nilai Akhir</th>
            <th>Nilai Huruf</th>
        </tr>

        <?php
$no = 1;

if (!empty($dataMahasiswa)) {

    foreach ($dataMahasiswa as $row) {
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($row['nim']); ?></td>
    <td><?php echo htmlspecialchars($row['nama']); ?></td>
    <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
    <td><?php echo htmlspecialchars($row['nilai_akhir']); ?></td>
    <td><?php echo htmlspecialchars($row['nilai_huruf']); ?></td>
</tr>

<?php
    }

} else {
    echo "<tr><td colspan='6'>Belum ada data mahasiswa.</td></tr>";
}
?>
           
    </table>

</body>
</html>
