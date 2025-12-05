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
    // Membuat baris tabel
    $rows = '';
    for ($row = 1; $row <= 8; $row++) {
        $cells = '';
        for ($col = 1; $col <= 8; $col++) {
            $nomor = (($row - 1) * 8) + $col;
            $isHitam = isHitam($nomor);
            $bgColor = $isHitam ? '#000000' : '#FFFFFF';
            $textColor = $isHitam ? '#FFFFFF' : '#000000';
            
            $cells .= "        <td style='background-color: $bgColor; color: $textColor;'>$nomor</td>\n";
        }
        $rows .= "      <tr>\n$cells      </tr>\n";
    }
    
    // Menggunakan heredoc untuk HTML yang lebih bersih
    $html = <<<HTML
<!DOCTYPE html>
<html lang='id'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>Tabel 8x8</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      background-color: #f0f0f0;
    }
    .container {
      text-align: center;
    }
    h1 {
      margin-bottom: 20px;
    }
    table {
      border-collapse: collapse;
      margin: 0 auto;
    }
    td {
      width: 50px;
      height: 50px;
      text-align: center;
      font-weight: bold;
      border: 1px solid #ccc;
    }
  </style>
</head>
<body>
  <div class='container'>
    <h1>Tabel 8x8 dengan Pola Hitam-Putih</h1>
    <table>
$rows    </table>
  </div>
</body>
</html>
HTML;
    
    echo $html;
}

// Memanggil fungsi untuk menampilkan tabel
tampilkanTabel();
?>

