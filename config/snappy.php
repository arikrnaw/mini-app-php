<?php

/**
 * Helper function untuk mengkonversi path ke short path format di Windows
 * Ini mengatasi masalah path dengan spasi
 */
function getShortPath($path) {
    if (strtoupper(substr(PHP_OS, 0, 3)) !== 'WIN') {
        return $path;
    }
    
    if (!file_exists($path)) {
        return $path;
    }
    
    // Gunakan realpath untuk mendapatkan absolute path
    $realPath = realpath($path);
    if (!$realPath) {
        return $path;
    }
    
    // Jika path tidak mengandung spasi, tidak perlu short path
    if (strpos($realPath, ' ') === false) {
        return $realPath;
    }
    
    // Coba dapatkan short path menggunakan COM object (hanya Windows)
    if (class_exists('COM') && extension_loaded('com_dotnet')) {
        try {
            $fso = new \COM('Scripting.FileSystemObject');
            $file = $fso->GetFile($realPath);
            $shortPath = $file->ShortPath;
            if ($shortPath && file_exists($shortPath)) {
                return $shortPath;
            }
        } catch (\Exception $e) {
            // Jika gagal, lanjut ke metode lain
        }
    }
    
    // Gunakan PowerShell untuk mendapatkan short path (lebih reliable)
    // Escape path untuk PowerShell
    $escapedPath = str_replace("'", "''", $realPath);
    $psScript = "(New-Object -ComObject Scripting.FileSystemObject).GetFile('$escapedPath').ShortPath";
    $psCmd = 'powershell -NoProfile -NonInteractive -Command "' . $psScript . '"';
    $output = [];
    $returnVar = 0;
    @exec($psCmd . ' 2>&1', $output, $returnVar);
    if ($returnVar === 0 && !empty($output)) {
        $shortPath = trim(implode('', $output));
        // Bersihkan output dari karakter yang tidak diinginkan
        $shortPath = preg_replace('/[^\x20-\x7E]/', '', $shortPath);
        // Hapus whitespace di awal dan akhir
        $shortPath = trim($shortPath);
        if ($shortPath && strlen($shortPath) > 0 && file_exists($shortPath)) {
            return $shortPath;
        }
    }
    
    // Alternatif: gunakan cmd dengan for loop
    $tempFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'shortpath_' . uniqid() . '.txt';
    $cmd = 'cmd /c "for %I in ("' . str_replace('"', '""', $realPath) . '") do @echo %~sI > "' . $tempFile . '"';
    @exec($cmd, $output, $returnVar);
    if (file_exists($tempFile)) {
        $shortPath = trim(file_get_contents($tempFile));
        @unlink($tempFile);
        if ($shortPath && file_exists($shortPath)) {
            return $shortPath;
        }
    }
    
    // Jika semua gagal, return path asli yang sudah di-realpath
    // (akan menghasilkan error, tapi setidaknya user tahu path yang digunakan)
    return $realPath;
}

/**
 * Helper function untuk mendapatkan path wkhtmltopdf berdasarkan OS
 */
