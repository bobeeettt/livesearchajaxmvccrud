<?php
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Mahasiswa.php";

class MahasiswaController {
    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->model = new Mahasiswa($db);
    }

    public function index($keyword = "") {
        return $this->model->getMahasiswa($keyword);
    }

    public function getById($id) {
        return $this->model->getMahasiswaById($id);
    }

    public function tambah($nim, $nama, $jurusan) {
        return $this->model->tambah($nim, $nama, $jurusan);
    }

    public function update($id, $nim, $nama, $jurusan) {
        return $this->model->update($id, $nim, $nama, $jurusan);
    }

    public function hapus($id) {
        return $this->model->hapus($id);
    }
}
?>
