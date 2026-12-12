
<?php
// Class Mahasiswa: mengelola data dan perhitungan nilai mahasiswa
class Mahasiswa {

    // Property
    private $koneksi;

    // Constructor
    public function __construct($db) {
        $this->koneksi = $db;
    }

    // Fungsi menghitung nilai akhir
    public function hitungNilai($tugas, $uts, $uas) {
        return ($tugas * 0.30) +
               ($uts * 0.30) +
               ($uas * 0.40);
    }

    // Fungsi menentukan nilai huruf
    public function konversiHuruf($nilai) {
        switch (true) {
            case ($nilai >= 85):
                return "A";
            case ($nilai >= 75):
                return "B";
            case ($nilai >= 65):
                return "C";
            case ($nilai >= 50):
                return "D";
            default:
                return "E";
        }
    }

    // Fungsi menambahkan data mahasiswa
    public function tambah($nim, $nama, $jurusan,
                           $tugas, $uts, $uas) {

        // Validasi identitas
        if (
            empty($nim) ||
            empty($nama) ||
            empty($jurusan)
        ) {
            return "Identitas wajib diisi!";
        }

        // Validasi nilai
        foreach ([$tugas, $uts, $uas] as $nilai) {
            if (
                !is_numeric($nilai) ||
                $nilai < 0 ||
                $nilai > 100
            ) {
                return "Nilai harus 0 sampai 100!";
            }
        }

        // Menghitung nilai akhir
        $akhir = $this->hitungNilai(
            $tugas, $uts, $uas
        );

        // Mengubah nilai menjadi huruf
        $huruf = $this->konversiHuruf($akhir);

        // Memeriksa NIM ganda
        $cek = $this->koneksi->prepare(
            "SELECT id FROM mahasiswa WHERE nim = ?"
        );

        $cek->bind_param("s", $nim);
        $cek->execute();

        $hasil = $cek->get_result();

        if ($hasil->num_rows > 0) {
            $cek->close();
            return "NIM sudah terdaftar!";
        }

        $cek->close();

        // Menyimpan data ke database
        $sql = "INSERT INTO mahasiswa
        (nim, nama, jurusan, nilai_tugas,
        nilai_uts, nilai_uas, nilai_akhir, nilai_huruf)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->koneksi->prepare($sql);

        $stmt->bind_param(
            "sssdddds",
            $nim,
            $nama,
            $jurusan,
            $tugas,
            $uts,
            $uas,
            $akhir,
            $huruf
        );

        if ($stmt->execute()) {
            $stmt->close();
            return "Data berhasil ditambahkan!";
        }

        $pesan = "Gagal menyimpan: " . $stmt->error;
        $stmt->close();

        return $pesan;
    }

    // Fungsi menampilkan data mahasiswa
    public function tampilkan() {

        $sql = "SELECT * FROM mahasiswa ORDER BY id DESC";

        $hasil = $this->koneksi->query($sql);

        $data = [];

        while ($row = $hasil->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }
}

?>
