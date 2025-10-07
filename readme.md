# Day 2 - Tugas 2 - v2 - Data Customer (PHP + JSON)

## Deskripsi Proyek

Proyek ini merupakan aplikasi **CRUD (Create, Read, Update, Delete)** berbasis **PHP** yang menyimpan data pelanggan dalam **file JSON**, tanpa menggunakan database seperti MySQL. Aplikasi ini memungkinkan pengguna untuk menambahkan, mengubah, dan menghapus data pelanggan secara langsung melalui antarmuka web yang sederhana namun fungsional.

Aplikasi dikembangkan menggunakan **Bootstrap 5** untuk tampilan yang responsif dan bersih.

[![PHP](https://img.shields.io/badge/PHP-8%2B-blue?logo=php)](https://www.php.net/) [![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3.8-purple?logo=bootstrap)](https://getbootstrap.com/) [![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](https://opensource.org/licenses/MIT)
### DEMO
[![Demo](https://img.shields.io/badge/Live%20Demo-Click%20Here-brightgreen?style=for-the-badge)](https://iyo.biz.id/bpptik-day2-task2-data-customer-v2)

---

## Fitur Utama

[x] **Create Data** – Menambahkan data pelanggan baru dengan nama dan jenis kelamin.
[x] **Read Data** – Menampilkan seluruh data pelanggan dalam tabel Bootstrap.
[x] **Update Data** – Mengedit data pelanggan langsung dari tabel, memuat datanya kembali ke form.
[x] **Delete Data** – Menghapus data pelanggan secara permanen berdasarkan ID unik.
[x] **File JSON Storage** – Semua data disimpan dalam file `data_customer.json`.

---

## Struktur Proyek

```plaintext
📂 project-folder/
├── index.php                # File utama berisi seluruh logika CRUD
├── data_customer.json       # File JSON tempat menyimpan data pelanggan
├── css/
│   └── bootstrap.min.css    # Framework CSS Bootstrap
├── js/
│   └── bootstrap.bundle.min.js # Script Bootstrap untuk interaktivitas
└── README.md                # Dokumentasi proyek
```

---

## Alur Kerja CRUD

### 1. **Create (Menambah Data)**

Pengguna mengisi form `Nama` dan `Jenis Kelamin`, lalu menekan tombol **Simpan**.
Data akan ditambahkan ke dalam file `data_customer.json` dengan ID unik (`uniqid()`).

### 2. **Read (Menampilkan Data)**

Data dari file JSON dibaca menggunakan `file_get_contents()` dan dikonversi menjadi array PHP menggunakan `json_decode()`. Hasilnya ditampilkan dalam tabel dengan kolom:

* Nomor Urut
* Nama
* Jenis Kelamin
* Aksi (Edit / Delete)

### 3. **Update (Memperbarui Data)**

Saat tombol **Edit** ditekan, data akan dimuat ke form input. Setelah diedit, pengguna menekan **Simpan** untuk memperbarui data pada file JSON berdasarkan `id` yang sesuai.

### 4. **Delete (Menghapus Data)**

Tombol **Delete** akan menghapus data dari file JSON berdasarkan ID unik yang dikirim melalui form tersembunyi (`hidden input`).

---

## Teknologi yang Digunakan

| Komponen               | Keterangan            |
| ---------------------- | --------------------- |
| **Bahasa Pemrograman** | PHP 8+                |
| **Format Penyimpanan** | JSON (tanpa database) |
| **Framework CSS**      | Bootstrap 5           |
| **Struktur Tampilan**  | HTML5 + PHP Embedded  |

---

## Cara Menjalankan Proyek

1. Pastikan Anda telah menginstal **PHP 8+** di komputer Anda.
2. Simpan seluruh file proyek di dalam satu folder.
3. Jalankan server lokal menggunakan perintah:

   ```bash
   php -S localhost:8000
   ```
4. Akses proyek melalui browser di alamat:

   ```
   http://localhost:8000
   ```
5. Tambahkan data pelanggan melalui form, lalu gunakan fitur **Edit** atau **Delete** untuk mengelola data.

---

## Penulis

| **Keterangan** | **Detail**                     |
| -------------- | ------------------------------ |
| **Nama**       | Salam Budiarto                 |
| **Kelas**      | B                              |
| **Tugas**      | Day 2 - Tugas 2 - v2 - Data Customer (PHP + JSON) |
| **Tanggal**    | 07 Oktober 2025, 13:00 WIB     |

---

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran dasar pemrograman PHP dan tidak memerlukan lisensi komersial. Anda bebas memodifikasi dan mengembangkan proyek ini untuk keperluan edukasi.
