<?php
require_once __DIR__ . "/MahasiswaController.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/mahasiswa/index.php");
    exit;
}

$nim     = trim($_POST['nim'] ?? '');
$nama    = trim($_POST['nama'] ?? '');
$jurusan = trim($_POST['jurusan'] ?? '');

if (empty($nim) || empty($nama) || empty($jurusan)) {
    header("Location: ../views/mahasiswa/tambah.php?error=kosong");
    exit;
}

$controller = new MahasiswaController();
$ok = $controller->tambah($nim, $nama, $jurusan);

if ($ok) {
    header("Location: ../views/mahasiswa/index.php?msg=tambah_ok");
} else {
    header("Location: ../views/mahasiswa/tambah.php?error=gagal");
}
exit;
