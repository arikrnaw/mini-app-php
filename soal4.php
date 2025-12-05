<?php
/**
 * Soal 4: Fungsi untuk Menampilkan Tabel 8x8 dengan Pola Hitam-Putih
 */

/**
 * Menentukan apakah sel pada posisi tertentu adalah hitam atau putih
 * @param int $nomor Nomor sel (1-64)
 * @return bool true jika hitam, false jika putih
 */
function isHitam($nomor) {
    // Daftar semua sel yang berwarna hitam
    $selHitam = [1, 2, 5, 7, 10, 11, 13, 14, 17, 19, 22, 23, 25, 26, 29, 31, 
                 34, 35, 37, 38, 41, 43, 46, 47, 49, 50, 53, 55, 58, 59, 61, 62];
    
    return in_array($nomor, $selHitam);
}

/**
 * Menampilkan tabel 8x8 dengan pola hitam-putih
 * @return void Menampilkan tabel ke layar
 */
function tampilkanTabel() {
    // Membuat struktur HTML lengkap agar bisa ditampilkan di browser
    echo "<!DOCTYPE html>\n";
    echo "<html lang='id'>\n";
    echo "<head>\n";
    echo "  <meta charset='UTF-8'>\n";
    echo "  <meta name='viewport' content='width=device-width, initial-scale=1.0'>\n";
    echo "  <title>Tabel 8x8</title>\n";
    echo "  <style>\n";
    echo "    body {\n";
    echo "      font-family: Arial, sans-serif;\n";
    echo "      display: flex;\n";
    echo "      justify-content: center;\n";
    echo "      align-items: center;\n";
    echo "      min-height: 100vh;\n";
    echo "      margin: 0;\n";
    echo "      background-color: #f0f0f0;\n";
    echo "    }\n";
    echo "    .container {\n";
    echo "      text-align: center;\n";
    echo "    }\n";
    echo "    h1 {\n";
    echo "      margin-bottom: 20px;\n";
    echo "    }\n";
    echo "    table {\n";
    echo "      border-collapse: collapse;\n";
    echo "      margin: 0 auto;\n";
    echo "    }\n";
    echo "    td {\n";
    echo "      width: 50px;\n";
    echo "      height: 50px;\n";
    echo "      text-align: center;\n";
    echo "      font-weight: bold;\n";
    echo "      border: 1px solid #ccc;\n";
    echo "    }\n";
    echo "  </style>\n";
    echo "</head>\n";
    echo "<body>\n";
    echo "  <div class='container'>\n";
    echo "    <h1>Tabel 8x8 dengan Pola Hitam-Putih</h1>\n";
    echo "    <table>\n";
    
    for ($row = 1; $row <= 8; $row++) {
        echo "      <tr>\n";
        for ($col = 1; $col <= 8; $col++) {
            $nomor = (($row - 1) * 8) + $col;
            $isHitam = isHitam($nomor);
            $bgColor = $isHitam ? '#000000' : '#FFFFFF';
            $textColor = $isHitam ? '#FFFFFF' : '#000000';
            
            echo "        <td style='background-color: $bgColor; color: $textColor;'>$nomor</td>\n";
        }
        echo "      </tr>\n";
    }
    
    echo "    </table>\n";
    echo "  </div>\n";
    echo "</body>\n";
    echo "</html>\n";
}

// Memanggil fungsi untuk menampilkan tabel
tampilkanTabel();
?>

