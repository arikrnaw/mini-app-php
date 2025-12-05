<?php
/**
 * Soal 2: Fungsi untuk Menghitung Jumlah Huruf Kecil
 */

/**
 * Menghitung jumlah huruf kecil dalam sebuah string
 * @param string $string Input string yang akan dianalisis
 * @return string Output yang menjelaskan jumlah huruf kecil
 */
function hitungHurufKecil($string) {
    // Menghitung jumlah karakter yang merupakan huruf kecil
    // preg_match_all dengan pattern '/[a-z]/' akan mencari semua huruf kecil
    preg_match_all('/[a-z]/', $string, $matches);
    $jumlahHurufKecil = count($matches[0]);
    
    // Mengembalikan string dengan format yang diminta
    return "\"$string\" mengandung $jumlahHurufKecil buah huruf kecil.";
}

// Contoh penggunaan
$input = "TranSISI";
echo hitungHurufKecil($input) . "\n";

// Contoh tambahan untuk testing
echo hitungHurufKecil("Hello World") . "\n";
echo hitungHurufKecil("ABCDEF") . "\n";
echo hitungHurufKecil("abcdef") . "\n";
?>

