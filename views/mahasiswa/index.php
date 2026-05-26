<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>

<nav class="navbar">
    <a class="brand" href="index.php">Sistem Informasi Kampus</a>
    <div class="nav-info">
        <a href="tambah.php">+ Tambah</a>
    </div>
</nav>

<div class="container">

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?php
                $msgs = [
                    'tambah_ok' => 'Data mahasiswa berhasil ditambahkan.',
                    'edit_ok'   => 'Data mahasiswa berhasil diperbarui.',
                    'hapus_ok'  => 'Data mahasiswa berhasil dihapus.',
                ];
                echo htmlspecialchars($msgs[$_GET['msg']] ?? 'Operasi berhasil.');
            ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="action-bar">
            <h2>&#128100; Data Mahasiswa</h2>
            <div class="action-right">
                <a href="tambah.php" class="btn btn-primary">+ Tambah Data</a>
                <a href="../../export_excel.php" target="_blank" class="btn btn-success">Cetak Excel</a>
                <a href="../../export_pdf.php" target="_blank" class="btn btn-danger">Cetak PDF</a>
            </div>
        </div>

        <input type="text" id="search" class="search-box" placeholder="&#128269; Cari nama atau NIM...">
        <div id="loading">&#8987; Mencari...</div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th style="width:180px">Aksi</th>
                    </tr>
                </thead>
                <tbody id="result"></tbody>
            </table>
        </div>
    </div>

    <div class="footer">Sistem Informasi Kampus &copy; 2026</div>
</div>

<!-- Modal Hapus -->
<div class="modal-overlay" id="modalHapus">
    <div class="modal-box">
        <h3>&#9888; Konfirmasi Hapus</h3>
        <p>Yakin ingin menghapus data mahasiswa ini? Tindakan tidak bisa dibatalkan.</p>
        <div class="modal-actions">
            <a id="btnHapusOk" href="#" class="btn btn-danger">Ya, Hapus</a>
            <button class="btn btn-secondary" onclick="tutupModal()">Batal</button>
        </div>
    </div>
</div>

<script>
const searchBox = document.getElementById("search");
const result    = document.getElementById("result");
const loading   = document.getElementById("loading");

function loadData(keyword = "") {
    loading.style.display = "block";
    fetch("../../ajax/search.php?keyword=" + encodeURIComponent(keyword))
    .then(res => res.json())
    .then(data => {
        loading.style.display = "none";
        result.innerHTML = "";
        if (data.length === 0) {
            result.innerHTML = "<tr><td colspan='5' class='no-data'>Data tidak ditemukan</td></tr>";
        } else {
            data.forEach((row, i) => {
                result.innerHTML += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${row.nim}</td>
                    <td><strong>${row.nama}</strong></td>
                    <td><span class="badge">${row.jurusan}</span></td>
                    <td>
                        <a href="edit.php?id=${row.id}" class="btn btn-warning btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm" onclick="konfirmasiHapus(${row.id}, '${row.nama.replace(/'/g,"\\'")}')">Hapus</button>
                    </td>
                </tr>`;
            });
        }
    })
    .catch(() => {
        loading.style.display = "none";
        result.innerHTML = "<tr><td colspan='5' class='no-data'>Gagal memuat data. Periksa koneksi database.</td></tr>";
    });
}

function konfirmasiHapus(id, nama) {
    document.getElementById("modalHapus").classList.add("active");
    document.querySelector(".modal-box p").textContent = `Yakin ingin menghapus "${nama}"? Tindakan ini tidak bisa dibatalkan.`;
    document.getElementById("btnHapusOk").href = "../../controllers/hapus.php?id=" + id;
}

function tutupModal() {
    document.getElementById("modalHapus").classList.remove("active");
}

document.getElementById("modalHapus").addEventListener("click", function(e) {
    if (e.target === this) tutupModal();
});

loadData();

let debounceTimer;
searchBox.addEventListener("keyup", function () {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => loadData(this.value.trim()), 300);
});
</script>

</body>
</html>
