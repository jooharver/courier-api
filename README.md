# Courier API - Laravel

REST API sederhana untuk manajemen Kurir (Courier). Project ini dibuat sebagai bentuk pemenuhan kualifikasi *Technical Test*, dibangun menggunakan **Laravel 11** dengan arsitektur yang bersih, *best practices*, dan *automated testing*.

## 🚀 Fitur Utama

Sesuai dengan *brief requirements*, project ini telah mengimplementasikan:

1. **Database & Pemodelan:** Pembuatan tabel master data Kurir/Courier. Selain nama dan level (1-5), ditambahkan juga kolom relevan seperti nomor telepon dan pelat kendaraan.
2. **Fungsi CRUD Utama:** Implementasi lengkap untuk controller index, show, store, update, dan destroy.
3. **Controller Index Lanjutan:**
  - Menampilkan hasil dengan Pagination.
  - *Default sorting* (pengurutan) berdasarkan nama kurir.
  - Opsi *override sorting* dari *frontend* berdasarkan tanggal didaftarkan (`?sort=created_at`).
  - Pencarian adaptif memecah kata (contoh: request `?search=budi agung` akan *match* dengan "Budiono Hadi Agung").
  - Filter multikriteria untuk menampilkan level tertentu saja (contoh: `?level=2,3`).
4. **Controller Show:** Mengembalikan seluruh detail data spesifik dari satu kurir yang dipilih.
5. **Controller Store & Update (Validasi):** Menggunakan `FormRequest` terpisah untuk validasi input yang komprehensif (termasuk validasi wajib rentang level 1-5) yang telah lulus *Feature Test* untuk memastikan data benar-benar tersimpan ke database.
6. **Controller Destroy:** Menghapus data kurir yang telah lulus *Feature Test* untuk memastikan data benar-benar hilang dari database.

## 🛠️ Persyaratan Sistem

- PHP >= 8.2
- Composer
- (Tidak perlu menginstal MySQL/PostgreSQL, project ini sudah dikonfigurasi menggunakan **SQLite** untuk kemudahan pengujian).

## 📥 Panduan Instalasi & Setup

Ikuti langkah-langkah berikut untuk menjalankan project ini di komputer lokal:

**1. Clone Repository**
```bash
git clone https://github.com/jooharver/courier-api.git
cd courier-api
```

**2. Install Dependencies**
```bash
composer install
```

**3. Setup Environment**
Duplikat file konfigurasi dan hasilkan *application key*:
```bash
cp .env.example .env
php artisan key:generate
```
*(Catatan: `.env.example` sudah diset otomatis ke `DB_CONNECTION=sqlite`, tidak perlu mengubah konfigurasi database).*

**4. Jalankan Migrasi dan Seeder**
Jalankan perintah berikut untuk membuat struktur tabel dan mengisi data *dummy* kurir:
```bash
php artisan migrate --seed
```

> ⚠️ **PENTING - Pertanyaan Terminal:**
> Karena menggunakan SQLite, saat menjalankan perintah migrasi di atas, terminal mungkin akan memunculkan pertanyaan berikut:
> `The SQLite database does not exist: database/database.sqlite. Would you like to create it? (yes/no) [yes]:`
> **Ketik `yes` atau cukup tekan `Enter`** untuk mengizinkan Laravel membuat file database secara otomatis.

## 🧪 Menjalankan Automated Test (PHPUnit)

Project ini memiliki *test coverage* untuk memastikan semua instruksi dari *brief* terpenuhi secara sistem. Untuk menjalankan *test*, gunakan perintah:

```bash
php artisan test
```
*Pastikan semua indikator berwarna hijau (PASS).*

![Hasil Test PHPUnit](public/docs/courier-api-test-result.png)

## 📡 Dokumentasi API (Endpoints)

Base URL: `http://localhost:8000/api/couriers`

| Method | Endpoint | Deskripsi | Query Params / Body |
|---|---|---|---|
| `GET` | `/` | Mengambil semua data kurir | `?search=nama`, `?level=1,2`, `?sort=created_at` |
| `POST` | `/` | Menambah kurir baru | JSON Body: `name`, `phone_number`, `vehicle_plate`, `level` (1-5) |
| `GET` | `/{id}` | Mengambil detail 1 kurir | - |
| `PUT` | `/{id}` | Mengupdate data kurir | JSON Body: `name`, `phone_number`, `vehicle_plate`, `level` |
| `DELETE` | `/{id}` | Menghapus data kurir | - |