# lab12_web
# LAPORAN PRAKTIKUM 12
# INTEGRASI API DAN WEB DINAMIS

## IDENTITAS MAHASISWA

- Nama: Isnaini
- NIM: 312510380
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web

## 1. TUJUAN PRAKTIKUM

1. Memahami konsep API dan REST API.
2. Membuat endpoint API menggunakan PHP.
3. Memahami penggunaan HTTP Method GET dan POST.
4. Menggunakan JSON sebagai format pertukaran data.
5. Menggunakan Fetch API untuk mengambil dan mengirim data.
6. Menerapkan validasi input dan autentikasi pengguna.

## 2. ALAT DAN BAHAN

1. XAMPP
2. PHP 8.2.12
3. MySQL/MariaDB
4. Visual Studio Code
5. Google Chrome
6. phpMyAdmin

## 3. DASAR TEORI

API (Application Programming Interface) merupakan antarmuka yang memungkinkan dua aplikasi saling berkomunikasi dan bertukar data.

REST API merupakan jenis API yang menggunakan HTTP Method seperti GET dan POST untuk mengakses serta mengelola data.

JSON (JavaScript Object Notation) merupakan format pertukaran data yang ringan dan mudah dibaca oleh manusia maupun mesin.

Fetch API merupakan fitur JavaScript yang digunakan untuk melakukan request ke server dan menerima response secara asynchronous.

## 4. LANGKAH KERJA DAN HASIL PRAKTIKUM

### 4.1 Persiapan Lingkungan

Pada tahap awal dilakukan pengaktifan Apache dan MySQL melalui XAMPP agar aplikasi PHP dan database dapat dijalankan secara lokal.

**Dokumentasi 1. XAMPP**
![masukan](ss21/foto1.png)

### 4.2 Persiapan Database

Database yang digunakan pada praktikum ini adalah `latihan_oop` dengan tabel `artikel`. Database digunakan untuk menyimpan data artikel yang akan diakses melalui API.

**Dokumentasi 2. Database**

[MASUKKAN SCREENSHOT DATABASE latihan_oop DAN TABEL artikel DI SINI]

### 4.3 Pembuatan Endpoint GET

Endpoint GET dibuat pada file `api/artikel.php`. Endpoint ini berfungsi mengambil seluruh data artikel dari database dan mengembalikannya dalam format JSON.

Alamat endpoint:

`http://localhost/lab10_php_oop/api/artikel.php`

Hasil pengujian menunjukkan bahwa data artikel berhasil ditampilkan dalam format JSON dengan status HTTP 200 OK.

**Dokumentasi 3. Hasil GET API**

[MASUKKAN SCREENSHOT HASIL JSON GET API DI SINI]

### 4.4 Implementasi Fetch API

File `demo_api.php` digunakan untuk mengambil data dari endpoint API menggunakan JavaScript Fetch.

Data artikel yang diperoleh dari server kemudian ditampilkan pada halaman web secara dinamis.

Hasil pengujian menunjukkan bahwa daftar artikel berhasil ditampilkan pada browser.

**Dokumentasi 4. Hasil Fetch API**

[MASUKKAN SCREENSHOT HALAMAN demo_api.php YANG MENAMPILKAN ARTIKEL DI SINI]

### 4.5 Pembuatan dan Pengujian POST API

Endpoint POST digunakan untuk menambahkan artikel baru ke database dengan mengirimkan data dalam format JSON.

Pengujian dilakukan melalui halaman `demo_post.php` dengan mengisi judul dan isi artikel.

Hasil pengujian menunjukkan bahwa artikel berhasil ditambahkan dengan status HTTP 201 Created.

**Dokumentasi 5. POST Berhasil**

[MASUKKAN SCREENSHOT HASIL POST DENGAN STATUS HTTP 201 DI SINI]

### 4.6 Pengujian Autentikasi

Pengujian autentikasi dilakukan dengan mencoba mengirim artikel ketika pengguna belum login.

Sistem menolak permintaan tersebut dan memberikan status HTTP 401 Unauthorized. Hal ini menunjukkan bahwa penambahan artikel memerlukan sesi login.

**Dokumentasi 6. Pengujian Autentikasi**

[MASUKKAN SCREENSHOT STATUS HTTP 401 DI SINI]

### 4.7 Pengujian Validasi Input

Pengujian validasi dilakukan dengan mengirim form dalam keadaan judul dan isi artikel kosong setelah pengguna login.

Sistem menolak data tersebut dan menampilkan pesan bahwa judul dan isi wajib diisi dengan status HTTP 400 Bad Request.

**Dokumentasi 7. Pengujian Validasi**

[MASUKKAN SCREENSHOT STATUS HTTP 400 DI SINI]

### 4.8 Verifikasi Data pada Database

Setelah proses POST berhasil, dilakukan pemeriksaan melalui phpMyAdmin untuk memastikan bahwa artikel baru benar-benar tersimpan pada tabel `artikel`.

Hasil pemeriksaan menunjukkan bahwa data artikel berhasil tersimpan di database.

**Dokumentasi 8. Data Artikel Tersimpan**

[MASUKKAN SCREENSHOT DATA ARTIKEL DI TABEL artikel PADA phpMyAdmin DI SINI]

## 5. HASIL PENGUJIAN

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | GET data artikel | Berhasil, HTTP 200 |
| 2 | Menampilkan artikel menggunakan Fetch | Berhasil |
| 3 | Menambahkan artikel menggunakan POST | Berhasil, HTTP 201 |
| 4 | POST tanpa login | Ditolak, HTTP 401 |
| 5 | POST dengan input kosong | Ditolak, HTTP 400 |
| 6 | Memeriksa data di database | Berhasil |

## 6. KESIMPULAN

Berdasarkan praktikum yang telah dilakukan, integrasi API dengan aplikasi web dinamis berhasil diterapkan menggunakan PHP dan JavaScript.

Endpoint GET berhasil mengambil data artikel dari database dalam format JSON. Endpoint POST berhasil menambahkan artikel baru ke database. Fetch API juga berhasil digunakan untuk mengambil dan menampilkan data artikel pada halaman web.

Selain itu, autentikasi pengguna dan validasi input berhasil diterapkan sehingga permintaan POST tanpa login dan pengiriman data kosong dapat ditolak oleh server.

