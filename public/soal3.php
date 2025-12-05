<?php
/**
 * Soal 3: Fungsi untuk Membentuk Unigram, Bigram, dan Trigram
 */

/**
 * Membentuk unigram, bigram, dan trigram dari sebuah string
 * @param string $string Input string yang akan diproses
 * @return void Menampilkan hasil unigram, bigram, dan trigram
 */
function bentukNgram($string) {
    // Mengubah string menjadi lowercase dan memecah menjadi array kata
    $kata = explode(" ", strtolower($string));
    
    // Unigram: setiap kata sendiri-sendiri
    $unigram = $kata;
    
    // Bigram: setiap 2 kata berurutan
    $bigram = [];
    for ($i = 0; $i < count($kata) - 1; $i++) {
        $bigram[] = $kata[$i] . " " . $kata[$i + 1];
    }
    
    // Trigram: setiap 3 kata berurutan
    $trigram = [];
    for ($i = 0; $i < count($kata) - 2; $i++) {
        $trigram[] = $kata[$i] . " " . $kata[$i + 1] . " " . $kata[$i + 2];
    }
    
    // Menampilkan hasil
    echo "Unigram : " . implode(", ", $unigram) . "\n";
    echo "Bigram : " . implode(", ", $bigram) . "\n";
    echo "Trigram : " . implode(", ", $trigram) . "\n";
}

// Contoh penggunaan
$input = "Jakarta adalah ibukota negara Republik Indonesia";
echo "Input: $input\n\n";
bentukNgram($input);
?>

