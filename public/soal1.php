<?php
/**
 * Soal 1: Analisis Nilai Ujian
 * Menentukan rata-rata, 7 nilai tertinggi, dan 7 nilai terendah
 */

$nilai = "72 65 73 78 75 74 90 81 87 65 55 69 72 78 79 91 100 40 67 77 86";

// Memecah string menjadi array
$nilaiArray = explode(" ", $nilai);

// Mengkonversi semua nilai menjadi integer
$nilaiArray = array_map('intval', $nilaiArray);

// 1. Menghitung rata-rata
$rataRata = array_sum($nilaiArray) / count($nilaiArray);

// 2. Mengurutkan dari tertinggi ke terendah untuk mendapatkan 7 nilai tertinggi
rsort($nilaiArray);
$tujuhTertinggi = array_slice($nilaiArray, 0, 7);

// 3. Mengurutkan dari terendah ke tertinggi untuk mendapatkan 7 nilai terendah
sort($nilaiArray);
$tujuhTerendah = array_slice($nilaiArray, 0, 7);

// Menampilkan hasil
echo "=== ANALISIS NILAI UJIAN ===\n\n";
echo "1. Rata-rata: " . number_format($rataRata, 2) . "\n";
echo "2. 7 Nilai Tertinggi: " . implode(", ", $tujuhTertinggi) . "\n";
echo "3. 7 Nilai Terendah: " . implode(", ", $tujuhTerendah) . "\n";
?>

