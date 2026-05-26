<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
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
        <h2>+ Tambah Mahasiswa</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php
                    $err = [
                        'kosong' => '&#9888; Semua field wajib diisi.',
                        'gagal'  => '&#9888; Gagal menyimpan data. Coba lagi.',
                    ];
                    echo htmlspecialchars($err[$_GET['error']] ?? 'Terjadi kesalahan.');
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="../../controllers/simpan.php" id="formTambah">
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" placeholder="Contoh: 24001" required
                       value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" placeholder="Contoh: Budi Santoso" required
                       value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <select id="jurusan" name="jurusan" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <?php
                    $jurusan_list = ['Teknik Informatika','Sistem Informasi','Teknik Komputer','Manajemen','Akuntansi','Hukum','Kedokteran','Psikologi'];
                    $selected_jurusan = $_POST['jurusan'] ?? '';
                    foreach ($jurusan_list as $j):
                    ?>
                    <option value="<?= $j ?>" <?= $selected_jurusan === $j ? 'selected' : '' ?>><?= $j ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="gap-8" style="margin-top:8px;">
                <button type="submit" class="btn btn-primary">&#10003; Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <div class="footer">Sistem Informasi Kampus &copy; 2026</div>
</div>

</body>
</html>
