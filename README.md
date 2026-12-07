# Sistem Manajemen Relawan & Tanggap Bencana

Aplikasi web untuk mengelola posko bencana, relawan, keahlian, bantuan, dan distribusi
bantuan ke posko. Dibangun dengan **Laravel 13** dan **PHP 8.3** memakai database **SQLite**.

## Anggota

Project ini adalah **project individu**:

- **Bildan Ferly Nugraha** — NIM 2025606601083

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Lalu buka [http://localhost:8000](http://localhost:8000) di browser.

## Akun Demo

| Peran   | Email               | Kata Sandi |
| ------- | ------------------- | ---------- |
| Admin   | admin@relawan.id    | password   |
| Relawan | relawan@relawan.id  | password   |

Admin bisa menambah, mengubah, **dan menghapus** data. Pengguna biasa (relawan)
bisa menambah dan mengubah data, tetapi **tidak bisa menghapus** (akses hapus
dibatasi untuk admin saja).

## Fitur Utama

- **Autentikasi + peran**: registrasi, login, logout; peran `admin` dan `user`
  (relawan). Penghapusan data hanya boleh dilakukan admin.
- **5 modul CRUD**: Posko, Relawan, Keahlian, Bantuan, dan Distribusi.
- **Transaksi distribusi**: setiap distribusi mengurangi stok bantuan secara
  otomatis di dalam satu transaksi database. Jika stok tidak mencukupi,
  distribusi ditolak dan stok tetap utuh (rollback). Mengubah distribusi
  mengembalikan stok lama lalu menghitung ulang; menghapus distribusi
  mengembalikan stok bantuan.
- **Dashboard statistik**: total relawan, posko aktif, total stok bantuan,
  total distribusi, distribusi per wilayah, dan 5 distribusi terbaru.
- **Pencarian**: semua daftar data bisa dicari lewat kolom pencarian (`?q=`),
  dengan paginasi 10 data per halaman.
- **Peringatan stok menipis**: bantuan yang stoknya sudah mencapai atau di bawah
  stok minimum ditandai "Menipis".
- **Relasi relawan–keahlian**: satu relawan bisa punya banyak keahlian
  (many-to-many) yang dipilih lewat checkbox di formulir.

## Struktur Folder

```
app/
├── Domain/                 # Logika domain PBO (class abstrak, interface, trait, exception)
│   ├── ReliefResource.php  # Class abstrak sumber daya bantuan
│   ├── MedicalAid.php      # Bantuan medis
│   ├── FoodSupply.php      # Bantuan makanan
│   ├── LogistikAid.php     # Bantuan logistik
│   ├── DispatchableInterface.php
│   ├── ResourceResolver.php
│   ├── KodeDistribusi.php  # Generator kode distribusi
│   ├── Statistik.php       # Angka ringkasan dashboard
│   ├── LogsActivity.php    # Trait pencatat aktivitas
│   ├── ActivityLogger.php
│   └── StokTidakCukupException.php
├── Services/
│   └── DistribusiService.php   # Transaksi buat/ubah distribusi + stok
├── Models/
│   ├── User.php            # Pengguna + peran (isAdmin)
│   ├── Posko.php
│   ├── Relawan.php
│   ├── Keahlian.php
│   ├── Bantuan.php
│   └── Distribusi.php
├── Http/Controllers/       # Auth, Dashboard, Posko, Relawan, Keahlian, Bantuan, Distribusi
resources/views/            # Blade: layouts, auth, dashboard, dan 5 modul
routes/web.php              # Semua route aplikasi
database/
├── migrations/             # Tabel users, posko, relawan, keahlian, bantuan, distribusi
└── seeders/                # Data demo (akun, posko, relawan, bantuan, distribusi)
tests/Feature/PboSmokeTest.php  # Smoke test halaman + transaksi distribusi
```

## Penjelasan 14 Materi PBO

| No | Materi | File/Class | Contoh singkat |
| -- | ------ | ---------- | -------------- |
| 1 | Class & Object | `app/Models/Posko.php` | `class Posko extends Model` — objek posko dibuat lewat `Posko::create([...])` |
| 2 | Enkapsulasi | `app/Models/Bantuan.php` | Properti `$table` protected; stok diakses lewat method `isStokMenipis()` |
| 3 | Inheritance (Pewarisan) | `app/Domain/MedicalAid.php` | `class MedicalAid extends ReliefResource` mewarisi stok & `kurangiStok()` |
| 4 | Polimorfisme | `app/Domain/MedicalAid.php`, `FoodSupply.php`, `LogistikAid.php` | Ketiganya meng-override `hitungKebutuhan()` dan `getJenis()` dengan cara berbeda |
| 5 | Abstract Class | `app/Domain/ReliefResource.php` | `abstract class ReliefResource` dengan method abstrak `hitungKebutuhan()` dan `getJenis()` |
| 6 | Interface | `app/Domain/DispatchableInterface.php` | Mendeklarasikan `canDispatch()` dan `getPrioritas()`, diimplementasikan 3 class bantuan |
| 7 | Konstruktor | `app/Domain/ReliefResource.php` | `__construct(string $nama, string $satuan, int $stok, ...)` mengisi data awal objek |
| 8 | Destruktor | `app/Domain/ActivityLogger.php` | `__destruct()` dipakai untuk menutup/menyelesaikan pencatatan saat objek dihancurkan |
| 9 | Method & Properti Static | `app/Domain/Statistik.php` | `Statistik::totalRelawan()`, `totalPoskoAktif()`, `distribusiPerWilayah()` dipanggil tanpa objek |
| 10 | Trait | `app/Domain/LogsActivity.php` | Trait `LogsActivity` dengan `catatAktivitas()` dipakai di semua controller (`use LogsActivity;`) |
| 11 | Exception Handling | `app/Domain/StokTidakCukupException.php`, `app/Http/Controllers/DistribusiController.php` | Service melempar `StokTidakCukupException` saat stok kurang; controller menangkapnya dengan `try/catch` dan menampilkan error pada field jumlah |
| 12 | Namespace | `app/Models`, `app/Domain`, `app/Services`, `app/Http/Controllers` | Setiap class berada di namespace-nya sendiri, mis. `App\Domain\Statistik` |
| 13 | Dependency Injection | `app/Http/Controllers/DistribusiController.php` | `DistribusiService` disuntikkan lewat konstruktor: `__construct(protected DistribusiService $service)` |
| 14 | Relasi Antar Class | `app/Models/Relawan.php`, `Keahlian.php`, `Distribusi.php` | `Relawan belongsToMany Keahlian`, `Posko hasMany Distribusi`, `Distribusi belongsTo Posko/Bantuan/Relawan` |

## Video Penjelasan

Tautan video YouTube: [akan diisi]

## Menjalankan Test

```bash
php artisan test --filter=PboSmokeTest
```

Test memeriksa semua halaman utama bisa diakses admin (status 200) dan transaksi
distribusi mengurangi stok dengan benar serta menolak jumlah melebihi stok.
