<?php
require_once __DIR__ . "/../../controllers/MahasiswaController.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$controller = new MahasiswaController();
$mhs = $controller->getById($id);

if (!$mhs) {
    header("Location: index.php");
    exit;
}

$jurusan_list = ['Teknik Informatika','Sistem Informasi','Teknik Komputer','Manajemen','Akuntansi','Hukum','Kedokteran','Psikologi'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>

<nav class="navbar">
    <a class="brand" href="index.php">&#127979; Sistem Informasi Kampus</a>
    <div class="nav-info">
        <a href="index.php">&#8592; Kembali</a>
    </div>
</nav>

<div class="container">
    <div class="card" style="max-width:520px; margin:0 auto;">
        <a href="index.php" class="back-link">&#8592; Kembali ke Daftar</a>
        <h2>&#9998; Edit Mahasiswa</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                &#9888; Semua field wajib diisi.
            </div>
        <?php endif; ?>

        <form method="POST" action="../../controllers/update.php">
            <input type="hidden" name="id" value="<?= $mhs['id'] ?>">

            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim"
                       value="<?= htmlspecialchars($mhs['nim']) ?>" required>
            </div>
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                       value="<?= htmlspecialchars($mhs['nama']) ?>" required>
            </div>
            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <select id="jurusan" name="jurusan" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <?php foreach ($jurusan_list as $j): ?>
                    <option value="<?= $j ?>" <?= $mhs['jurusan'] === $j ? 'selected' : '' ?>><?= $j ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="gap-8" style="margin-top:8px;">
                <button type="submit" class="btn btn-primary">&#10003; Update</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <div class="footer">Sistem Informasi Kampus &copy; 2026</div>
</div>

</body>
</html>
