<?php
/**
 * Soal 5: Fungsi Enkripsi
 * Mengenkripsi string dengan pola shift alternatif
 */

/**
 * Mengenkripsi string dengan pola shift yang berubah-ubah
 * Pola: +1, -2, +3, -4, +5, -6, ...
 * @param string $input String yang akan dienkripsi
 * @return string String yang sudah terenkripsi
 */
function enkripsi($input) {
    $hasil = "";
    $panjang = strlen($input);
    
    for ($i = 0; $i < $panjang; $i++) {
        $karakter = $input[$i];
        
        // Menghitung shift berdasarkan posisi
        // Pola: +1, -2, +3, -4, +5, -6, ...
        // Formula: (i+1) * (-1)^i
        $shift = ($i + 1) * pow(-1, $i);
        
        // Mendapatkan kode ASCII dari karakter
        $ascii = ord($karakter);
        
        // Menambahkan shift ke ASCII
        $asciiBaru = $ascii + $shift;
        
        // Memastikan hasil tetap dalam range A-Z (65-90)
        // Jika melebihi Z (90), kembali ke awal
        // Jika kurang dari A (65), kembali dari akhir
        while ($asciiBaru > 90) {
            $asciiBaru -= 26;
        }
        while ($asciiBaru < 65) {
            $asciiBaru += 26;
        }
        
        // Mengkonversi kembali ke karakter
        $hasil .= chr($asciiBaru);
    }
    
    return $hasil;
}

// Contoh penggunaan
$input = "DFHKNQ";
$output = enkripsi($input);
echo "Input: $input\n";
echo "Output: $output\n";

// Contoh tambahan untuk testing
echo "\nContoh lain:\n";
echo "Input: ABCDEF\n";
echo "Output: " . enkripsi("ABCDEF") . "\n";
?>

