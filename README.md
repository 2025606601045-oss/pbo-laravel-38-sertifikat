# UMPRI CERTIFICATE

**Sistem Penerbitan dan Verifikasi Sertifikat Berbasis Laravel**

## 1. Deskripsi Project

UMPRI CERTIFICATE merupakan aplikasi berbasis web yang dirancang untuk membantu proses pengelolaan, penerbitan, dan verifikasi sertifikat kegiatan di lingkungan Universitas Muhammadiyah Pringsewu (UMPRI).

Aplikasi ini dibangun menggunakan framework Laravel dengan menerapkan konsep Object-Oriented Programming (OOP) dalam proses bisnis penerbitan dan verifikasi sertifikat.

Sistem ini membantu administrator mengelola data peserta, kegiatan, sertifikat, QR Code, serta laporan sertifikat secara digital.

## 2. Identitas Mahasiswa

- Nama: **[Isi nama lengkap]**
- NPM: **2025606601045**
- Kelas: **PBO - A**
- Program Studi: **Sistem Informasi**
- Repository GitHub: https://github.com/2025606601045-oss/pbo-laravel-38-sertifikat

## 3. Teknologi yang Digunakan

- PHP 8.2.12
- Laravel 12.77.0
- MySQL
- HTML
- CSS
- JavaScript
- QR Code
- Visual Studio Code
- XAMPP

## 4. Fitur Aplikasi

1. Login dan logout pengguna.
2. Hak akses Admin dan Peserta.
3. Dashboard Admin dan Peserta.
4. Pengelolaan data peserta.
5. Pengelolaan data kegiatan.
6. Pengelolaan data sertifikat.
7. Penerbitan sertifikat secara digital.
8. Pembuatan nomor sertifikat unik.
9. Pembuatan QR Code sertifikat.
10. Verifikasi keaslian sertifikat.
11. Pemeriksaan status sertifikat aktif dan tidak aktif.
12. Pencetakan sertifikat.
13. Pencarian data sertifikat.
14. Laporan sertifikat.

## 5. Penerapan 14 Konsep PBO

### 1. Class dan Object
Diterapkan melalui class Peserta, Kegiatan, Sertifikat, CertificateNumber, dan class lainnya sebagai dasar pembentukan objek dalam aplikasi.

### 2. Property dan Method
Diterapkan melalui property dan method yang dimiliki setiap class untuk menyimpan data dan menjalankan fungsi tertentu.

### 3. Constructor dan Destructor
Constructor diterapkan melalui method `__construct()` pada class CertificateNumber dan CertificateDescriptionContext untuk menginisialisasi objek. Implementasi destructor tidak diklaim dalam dokumentasi ini.

### 4. Encapsulation
Diterapkan melalui property private pada class CertificateNumber serta penggunaan getter dan setter untuk mengatur akses data.

### 5. Inheritance
Diterapkan melalui abstract class CertificateType sebagai parent class yang diwariskan oleh ParticipationCert dan CompetencyCert.

### 6. Polymorphism
Diterapkan melalui overriding method `getLabel()` dan `getDescription()` pada class ParticipationCert dan CompetencyCert.

### 7. Abstraction
Diterapkan melalui abstract class CertificateType yang memiliki method abstrak untuk mendefinisikan perilaku jenis sertifikat.

### 8. Interface
Diterapkan melalui VerifiableInterface dan SertifikatRepositoryInterface sebagai kontrak method yang harus diimplementasikan oleh class terkait.

### 9. Static, Final, dan Trait
Diterapkan melalui:
- Static method `make()` pada CertificateTypeFactory.
- Final class CertificateNumber.
- Trait GeneratesCertificateNumber untuk menghasilkan nomor sertifikat unik.

### 10. Exception Handling
Diterapkan melalui try-catch, InvalidArgumentException, dan InvalidCertificateException untuk menangani kesalahan dalam proses verifikasi sertifikat.

### 11. Object dan Database Relationship
Diterapkan melalui relasi Eloquent antara model Sertifikat, Peserta, dan Kegiatan.

### 12. MVC dan Service Layer
Diterapkan melalui pemisahan Model, View, Controller, Repository, dan Service agar struktur aplikasi lebih terorganisasi.

### 13. Design Pattern
Beberapa pola desain yang diterapkan dalam aplikasi:
- Factory Pattern.
- Repository Pattern.
- Strategy Pattern.
- Dependency Injection.
- Event dan Listener.

### 14. Testing dan Publication
Diterapkan melalui pengujian otomatis menggunakan PHPUnit/Pest serta publikasi source code melalui GitHub.

Pengujian fitur verifikasi mencakup:
- Halaman utama dapat dibuka.
- Nomor sertifikat tidak valid.
- Sertifikat aktif dinyatakan valid.
- Sertifikat tidak aktif.

Hasil pengujian terakhir:

**6 Tests Passed, 11 Assertions Passed.**

## 6. Struktur Project

```text
app/
├── Abstracts/
├── CertificateTypes/
├── Contracts/
├── Events/
├── Exceptions/
├── Factories/
├── Http/
│   └── Controllers/
├── Listeners/
├── Models/
├── Repositories/
├── Services/
├── Strategies/
├── Traits/
└── ValueObjects/

resources/
└── views/

database/
└── migrations/

routes/
└── web.php

tests/
├── Feature/
└── Unit/
```

## 7. Cara Instalasi

1. Clone repository:

```bash
git clone https://github.com/2025606601045-oss/pbo-laravel-38-sertifikat.git
```

2. Masuk ke folder project:

```bash
cd pbo-laravel-38-sertifikat
```

3. Install dependency:

```bash
composer install
```

4. Salin file konfigurasi:

```bash
copy .env.example .env
```

5. Buat application key:

```bash
php artisan key:generate
```

6. Atur koneksi database pada file `.env`.

7. Jalankan migration:

```bash
php artisan migrate
```

8. Jalankan aplikasi:

```bash
php artisan serve
```

9. Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 8. Pengujian Aplikasi

Pengujian aplikasi dilakukan dengan menjalankan perintah:

```bash
php artisan test
```

Hasil pengujian terakhir:

- 6 Tests Passed.
- 11 Assertions Passed.
- 0 Tests Failed.

## 9. Screenshot Aplikasi

### 1. Dashboard Admin

![Dashboard Admin](public/screenshots/dashboard.png)

### 2. Data Peserta

![Data Peserta](public/screenshots/peserta.png)

### 3. Data Kegiatan

![Data Kegiatan](public/screenshots/kegiatan.png)

### 4. Data Sertifikat

![Data Sertifikat](public/screenshots/sertifikat.png)

### 5. Verifikasi Sertifikat

![Verifikasi Sertifikat](public/screenshots/verifikasi.png)

### 6. Laporan Sertifikat

![Laporan Sertifikat](public/screenshots/laporan.png)

## 10. Video Demonstrasi

Video demonstrasi aplikasi akan berisi penjelasan fitur, penerapan konsep PBO, struktur kode program, serta pengujian aplikasi.

Link YouTube:

**[Tambahkan link YouTube setelah video selesai diunggah]**

## 11. Repository GitHub

Source code aplikasi UMPRI CERTIFICATE dapat diakses melalui:

https://github.com/2025606601045-oss/pbo-laravel-38-sertifikat

---

**UMPRI CERTIFICATE**

Sistem Penerbitan dan Verifikasi Sertifikat Berbasis Laravel.

Dibuat untuk memenuhi Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO).