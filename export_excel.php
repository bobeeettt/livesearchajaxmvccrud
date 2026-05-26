<?php
ob_start();

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/Database.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

// Koneksi database
$db   = new Database();
$conn = $db->connect();

// Query data
$sql    = "SELECT * FROM mahasiswa ORDER BY nama ASC";
$result = $conn->query($sql);

// Buat spreadsheet
$spreadsheet = new Spreadsheet();
$sheet       = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Mahasiswa');

// ── Header kolom ──
$headers = ['No', 'NIM', 'Nama', 'Jurusan'];
foreach ($headers as $i => $h) {
    $col = chr(65 + $i); // A, B, C, D
    $sheet->setCellValue($col . '1', $h);
}

// Style header: background cokelat, teks putih, bold, center
$headerStyle = [
    'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '7B3F00']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D4A76A']]],
];
$sheet->getStyle('A1:D1')->applyFromArray($headerStyle);

// ── Isi data ──
$row = 2;
$no  = 1;
while ($data = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $row, $no++);
    $sheet->setCellValue('B' . $row, $data['nim']);
    $sheet->setCellValue('C' . $row, $data['nama']);
    $sheet->setCellValue('D' . $row, $data['jurusan']);

    // Baris genap warna krem
    if ($row % 2 === 0) {
        $sheet->getStyle('A' . $row . ':D' . $row)->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FDF0E0']],
        ]);
    }

    $sheet->getStyle('A' . $row . ':D' . $row)->applyFromArray([
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E0C9A8']]],
    ]);
    $row++;
}

// Auto width kolom
foreach (range('A', 'D') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Bersihkan output buffer
ob_end_clean();

// Header download
$filename = 'data_mahasiswa_' . date('Ymd_His') . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
