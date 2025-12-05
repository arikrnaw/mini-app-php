# Aplikasi Transisi - Management Company & Employee

Aplikasi web untuk mengelola data perusahaan (Company) dan karyawan (Employee) yang dibangun dengan Laravel 12 dan Inertia.js.

## 🔧 Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- Database (SQLite/MySQL/PostgreSQL)

## 📦 Instalasi

1. **Clone repository atau extract project**

    ```bash
    cd transisi
    ```

2. **Install dependencies PHP**

    ```bash
    composer install
    ```

3. **Install dependencies Node.js**

    ```bash
    npm install
    ```

4. **Copy file environment**

    ```bash
    copy .env.example .env
    ```

    Atau di Linux/Mac:

    ```bash
    cp .env.example .env
    ```

5. **Generate application key**
    ```bash
    php artisan key:generate
    ```

## 🗄️ Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

### Untuk PostgreSQL

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

## 🚀 Migrasi Database

Jalankan migrasi untuk membuat tabel-tabel yang diperlukan:

```bash
php artisan migrate
```

## 🌱 Seeder Database

Jalankan seeder untuk membuat user admin default:

```bash
php artisan db:seed
```

### Data User Admin yang dibuat:

- **Email**: `admin@transisi.id`
- **Password**: `transisi`
- **Name**: `Administrator`

### Migrasi + Seeder sekaligus:

```bash
php artisan migrate --seed
```

Atau reset database dan seed:

```bash
php artisan migrate:fresh --seed
```

## ▶️ Menjalankan Aplikasi

1. **Build assets (CSS/JS)**

    ```bash
    npm run build
    ```

    Atau untuk development dengan hot reload:

    ```bash
    npm run dev
    ```

2. **Jalankan server Laravel**

    ```bash
    php artisan serve
    ```

3. **Akses aplikasi di browser**
    ```
    http://localhost:8000
    ```

### Development Mode (dengan hot reload)

Jalankan di terminal terpisah:

- Terminal 1: `php artisan serve`
- Terminal 2: `npm run dev`

Atau gunakan script composer:

```bash
composer run dev
```

## 🔐 Cara Login

1. **Buka halaman login**

    ```
    http://localhost:8000/login
    ```

2. **Masukkan kredensial**
    - **Email**: `admin@transisi.id`
    - **Password**: `transisi`

3. **Setelah login berhasil**, Anda akan diarahkan ke halaman daftar perusahaan (Companies).

## 📝 Soal-Soal PHP di Public

Aplikasi ini juga berisi beberapa file soal PHP yang dapat diakses langsung melalui browser. File-file tersebut berada di folder `public/`:

### Soal 1: Analisis Nilai Ujian

**File**: `public/soal1.php`  
**URL**: `http://localhost:8000/soal1.php`

**Deskripsi**:
Menghitung rata-rata, 7 nilai tertinggi, dan 7 nilai terendah dari sekumpulan nilai ujian.

**Fitur**:

- Menghitung rata-rata nilai
- Menampilkan 7 nilai tertinggi
- Menampilkan 7 nilai terendah

### Soal 2: Fungsi Hitung Huruf Kecil

**File**: `public/soal2.php`  
**URL**: `http://localhost:8000/soal2.php`

**Deskripsi**:
Fungsi untuk menghitung jumlah huruf kecil dalam sebuah string.

**Fitur**:

- Fungsi `hitungHurufKecil($string)` yang menghitung jumlah huruf kecil
- Contoh penggunaan dengan berbagai input

### Soal 3: Unigram, Bigram, Trigram

**File**: `public/soal3.php`  
**URL**: `http://localhost:8000/soal3.php`

**Deskripsi**:
Fungsi untuk membentuk unigram, bigram, dan trigram dari sebuah string.

**Fitur**:

- Unigram: setiap kata sendiri-sendiri
- Bigram: setiap 2 kata berurutan
- Trigram: setiap 3 kata berurutan

### Soal 4: Tabel 8x8 dengan Pola Hitam-Putih

**File**: `public/soal4.php`  
**URL**: `http://localhost:8000/soal4.php`

**Deskripsi**:
Menampilkan tabel 8x8 (64 sel) dengan pola hitam-putih tertentu. Setiap sel diberi nomor 1-64, dan sel-sel tertentu diwarnai hitam.

**Fitur**:

- Tabel HTML 8x8 dengan styling
- Pola hitam-putih berdasarkan nomor sel
- Tampilan responsif dan terpusat

### Soal 5: Fungsi Enkripsi

**File**: `public/soal5.php`  
**URL**: `http://localhost:8000/soal5.php`

**Deskripsi**:
Fungsi enkripsi string dengan pola shift alternatif (+1, -2, +3, -4, +5, -6, ...).

**Fitur**:

- Enkripsi karakter A-Z dengan pola shift yang berubah-ubah
- Wrapping otomatis jika melebihi range A-Z

## ✨ Fitur Aplikasi

### Management Company

- ✅ CRUD (Create, Read, Update, Delete) perusahaan
- ✅ Upload logo perusahaan
- ✅ Export data karyawan ke PDF
- ✅ Pagination dan pencarian

### Management Employee

- ✅ CRUD (Create, Read, Update, Delete) karyawan
- ✅ Import data karyawan dari Excel
- ✅ Relasi dengan perusahaan (Select2 dengan AJAX)
- ✅ Pagination dan pencarian

### Authentication

- ✅ Login/Logout
- ✅ Protected routes dengan middleware auth

### Export & Import

- ✅ Export data karyawan ke PDF (menggunakan Snappy)
- ✅ Import data karyawan dari Excel (menggunakan Maatwebsite Excel)

## 📌 Catatan Penting

### Untuk Export PDF

Aplikasi menggunakan `wkhtmltopdf` untuk generate PDF. Pastikan sudah terinstall:

**Windows**:

1. **Download dan Install**:
    - Download dari: https://wkhtmltopdf.org/downloads.html
    - Pilih versi Windows 64-bit
    - **PENTING**: Install ke lokasi **TANPA SPASI** untuk menghindari masalah path, contoh:
        - `C:\wkhtmltopdf\bin\wkhtmltopdf.exe` (disarankan)
        - Atau `C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe` (akan otomatis dikonversi ke short path)

2. **Set Path di `.env`** (opsional, jika install di lokasi custom):

    ```env
    WKHTML_PDF_BINARY=C:\wkhtmltopdf\bin\wkhtmltopdf.exe
    WKHTML_IMG_BINARY=C:\wkhtmltopdf\bin\wkhtmltoimage.exe
    ```

3. **Setelah install, clear config cache**:
    ```bash
    php artisan config:clear
    ```

**Catatan Penting untuk Windows**:

- Jika install ke `C:\Program Files\`, aplikasi akan otomatis mengkonversi ke short path (8.3 format)
- Untuk menghindari masalah, disarankan install ke folder tanpa spasi seperti `C:\wkhtmltopdf\`
- Pastikan file `wkhtmltopdf.exe` benar-benar ada di lokasi yang ditentukan

**Linux**:

```bash
sudo apt-get install wkhtmltopdf
```

**Mac**:

```bash
brew install wkhtmltopdf
```

**Verifikasi Install**:

Setelah install, verifikasi dengan:

```bash
# Windows
where wkhtmltopdf

# Linux/Mac
which wkhtmltopdf
```

### Clear Cache

Jika ada masalah dengan konfigurasi, clear cache:

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```
