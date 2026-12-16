# UMPRI CERTIFICATE

**Sistem Penerbitan dan Verifikasi Sertifikat Berbasis Laravel**

## 1. Deskripsi Project

UMPRI CERTIFICATE merupakan aplikasi berbasis web yang dirancang untuk membantu proses pengelolaan, penerbitan, dan verifikasi sertifikat kegiatan di lingkungan Universitas Muhammadiyah Pringsewu (UMPRI).

Aplikasi ini dibangun menggunakan framework Laravel dengan menerapkan konsep Object-Oriented Programming (OOP) dalam proses bisnis penerbitan dan verifikasi sertifikat.

Sistem ini membantu administrator mengelola data peserta, kegiatan, sertifikat, QR Code, riwayat verifikasi, serta laporan sertifikat secara digital.

## 2. Identitas Mahasiswa

- 2. Identitas Mahasiswa

Nama: Fadhil Husein
NPM: 2025606601045
Kelas: PBO - A
Program Studi: Sistem dan Teknologi Informasi
Repository GitHub: https://github.com/2025606601045-oss/pbo-laravel-38-sertifikat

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
7. Pengelolaan data pengguna.
8. Penerbitan sertifikat secara digital.
9. Pembuatan nomor sertifikat unik.
10. Pembuatan QR Code sertifikat.
11. Verifikasi keaslian sertifikat.
12. Pemeriksaan status sertifikat aktif dan tidak aktif.
13. Pencatatan riwayat verifikasi sertifikat.
14. Pencetakan sertifikat.
15. Pencarian data sertifikat.
16. Laporan sertifikat.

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
Diterapkan melalui try-catch, InvalidArgumentException, dan InvalidCertificateException untuk menangani kesalahan dalam proses penerbitan dan verifikasi sertifikat.

### 11. Object dan Database Relationship
Diterapkan melalui relasi Eloquent antara model:
- Sertifikat belongsTo Peserta.
- Sertifikat belongsTo Kegiatan.
- Peserta hasMany Sertifikat.
- Kegiatan hasMany Sertifikat.
- Sertifikat hasMany VerifikasiLog.
- VerifikasiLog belongsTo Sertifikat.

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

Pengujian fitur mencakup:
- Halaman utama dapat dibuka.
- Nomor sertifikat tidak valid.
- Sertifikat aktif dinyatakan valid.
- Sertifikat tidak aktif.
- Admin dapat mengelola pengguna.
- Admin tidak dapat menghapus akun sendiri.
- Admin terakhir tidak dapat dihapus.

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

8. Buat symbolic link storage:

```bash
php artisan storage:link
```

9. Jalankan aplikasi:

```bash
php artisan serve
```

10. Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 8. Pengujian Aplikasi

Pengujian aplikasi dilakukan dengan menjalankan perintah:

```bash
php artisan test
```

Hasil pengujian terakhir:

- 12 Tests Passed.
- 28 Assertions Passed.
- 0 Tests Failed.

Durasi pengujian terakhir: 1.17 detik.

## 9. Database Aplikasi

Aplikasi menggunakan lima tabel utama:

1. `users`
2. `pesertas`
3. `kegiatans`
4. `sertifikats`
5. `verifikasi_logs`

Tabel `verifikasi_logs` digunakan untuk menyimpan riwayat pemeriksaan sertifikat, termasuk nomor sertifikat, status verifikasi, keterangan, dan waktu pemeriksaan.

## 10. Screenshot Aplikasi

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

## 11. Video Demonstrasi

Video demonstrasi aplikasi akan berisi:
- Penjelasan aplikasi UMPRI CERTIFICATE.
- Demonstrasi login Admin dan Peserta.
- Demonstrasi pengelolaan data.
- Proses penerbitan sertifikat.
- Proses verifikasi menggunakan QR Code.
- Demonstrasi riwayat verifikasi.
- Penjelasan penerapan 14 konsep PBO.
- Penjelasan struktur kode program.
- Pengujian aplikasi.

Link YouTube:

**[Tambahkan link YouTube setelah video selesai diunggah]**

## 12. Repository GitHub

Source code aplikasi UMPRI CERTIFICATE dapat diakses melalui:

https://github.com/2025606601045-oss/pbo-laravel-38-sertifikat

---

**UMPRI CERTIFICATE**

Sistem Penerbitan dan Verifikasi Sertifikat Berbasis Laravel.

Dibuat untuk memenuhi Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO).
