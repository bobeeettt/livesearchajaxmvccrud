<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/Database.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Koneksi database
$db     = new Database();
$conn   = $db->connect();
$sql    = "SELECT * FROM mahasiswa ORDER BY nama ASC";
$result = $conn->query($sql);

// Bangun baris tabel
$rows = '';
$no   = 1;
while ($d = $result->fetch_assoc()) {
    $bg    = ($no % 2 === 0) ? '#fdf0e0' : '#ffffff';
    $rows .= "<tr style='background:{$bg};'>
        <td style='text-align:center;'>{$no}</td>
        <td>{$d['nim']}</td>
        <td>{$d['nama']}</td>
        <td>{$d['jurusan']}</td>
    </tr>";
    $no++;
}

$tanggal = date('d F Y');

$html = "
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<style>
  body      { font-family: Arial, sans-serif; font-size: 12px; color: #3b2f2f; margin: 0; }
  .header   { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #7b3f00; padding-bottom: 10px; }
  .header h2 { margin: 0; font-size: 16px; color: #5a2d00; }
  .header p  { margin: 4px 0 0; font-size: 11px; color: #a07040; }
  table     { width: 100%; border-collapse: collapse; font-size: 11px; }
  thead tr  { background-color: #7b3f00; color: #ffffff; }
  thead th  { padding: 8px 10px; text-align: left; font-weight: bold; }
  tbody td  { padding: 7px 10px; border-bottom: 1px solid #e0c9a8; }
  .footer   { margin-top: 16px; font-size: 10px; color: #a07040; text-align: right; }
</style>
</head>
<body>
  <div class='header'>
    <h2>Data Mahasiswa</h2>
    <p>Dicetak pada: {$tanggal}</p>
  </div>
  <table>
    <thead>
      <tr>
        <th width='30'>No</th>
        <th width='80'>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
      </tr>
    </thead>
    <tbody>
      {$rows}
    </tbody>
  </table>
  <div class='footer'>Sistem Informasi Kampus &copy; " . date('Y') . "</div>
</body>
</html>
";

// Konfigurasi Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', false);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$filename = 'data_mahasiswa_' . date('Ymd_His') . '.pdf';
$dompdf->stream($filename, ['Attachment' => true]);
exit;
?>
