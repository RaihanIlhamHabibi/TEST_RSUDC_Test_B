# SIMANTAP — Sistem Informasi Manajemen Tim & Pegawai

Aplikasi web untuk menyusun dan mengelola **tim kerja** di lingkungan **RSUD Cengkareng**.
Anggota tim dipilih langsung dari **data master pegawai**, sehingga penyusunan tim menjadi cepat,
konsisten, dan tidak lagi dilakukan secara manual di spreadsheet.

---

## Fitur

Sesuai kebutuhan, aplikasi ini menyediakan empat fungsi utama:

1. **Membuat data master tim** — menambahkan tim menggunakan nama tim sesuai skema `mst_tim`.
2. **Membuat data tim dari master pegawai** — memilih anggota tim langsung dari daftar pegawai, dengan
   penentuan satu orang sebagai **Ketua** dan sisanya sebagai **Anggota**.
3. **Menampilkan daftar tim** — seluruh tim ditampilkan beserta susunan anggotanya.
4. **Menghapus tim dari daftar** — menghapus tim langsung dari daftar (beserta keanggotaannya).

Fitur pendukung:

- **Master Pegawai** dengan pencarian server-side berdasarkan nama pegawai.
- **Pencarian pegawai** pada saat pemilihan anggota tim.
- **Validasi lengkap**: kode & nama tim unik, serta wajib ada tepat **satu Ketua** dalam setiap tim.
- Notifikasi (toast) untuk setiap aksi berhasil maupun gagal.

---

## Arsitektur

Aplikasi dibangun dengan pemisahan yang jelas antara **back-end (REST API)** dan **front-end**.
Back-end hanya menyediakan data dalam bentuk **JSON**, sedangkan front-end mengambil data tersebut
melalui **jQuery AJAX** dan menampilkannya di browser.

```
┌──────────────────────────────┐        AJAX (JSON)        ┌────────────────────────────┐
│  Front-end (Browser)         │  ───────────────────────► │  Back-end (REST API)       │
│  Blade + Bootstrap + jQuery  │  ◄─────────────────────── │  Laravel Route + Controller │
└──────────────────────────────┘                           └──────────────┬─────────────┘
                                                                          │ Eloquent ORM
                                                                          ▼
                                                                  ┌──────────────┐
                                                                  │    MySQL     │
                                                                  └──────────────┘
```

Halaman web (Blade) **tidak** mengambil data langsung dari database. Seluruh data diambil dari API
sehingga back-end dan front-end benar-benar terpisah.

---

## Teknologi

| Komponen      | Keterangan                                              |
|---------------|---------------------------------------------------------|
| Bahasa        | PHP 8.3                                                 |
| Framework     | Laravel 13 (Eloquent ORM)                               |
| Database      | MySQL                                                   |
| Back-end      | REST API (Route + Controller + API Resource + Form Request) |
| Front-end     | Blade, Bootstrap 5.3.3, Bootstrap Icons                 |
| Interaksi     | jQuery 3.7 + AJAX                                       |
| Data awal     | DB Seeder (PegawaiSeeder, TimSeeder)                    |

---

## Struktur Database (ERD)

```
mst_tim (1) ──< trx_tim_peg >── (1) pegawai
```

- **mst_tim** — `tim_id` (bigint), `tim_name` (varchar).
- **pegawai** — `peg_id` (bigint), `peg_nama` (varchar, nullable).
- **trx_tim_peg** (tabel pivot) — `tim_peg_id` (bigint), `tim_id`, `peg_id`; kombinasi `tim_id` + `peg_id` unik.

Nama tabel dan kolom kunci mengikuti diagram tugas. Beberapa kolom metadata tambahan tetap tersedia untuk
mendukung antarmuka SIMANTAP yang sudah ada. Relasi pegawai dan tim bersifat **many-to-many**.

---

## Daftar Endpoint API

Base URL: `/api`

| Method | Endpoint           | Keterangan                              |
|--------|--------------------|-----------------------------------------|
| GET    | `/api/pegawai`     | Daftar master pegawai (mendukung `?q=`) |
| GET    | `/api/pegawai/{id}`| Detail satu pegawai                     |
| GET    | `/api/tim`         | Daftar tim beserta anggotanya           |
| POST   | `/api/tim`         | Membuat tim baru beserta anggotanya     |
| GET    | `/api/tim/{id}`    | Detail satu tim                         |
| PUT    | `/api/tim/{id}`    | Memperbarui data tim dan anggotanya     |
| DELETE | `/api/tim/{id}`    | Menghapus tim                           |

Semua respons API menggunakan format konsisten:

```json
{
  "success": true,
  "message": "Daftar tim berhasil dimuat.",
  "data": [ ... ]
}
```

---

## Menjalankan Aplikasi di Windows (Laragon)

### Prasyarat

- **PHP 8.3** dengan ekstensi `pdo_mysql`.
- **Composer**.
- **Laragon** dengan MySQL aktif.

### Langkah instalasi

1. Jalankan Laragon dan pastikan layanan **MySQL** sudah aktif.
2. Buat database bernama `simantap` lewat HeidiSQL/phpMyAdmin, atau jalankan SQL berikut:

   ```sql
   CREATE DATABASE simantap
       CHARACTER SET utf8mb4
       COLLATE utf8mb4_unicode_ci;
   ```

3. Buka PowerShell, lalu masuk ke folder project:

   ```powershell
   cd C:\TestRSUD\TES-B_SIMANTAP_NonAI
   ```

   Jika project berada di lokasi lain, ganti path tersebut dengan lokasi project Anda.

4. Siapkan file environment dan dependensi:

   ```powershell
   if (-not (Test-Path .env)) {
       Copy-Item .env.example .env
   }
   composer install
   ```

5. Buka `.env` dan pastikan konfigurasi database sesuai dengan MySQL Laragon:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=simantap
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` jika akun MySQL Anda berbeda. Pada instalasi Laragon standar, `root` biasanya tidak memakai password.

6. Untuk instalasi baru, buat application key lalu jalankan migrasi dan seeder:

   ```powershell
   php artisan key:generate
   php artisan config:clear
   php artisan migrate --seed
   ```

   Jangan jalankan `key:generate` lagi jika `.env` sudah memiliki `APP_KEY` dan aplikasi sudah digunakan.

7. Jalankan server Laravel:

   ```powershell
   php artisan serve
   ```

8. Buka `http://127.0.0.1:8000` pada browser.

### Jika terjadi kendala

- **`SQLSTATE[HY000] [2002]` / koneksi ditolak**: pastikan MySQL Laragon aktif dan `DB_HOST`/`DB_PORT` pada `.env` benar. Periksa port dengan:

  ```powershell
  Test-NetConnection 127.0.0.1 -Port 3306
  ```

- **`MissingAppKeyException`**: jalankan `php artisan key:generate`, lalu `php artisan config:clear`.
- Setelah mengubah `.env`, jalankan kembali `php artisan config:clear`.

---

## Cara Menggunakan

1. **Beranda** — menampilkan ringkasan jumlah pegawai, tim, dan penugasan.
2. **Data Tim** — klik **Tambah Tim**, isi nama tim, lalu pilih anggotanya dari daftar pegawai.
   Antarmuka menyediakan pilihan **Ketua** dan **Anggota** sebagai metadata tambahan.
   Daftar tim akan otomatis diperbarui dan dapat dihapus melalui tombol hapus.
3. **Master Pegawai** — mencari dan melihat seluruh data pegawai.

---

## Lisensi

Dikembangkan untuk keperluan internal RSUD Cengkareng.
