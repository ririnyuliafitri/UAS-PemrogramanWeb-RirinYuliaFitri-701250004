
<?php

class Database {

    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "db_nilai_mahasiswa";

    public function getConnection() {

        $koneksi = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if ($koneksi->connect_error) {
            die("Koneksi gagal: " . $koneksi->connect_error);
        }

        $koneksi->set_charset("utf8mb4");

        return $koneksi;
    }
}

?>
