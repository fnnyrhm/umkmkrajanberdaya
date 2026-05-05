<?php
ob_clean(); // bersihkan output
ob_start();

require __DIR__ . '/vendor/autoload.php';
include "config.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$user_id = $_SESSION['user_id'] ?? 0;

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// =====================
// DATA
// =====================

$pemasukan = $conn->query("
SELECT SUM(nominal) as total FROM transaksi 
WHERE user_id=$user_id AND jenis='penjualan'
AND MONTH(tanggal)=$bulan AND YEAR(tanggal)=$tahun
")->fetch_assoc()['total'] ?? 0;

$beban = $conn->query("
SELECT SUM(nominal) as total FROM transaksi 
WHERE user_id=$user_id AND jenis IN ('pembelian','beban')
AND MONTH(tanggal)=$bulan AND YEAR(tanggal)=$tahun
")->fetch_assoc()['total'] ?? 0;

$laba = $pemasukan - $beban;

$kas = $conn->query("
SELECT 
SUM(CASE WHEN jenis='penjualan' THEN nominal ELSE 0 END) -
SUM(CASE WHEN jenis IN ('pembelian','beban') THEN nominal ELSE 0 END)
AS kas
FROM transaksi WHERE user_id=$user_id
")->fetch_assoc()['kas'] ?? 0;

$aset = $conn->query("
SELECT SUM(harga) as total FROM aset WHERE user_id=$user_id
")->fetch_assoc()['total'] ?? 0;

$piutang = $conn->query("
SELECT SUM(sisa) as total FROM utang_piutang WHERE user_id=$user_id AND jenis='piutang'
")->fetch_assoc()['total'] ?? 0;

$utang = $conn->query("
SELECT SUM(sisa) as total FROM utang_piutang WHERE user_id=$user_id AND jenis='utang'
")->fetch_assoc()['total'] ?? 0;


// =====================
// BUAT EXCEL
// =====================
$spreadsheet = new Spreadsheet();


// =====================
// SHEET 1: LABA RUGI
// =====================
$sheet1 = $spreadsheet->getActiveSheet();
$sheet1->setTitle("Laba Rugi");

// Nama Usaha
$user = $conn->query("SELECT nama_usaha FROM users WHERE id=$user_id")->fetch_assoc();
$nama_usaha = $user['nama_usaha'] ?? 'Nama Usaha';

$sheet1->setCellValue('A1', $nama_usaha);
$sheet1->mergeCells('A1:B1');
$sheet1->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet1->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Judul
$sheet1->setCellValue('A2', 'LAPORAN LABA RUGI');
$sheet1->mergeCells('A2:B2');
$sheet1->getStyle('A2')->getFont()->setBold(true)->setSize(14);
$sheet1->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Periode
$sheet1->setCellValue('A3', "Periode: $bulan / $tahun");
$sheet1->mergeCells('A3:B3');
$sheet1->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Header tabel
$sheet1->setCellValue('A4', 'Keterangan');
$sheet1->setCellValue('B4', 'Jumlah');

// Data
$sheet1->setCellValue('A5', 'Pendapatan');
$sheet1->setCellValue('B5', $pemasukan);

$sheet1->setCellValue('A6', 'Beban');
$sheet1->setCellValue('B6', $beban);

$sheet1->setCellValue('A7', 'Laba Bersih');
$sheet1->setCellValue('B7', $laba);

// Style header (warna hijau)
$sheet1->getStyle('A4:B4')->applyFromArray([
    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => '6D9773']
    ],
]);

// Format rupiah
$sheet1->getStyle('B5:B7')
->getNumberFormat()
->setFormatCode('"Rp" #,##0');

// Border tabel
$sheet1->getStyle('A4:B7')->applyFromArray([
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
]);

// Auto width
foreach(range('A','B') as $col){
  $sheet1->getColumnDimension($col)->setAutoSize(true);
}


// =====================
// SHEET 2: NERACA (FIX)
// =====================
$sheet2 = $spreadsheet->createSheet();
$sheet2->setTitle("Neraca");

// Nama Usaha
$sheet2->setCellValue('A1', $nama_usaha);
$sheet2->mergeCells('A1:B1');
$sheet2->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet2->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

// Judul
$sheet2->setCellValue('A2', 'NERACA');
$sheet2->mergeCells('A2:B2');
$sheet2->getStyle('A2')->getFont()->setBold(true)->setSize(14);
$sheet2->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

// Periode
$sheet2->setCellValue('A3', "Periode: $bulan / $tahun");
$sheet2->mergeCells('A3:B3');
$sheet2->getStyle('A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);


// =====================
// ASET
// =====================
$sheet2->setCellValue('A4', 'ASET');
$sheet2->setCellValue('A5', 'Kas');
$sheet2->setCellValue('A6', 'Peralatan');
$sheet2->setCellValue('A7', 'Piutang');

$sheet2->setCellValue('B5', $kas);
$sheet2->setCellValue('B6', $aset);
$sheet2->setCellValue('B7', $piutang);


// =====================
// KEWAJIBAN
// =====================
$sheet2->setCellValue('A9', 'KEWAJIBAN');
$sheet2->setCellValue('A10', 'Utang');
$sheet2->setCellValue('B10', $utang);


// =====================
// STYLE
// =====================

// Bold section
$sheet2->getStyle('A4')->getFont()->setBold(true);
$sheet2->getStyle('A9')->getFont()->setBold(true);

// Format rupiah
$sheet2->getStyle('B5:B10')
->getNumberFormat()
->setFormatCode('"Rp" #,##0');

// Border ASET
$sheet2->getStyle('A4:B7')->applyFromArray([
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
]);

// Border KEWAJIBAN
$sheet2->getStyle('A9:B10')->applyFromArray([
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
]);

// Auto width
foreach(range('A','B') as $col){
  $sheet2->getColumnDimension($col)->setAutoSize(true);
}



// =====================
// OUTPUT
// =====================
$filename = "laporan_$bulan-$tahun.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=$filename");

$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;