function getWkhtmltopdfBinary($type = 'pdf') {
    $binaryName = $type === 'pdf' ? 'wkhtmltopdf' : 'wkhtmltoimage';
    $extension = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? '.exe' : '';
    $fullBinaryName = $binaryName . $extension;
    
    // Cek environment variable terlebih dahulu
    $envKey = $type === 'pdf' ? 'WKHTML_PDF_BINARY' : 'WKHTML_IMG_BINARY';
    $envValue = env($envKey);
    if ($envValue) {
        // Jika path dari env mengandung spasi, konversi ke short path
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' && strpos($envValue, ' ') !== false) {
            return getShortPath($envValue);
        }
        return $envValue;
    }
    
    // Auto-detect untuk Windows
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        // Cek short path terlebih dahulu (lebih reliable untuk path dengan spasi)
        $shortPaths = [
            'wkhtmltopdf.exe' => 'C:\PROGRA~1\WKHTML~1\bin\WKHTML~2.EXE',
            'wkhtmltoimage.exe' => 'C:\PROGRA~1\WKHTML~1\bin\WKHTML~1.EXE',
        ];
        if (isset($shortPaths[$fullBinaryName]) && file_exists($shortPaths[$fullBinaryName])) {
            return $shortPaths[$fullBinaryName];
        }
        
        $possiblePaths = [
            'C:\Program Files\wkhtmltopdf\bin\\' . $fullBinaryName,
            'C:\Program Files (x86)\wkhtmltopdf\bin\\' . $fullBinaryName,
            base_path('vendor\bin\\' . $fullBinaryName),
        ];
        
        // Cek setiap path
        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                // Konversi ke short path jika mengandung spasi
                if (strpos($path, ' ') !== false) {
                    $shortPath = getShortPath($path);
                    // Pastikan short path valid
                    if ($shortPath && file_exists($shortPath)) {
                        return $shortPath;
                    }
                }
                return $path;
            }
        }
        
        // Cek apakah ada di PATH environment variable
        $output = [];
        $returnVar = 0;
        @exec('where ' . $binaryName . ' 2>nul', $output, $returnVar);
        if ($returnVar === 0 && !empty($output)) {
            $foundPath = trim($output[0]);
            // Konversi ke short path jika mengandung spasi
            if (strpos($foundPath, ' ') !== false) {
                return getShortPath($foundPath);
            }
            return $foundPath;
        }
        
        // Default fallback untuk Windows - cek apakah file ada
        $defaultPath = 'C:\Program Files\wkhtmltopdf\bin\\' . $fullBinaryName;
        if (file_exists($defaultPath)) {
            $shortPath = getShortPath($defaultPath);
            // Pastikan short path valid
            if ($shortPath && file_exists($shortPath)) {
                return $shortPath;
            }
            // Jika getShortPath gagal, coba hardcode short path yang umum
            // Short path untuk C:\Program Files\wkhtmltopdf\bin\
            // PDF: C:\PROGRA~1\WKHTML~1\bin\WKHTML~2.EXE
            // IMG: C:\PROGRA~1\WKHTML~1\bin\WKHTML~1.EXE
            $hardcodedShortPaths = [
                'wkhtmltopdf.exe' => 'C:\PROGRA~1\WKHTML~1\bin\WKHTML~2.EXE',
                'wkhtmltoimage.exe' => 'C:\PROGRA~1\WKHTML~1\bin\WKHTML~1.EXE',
            ];
            if (isset($hardcodedShortPaths[$fullBinaryName]) && file_exists($hardcodedShortPaths[$fullBinaryName])) {
                return $hardcodedShortPaths[$fullBinaryName];
            }
            // Jika semua gagal, return path asli (akan error, tapi user tahu path yang digunakan)
            return $defaultPath;
        }
        
        // Jika file tidak ditemukan, return default path (akan menghasilkan error yang jelas)
        // User harus menginstall wkhtmltopdf atau set path di .env
        return $defaultPath;
    }
    
    // Default untuk Linux/Unix
    return '/usr/local/bin/' . $binaryName;
}

return [

    /*
    |--------------------------------------------------------------------------
    | Snappy PDF / Image Configuration
    |--------------------------------------------------------------------------
    |
    | This option contains settings for PDF generation.
    |
    | Enabled:
    |    
    |    Whether to load PDF / Image generation.
    |
    | Binary:
    |    
    |    The file path of the wkhtmltopdf / wkhtmltoimage executable.
    |
    | Timeout:
    |    
    |    The amount of time to wait (in seconds) before PDF / Image generation is stopped.
    |    Setting this to false disables the timeout (unlimited processing time).
    |
    | Options:
    |
    |    The wkhtmltopdf command options. These are passed directly to wkhtmltopdf.
    |    See https://wkhtmltopdf.org/usage/wkhtmltopdf.txt for all options.
    |
    | Env:
    |
    |    The environment variables to set while running the wkhtmltopdf process.
    |
    */
    
    'pdf' => [
        'enabled' => true,
        'binary'  => getWkhtmltopdfBinary('pdf'),
        'timeout' => false,
        'options' => [],
        'env'     => [],
    ],
    
    'image' => [
        'enabled' => true,
        'binary'  => getWkhtmltopdfBinary('image'),
        'timeout' => false,
        'options' => [],
        'env'     => [],
    ],

];
