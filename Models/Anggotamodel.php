<?php
require_once './config.php'; // atau ../config.php sesuai path kamu

class Anggotamodel {
    public static function getAll() {
        global $conn;
        $query = "SELECT * FROM anggota";
        $result = mysqli_query($conn, $query);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public static function getById($id) {
        global $conn;
        $query = "SELECT * FROM anggota WHERE id_anggota = $id";
        $result = mysqli_query($conn, $query);
        return mysqli_fetch_assoc($result);
    }

    public static function insert($data) {
        global $conn;
        $nama = $data['nama'];
        $alamat = $data['alamat'];
        $query = "INSERT INTO anggota (nama, alamat) VALUES ('$nama', '$alamat')";
        return mysqli_query($conn, $query);
    }

    public static function update($id, $data) {
        global $conn;
        $nama = $data['nama'];
        $alamat = $data['alamat'];
        $query = "UPDATE anggota SET nama='$nama', alamat='$alamat' WHERE id_anggota=$id";
        return mysqli_query($conn, $query);
    }

    public static function delete($id) {
        global $conn;
        $query = "DELETE FROM anggota WHERE id_anggota = $id";
        return mysqli_query($conn, $query);
    }
}
?>
