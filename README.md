# Kyklos — Siklus Pembelian & Penjualan

Aplikasi Laravel untuk study case *Sales + Purchasing Cycle*: master data, transaksi,
serta autentikasi dan hak akses per peran.

Nama proyek diambil dari bahasa Yunani *κύκλος* (siklus), meneruskan proyek pembelajaran
sebelumnya pada bootcamp yang sama.

## Kebutuhan

- PHP 8.2 atau lebih baru (Laravel 12)
- Composer
- MySQL / MariaDB (XAMPP atau Laragon sudah mencukupi)

Tidak ada langkah build front-end. Stylesheet sudah dikompilasi dan disertakan di
`public/css/app.css`, sehingga Node tidak diperlukan untuk menjalankan aplikasi.

## Langkah menjalankan

```bash
# 1. Letakkan folder proyek di htdocs (XAMPP) atau www (Laragon)
# 2. Buat database kosong bernama db_kyklos melalui phpMyAdmin
# 3. Dari dalam folder proyek:

composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Jika nama database, user, atau password berbeda, sesuaikan `DB_DATABASE`,
`DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

## Akun awal

| Email | Kata sandi | Peran |
|---|---|---|
| `admin@kyklos.test` | `rahasia123` | Administrator |

Seeder juga membuat peran **Staf Pembelian** dan **Staf Penjualan** tanpa akun.
Buat pengguna melalui menu *Pengaturan → Pengguna* untuk melihat sidebar dan tombol
aksi menyesuaikan diri dengan hak akses masing-masing peran.

## Struktur MVC

| Lapisan | Lokasi |
|---|---|
| Router | `routes/web.php` |
| Controller | `app/Http/Controllers/` |
| Model | `app/Models/` |
| View | `resources/views/` |
| Validasi | `app/Http/Requests/` |
| Struktur database | `database/migrations/` |
| Data awal | `database/seeders/` |

Tabel mengikuti konvensi penamaan skema `db_purchase_sales` dari tugas basis data
sebelumnya: awalan `m_` untuk master data, `detail_` untuk baris item, dan tanpa awalan
untuk header dokumen. Primary key mengikuti pola `id_<nama tabel>`, sehingga setiap model
menyatakan `$table` dan `$primaryKey` secara eksplisit.

## Menu yang tersedia

- **Dashboard** — ringkasan jumlah master data dan nilai transaksi bulan berjalan
- **Master Data** — Barang, Vendor, Pelanggan
- **Siklus Pembelian** — Purchase Order (header + baris barang)
- **Siklus Penjualan** — Sales Order (header + baris barang)
- **Pengaturan** — Pengguna, Peran & Hak Akses

## Catatan keputusan teknis

**Hak akses memakai Gate bawaan Laravel, bukan paket pihak ketiga.** Nama izin disimpan
di tabel `m_permission` dan diperiksa lewat satu `Gate::before` di `AppServiceProvider`.
Paket seperti spatie/laravel-permission membawa team, wildcard, dan lapisan cache yang
tidak dibutuhkan aplikasi ini.

**Setiap sumber daya punya dua izin: `.view` dan `.manage`.** Membaca dan mengubah
dipisah karena sebagian besar peran membutuhkan yang pertama tanpa yang kedua. Memecah
lebih jauh menjadi create/update/delete belum ada kebutuhannya.

**Menghapus berarti mengarsipkan.** Dokumen merujuk baris master untuk waktu yang lama,
jadi `destroy()` mengubah `status` menjadi 4 (Dihapus) dan baris tersebut hilang dari
seluruh daftar melalui scope `visible()`.

**Subtotal, PPN, dan grand total dihitung di server.** `App\Support\OrderTotals` adalah
satu-satunya tempat perhitungan itu berada, dipakai bersama oleh purchase order dan sales
order. Formulir tidak menghitung apa pun, sehingga tidak ada dua sumber kebenaran.

**Komentar di dalam kode ditulis dalam bahasa Inggris**, mengikuti standar yang
dilampirkan untuk tugas ini. Seluruh teks yang dilihat pengguna memakai bahasa Indonesia.

## Mengubah tampilan

Stylesheet hasil kompilasi sudah disertakan, jadi langkah ini hanya diperlukan bila
`resources/css/app.css` atau kelas pada Blade diubah:

```bash
npm install
npm run build:css
```

## Cakupan

Siklus dokumen penuh pada skema aslinya berlanjut ke goods receipt, delivery order,
invoice, retur, dan pembayaran. Yang diimplementasikan di sini adalah dokumen kepala
kedua siklus — purchase order dan sales order — beserta seluruh master data dan
pengaturan hak aksesnya. Dokumen lanjutan mengikuti pola header/detail yang sama persis
dan merupakan penambahan berikutnya yang wajar.
