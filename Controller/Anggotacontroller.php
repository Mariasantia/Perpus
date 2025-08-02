<?php
require_once './Models/Anggotamodel.php'; // Pastikan path sesuai

class Anggotacontroller {
    public static function index() {
        $anggota = Anggotamodel::getAll();
        include './Views/Anggota/tampil.php';
    }

    public static function create() {
        include './Views/Anggota/tambah.php';
    }

    public static function store($data) {
        Anggotamodel::insert($data);
        header("Location: index.php?controller=anggota&action=index");
    }

    public static function edit($id) {
        $anggota = Anggotamodel::getById($id);
        include './Views/Anggota/edit.php';
    }

    public static function update($id, $data) {
        Anggotamodel::update($id, $data);
        header("Location: index.php?controller=anggota&action=index");
    }

    public static function delete($id) {
        Anggotamodel::delete($id);
        header("Location: index.php?controller=anggota&action=index");
    }
}
?>
