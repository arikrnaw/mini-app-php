<?php

/**
 * Script untuk membuat contoh file Excel dengan 100 records employees
 * Jalankan: php create_sample_excel.php
 */

require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set header
$sheet->setCellValue('A1', 'nama');
$sheet->setCellValue('B1', 'email');
$sheet->setCellValue('C1', 'company_id');
$sheet->setCellValue('D1', 'company_nama');

// Generate 100 records
$row = 2;
for ($i = 1; $i <= 100; $i++) {
    $sheet->setCellValue('A' . $row, 'Employee ' . $i);
    $sheet->setCellValue('B' . $row, 'employee' . $i . '@example.com');
    // company_id akan diisi manual atau bisa menggunakan 1 jika ada company dengan ID 1
    $sheet->setCellValue('C' . $row, 1); // Asumsi company ID 1
    $sheet->setCellValue('D' . $row, 'Company 1'); // Nama company untuk lookup
    $row++;
}

// Style header
$sheet->getStyle('A1:D1')->getFont()->setBold(true);
$sheet->getStyle('A1:D1')->getFill()
    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    ->getStartColor()->setARGB('FFE0E0E0');

// Auto size columns
foreach (range('A', 'D') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Simpan file
$writer = new Xlsx($spreadsheet);
$filename = 'sample_employees_100_records.xlsx';
$writer->save($filename);

echo "File Excel berhasil dibuat: $filename\n";
echo "File berisi 100 records employees\n";

