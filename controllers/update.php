<?php
require_once __DIR__ . "/MahasiswaController.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/mahasiswa/index.php");
    exit;
}

$id      = (int)($_POST['id'] ?? 0);
$nim     = trim($_POST['nim'] ?? '');
$nama    = trim($_POST['nama'] ?? '');
$jurusan = trim($_POST['jurusan'] ?? '');

if ($id <= 0 || empty($nim) || empty($nama) || empty($jurusan)) {
    header("Location: ../views/mahasiswa/edit.php?id={$id}&error=kosong");
    exit;
}

$controller = new MahasiswaController();
$ok = $controller->update($id, $nim, $nama, $jurusan);

if ($ok) {
    header("Location: ../views/mahasiswa/index.php?msg=edit_ok");
} else {
    header("Location: ../views/mahasiswa/edit.php?id={$id}&error=gagal");
}
exit;
