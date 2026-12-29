# UAS Praktikum Pemrograman Web — Paket C (Arsip Dokumen Program Studi)

- **Nama:** Christian Aprilio Sihite
- **NIM:** 2401020151
- **Mata kuliah:** Praktikum Pemrograman Web (INF11197)
- **Paket soal:** C — Arsip Dokumen Program Studi

Aplikasi Laravel sederhana untuk mengelola arsip dokumen program studi berdasarkan
kategori. Admin dapat menambah, mengubah, dan menghapus dokumen, sedangkan pembaca
hanya dapat melihat dan mencari dokumen.

## Entitas dan relasi

- `kategoris` (induk): `id`, `nama` (unik)
- `dokumens` (anak): `id`, `nomor` (unik), `judul`, `kategori_id` (foreign key ke `kategoris.id`)
- Relasi: satu kategori memiliki banyak dokumen; satu dokumen milik satu kategori.
- `users`: `id`, `name`, `email`, `password` (hash), `role` (`admin` / `pembaca`, default `pembaca`).

## Data awal

| Nomor | Judul | Kategori |
|---|---|---|
| DK001 | Panduan Praktikum | Akademik |
| DK002 | SOP Laboratorium | Operasional |

## Menjalankan aplikasi (lokal, SQLite)

Prasyarat: PHP 8.3+, Composer, dan ekstensi `pdo_sqlite`.

1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`
3. Buat berkas database: `New-Item database/database.sqlite -ItemType File -Force`
4. `php artisan migrate --seed`
5. `php artisan serve`
6. Buka `http://127.0.0.1:8000/login` lalu masuk, atau langsung `http://127.0.0.1:8000/dokumen`

## Akun uji lokal (tanpa kredensial di repositori)

`UserSeeder` membuat dua akun dengan email tetap:

| Peran | Email |
|---|---|
| Admin | `admin@example.test` |
| Pembaca | `pembaca@example.test` |

Kata sandi tidak ditulis di repositori. Seeder membacanya dari `.env` lokal
(`SEED_ADMIN_PASSWORD` dan `SEED_PEMBACA_PASSWORD`); jika kosong, seeder membuat kata
sandi acak dan menampilkannya sekali di terminal saat seeding.

## Route utama

| Method | URI | Name | Akses |
|---|---|---|---|
| GET | `/login` | `login` | Tamu/umum |
| POST | `/login` | `login.store` | Tamu/umum |
| POST | `/logout` | `logout` | Pengguna login |
| GET | `/dokumen` | `dokumen.index` | Admin & pembaca (login) |
| GET | `/dokumen/create` | `dokumen.create` | Admin (`can:kelola-dokumen`) |
| POST | `/dokumen` | `dokumen.store` | Admin (`can:kelola-dokumen`) |
| GET | `/dokumen/{dokumen}/edit` | `dokumen.edit` | Admin (`can:kelola-dokumen`) |
| PUT/PATCH | `/dokumen/{dokumen}` | `dokumen.update` | Admin (`can:kelola-dokumen`) |
| DELETE | `/dokumen/{dokumen}` | `dokumen.destroy` | Admin (`can:kelola-dokumen`) |

## Fitur

- CRUD dokumen lengkap (admin) dengan validasi `nomor` wajib & unik, `judul` wajib,
  dan `kategori_id` harus terdaftar.
- Pencarian GET `cari` berdasarkan judul dan filter GET `kategori_id`; keduanya dapat
  digabung.
- Login/logout berbasis session, password di-hash, proteksi CSRF (`@csrf`) di semua form
  tulis, dan keluaran Blade memakai `{{ }}` (aman dari HTML/script).
- Otorisasi di server dengan Gate `kelola-dokumen` + middleware `can:kelola-dokumen`.
  Pembaca yang membuka route tulis langsung mendapat 403 Forbidden.
- Tampilan HTML sederhana tanpa CSS.

## Pengujian

```bash
php artisan test --compact
```

Cakupan: CRUD & validasi (`DokumenCrudTest`), pencarian/filter (`FilterDokumenTest`),
akses peran (`AksesDokumenTest`), dan halaman utama (`ExampleTest`).

## Temuan dan perbaikan

- **Temuan:** pada pengujian awal, 19 dari 20 tes lulus. Tes ubah/hapus dokumen gagal
  (`Nomor dokumen sudah digunakan.`) karena `Route::resource('dokumen', ...)` menebak
  nama parameter route menjadi `{dokuman}`, sehingga implicit model binding tidak
  menemukan dokumen yang akan diubah.
- **Perbaikan:** menambahkan `->parameters(['dokumen' => 'dokumen'])` pada definisi
  `Route::resource` di `routes/web.php` agar parameter route menjadi `{dokumen}`.
- **Uji ulang:** `php artisan test --compact` menghasilkan 20 tes / 60 assertion lulus.
