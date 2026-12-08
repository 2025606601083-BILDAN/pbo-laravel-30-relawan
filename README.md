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

Setiap materi di bawah ini benar-benar dipakai di dalam kode aplikasi ini,
bukan sekadar pajangan. Penjelasannya ditulis supaya bisa dipakai langsung
saat presentasi video: tiap bagian menjelaskan **pengertiannya**, **letaknya
di project ini**, dan **contoh nyatanya**.

> Catatan: materi MVC dari daftar tugas tercermin pada struktur folder project
> ini — Model di `app/Models`, View di `resources/views`, dan Controller di
> `app/Http/Controllers`. Materi "Static, Final & Trait" dari daftar tugas
> dibahas pada bagian 9 (Static dan Final) dan 10 (Trait).

### Pemetaan Implementasi 14 Materi PBO

| No. | Materi PBO | Class | Letak File |
| --- | --- | --- | --- |
| 1 | Class & Object | `Posko`, `Relawan`, `Keahlian`, `Bantuan`, `Distribusi`, `User` | `app/Models/*.php` |
| 2 | Encapsulation | `ReliefResource` | `app/Domain/ReliefResource.php` |
| 3 | Inheritance | `MedicalAid`, `FoodSupply`, `LogistikAid` extends `ReliefResource` | `app/Domain/MedicalAid.php`, `app/Domain/FoodSupply.php`, `app/Domain/LogistikAid.php` |
| 4 | Polymorphism | `hitungKebutuhan()` di `MedicalAid`, `FoodSupply`, `LogistikAid` | `app/Domain/MedicalAid.php`, `app/Domain/FoodSupply.php`, `app/Domain/LogistikAid.php` |
| 5 | Abstract Class | `abstract class ReliefResource` | `app/Domain/ReliefResource.php` |
| 6 | Interface | `DispatchableInterface` | `app/Domain/DispatchableInterface.php` |
| 7 | Constructor | `ReliefResource::__construct()`; `DistribusiController::__construct()` | `app/Domain/ReliefResource.php`; `app/Http/Controllers/DistribusiController.php` |
| 8 | Destructor | `ActivityLogger::__destruct()` | `app/Domain/ActivityLogger.php` |
| 9 | Namespace | `App\Domain`, `App\Models`, `App\Services`, `App\Http\Controllers` | Seluruh file di `app/` |
| 10 | Static, Final, & Trait | `Statistik` (static); `final class KodeDistribusi`; `LogsActivity` (trait) | `app/Domain/Statistik.php`; `app/Domain/KodeDistribusi.php`; `app/Domain/LogsActivity.php` |
| 11 | Exception Handling | `StokTidakCukupException`; `DistribusiService::buatDistribusi()` (throw); `DistribusiController::store()` (try/catch) | `app/Domain/StokTidakCukupException.php`; `app/Services/DistribusiService.php`; `app/Http/Controllers/DistribusiController.php` |
| 12 | Relasi Objek & Database | `Relawan::keahlian()` (BelongsToMany); `Distribusi::posko()`, `bantuan()`, `relawan()` (BelongsTo) | `app/Models/Relawan.php`; `app/Models/Distribusi.php`; `app/Models/Posko.php`; `app/Models/Bantuan.php`; tabel pivot `relawan_keahlian` |
| 13 | MVC & Service Layer | Model `app/Models`, View `resources/views`, Controller `app/Http/Controllers`; `DistribusiService`; DI: `DistribusiController` menerima `DistribusiService` | `app/Models/`; `resources/views/`; `app/Http/Controllers/`; `app/Services/DistribusiService.php`; `routes/web.php` |
| 14 | Testing & Publikasi | `PboSmokeTest` (4 test lolos); commit GitHub bertahap; deploy Railway | `tests/Feature/PboSmokeTest.php`; repo GitHub; Railway |

### 1. Class & Object

**Pengertian:** *Class* adalah cetakan (blueprint) yang mendefinisikan data
(properti) dan perilaku (method) dari sesuatu. *Object* adalah hasil nyata
dari cetakan itu — satu buah data konkret yang dibuat dari class tersebut.
Satu class bisa menghasilkan banyak object, masing-masing dengan nilai
properti yang berbeda.

**Di project ini:** setiap hal yang dikelola aplikasi punya class-nya sendiri
di `app/Models/`: `Posko`, `Relawan`, `Keahlian`, `Bantuan`, `Distribusi`,
dan `User`. Masing-masing mewarisi `Model` dari Eloquent (Laravel), sehingga
otomatis bisa menyimpan dan membaca data dari tabel database.

**Contoh:** membuat satu posko baru berarti membuat satu object dari class
`Posko`:

```php
$posko = Posko::create([
    'nama'          => 'Posko Banjir Sidoharjo',
    'wilayah'       => 'Pringsewu',
    'jenis_bencana' => 'banjir',
    'status'        => 'aktif',
]);
```

`$posko` adalah object; `nama`, `wilayah`, dan `status` adalah propertinya.

### 2. Enkapsulasi (Encapsulation)

**Pengertian:** Enkapsulasi adalah menyembunyikan data internal sebuah object
agar tidak bisa diubah sembarangan dari luar. Data hanya boleh diakses dan
diubah lewat method yang sudah disiapkan (biasanya disebut getter dan setter),
dan method itu boleh menolak nilai yang tidak valid. Tujuannya supaya data
tetap konsisten dan tidak rusak karena diubah dari tempat yang tidak
seharusnya.

**Di project ini:** contoh paling jelas ada di `app/Domain/ReliefResource.php`.
Properti stok dideklarasikan `protected int $stok`, sehingga kode di luar class
tidak bisa menulis `$resource->stok = -50` secara langsung. Satu-satunya jalan
adalah lewat method `setStok()` dan `kurangiStok()`, yang keduanya memvalidasi
dulu:

```php
public function setStok(int $stok): void
{
    if ($stok < 0) {
        throw new InvalidArgumentException('Stok tidak boleh negatif.');
    }
    $this->stok = $stok;
}
```

Method `kurangiStok()` juga menolak jumlah yang kurang dari 1 dan melempar
`StokTidakCukupException` kalau jumlah yang diminta melebihi stok. Dengan
begini, stok bantuan dijamin tidak pernah negatif, dari mana pun kode yang
memanggilnya. Contoh lain yang lebih ringan: model `Bantuan`
(`app/Models/Bantuan.php`) memakai properti `protected $table = 'bantuan'`
dan menyediakan method `isStokMenipis()` untuk mengecek stok, alih-alih
membiarkan kode lain membandingkan angka stok secara manual.

### 3. Inheritance — Pewarisan

**Pengertian:** Inheritance adalah mekanisme ketika sebuah class anak (*child
class*) mewarisi semua properti dan method dari class induk (*parent class*),
lalu menambahkan atau mengubah sebagian perilakunya. Kode yang sama tidak
perlu ditulis berulang kali di setiap class anak.

**Di project ini:** `ReliefResource` (`app/Domain/ReliefResource.php`) adalah
class induk untuk semua jenis bantuan. Tiga class anak mewarisinya:

- `MedicalAid` — bantuan medis (`app/Domain/MedicalAid.php`)
- `FoodSupply` — bantuan makanan (`app/Domain/FoodSupply.php`)
- `LogistikAid` — bantuan logistik (`app/Domain/LogistikAid.php`)

```php
class MedicalAid extends ReliefResource implements DispatchableInterface
```

Ketiga anak ini otomatis mendapat properti `$nama`, `$satuan`, `$stok`, dan
method `getStok()`, `setStok()`, `kurangiStok()`, serta `butuhRestock()` dari
induknya, tanpa menulis ulang satu baris pun. Yang ditulis di masing-masing
anak hanyalah hal yang berbeda antar jenis bantuan (lihat bagian 4).

### 4. Polimorfisme (Polymorphism)

**Pengertian:** Polimorfisme berarti method yang sama bisa berperilaku berbeda
tergantung object yang menjalankannya. Kode pemanggil tidak perlu tahu object
itu class apa — cukup memanggil method yang sama, dan masing-masing class
menjawab dengan caranya sendiri. Ini dicapai dengan cara class anak
meng-override (menulis ulang) method dari induknya.

**Di project ini:** method `hitungKebutuhan(int $jumlahOrang)` dideklarasikan
di `ReliefResource`, lalu di-override oleh ketiga anaknya dengan rumus yang
berbeda:

| Class | Rumus | `hitungKebutuhan(10)` |
| ----- | ----- | --------------------- |
| `MedicalAid` | 2 paket obat per orang | 20 |
| `FoodSupply` | 3 porsi per orang | 30 |
| `LogistikAid` | 1 paket per orang | 10 |

Method `getJenis()` dan `getPrioritas()` juga di-override dengan nilai yang
berbeda (`medis`/`tinggi`, `makanan`/`sedang`, `logistik`/`rendah`). Yang
membuat ini berguna: `ResourceResolver::kebutuhanUntuk()` dan
`DistribusiService` hanya bekerja dengan tipe `ReliefResource` — mereka tidak
perlu `if` untuk membedakan medis/makanan/logistik, karena memanggil
`hitungKebutuhan()` pada object apa pun sudah menghasilkan jawaban yang benar
untuk jenisnya. Inilah inti polimorfisme: satu panggilan, banyak perilaku.

### 5. Abstract Class

**Pengertian:** *Abstract class* adalah class yang tidak bisa dibuat objectnya
secara langsung (`new ReliefResource(...)` akan error). Fungsinya adalah
menjadi kerangka bersama bagi class-class anak: ia boleh berisi method yang
sudah jadi (dipakai bersama), dan boleh juga mendeklarasikan method *abstrak*
— method yang hanya ditulis namanya saja, tanpa isi. Setiap class anak WAJIB
mengimplementasikan semua method abstrak itu, kalau tidak, PHP akan menolak
class anak tersebut.

**Di project ini:** `ReliefResource` dideklarasikan `abstract class
ReliefResource`. Dua method abstraknya adalah `hitungKebutuhan()` dan
`getJenis()` — induknya sengaja tidak memberi isi, karena rumus kebutuhan dan
nama jenis memang berbeda untuk tiap jenis bantuan. Selain itu, class ini juga
menyediakan method yang sudah jadi dan dipakai bersama oleh semua anak:
`getStok()`, `setStok()`, `kurangiStok()`, dan `butuhRestock()`.

### 6. Interface

**Pengertian:** *Interface* adalah kontrak: ia hanya mendeklarasikan nama
method beserta tipe kembalian yang harus ada, tanpa memberi isi sama sekali.
Class mana pun yang menyatakan `implements` sebuah interface WAJIB menyediakan
semua method yang dideklarasikan di interface itu. Bedanya dengan abstract
class: interface tidak membawa properti maupun method yang sudah jadi — ia
hanya menetapkan "kemampuan apa yang harus dimiliki". Satu class boleh
mengimplementasikan banyak interface, tetapi hanya boleh mewarisi satu class
induk.

**Di project ini:** `DispatchableInterface`
(`app/Domain/DispatchableInterface.php`) mendeklarasikan dua method:

```php
interface DispatchableInterface
{
    public function canDispatch(): bool;   // apakah stok masih bisa dikirim?
    public function getPrioritas(): string; // 'tinggi', 'sedang', atau 'rendah'
}
```

Ketiga class bantuan (`MedicalAid`, `FoodSupply`, `LogistikAid`) semuanya
mengimplementasikannya. Berkat interface ini, `DistribusiService` bisa
memanggil `$resource->canDispatch()` pada bantuan jenis apa pun dengan
jaminan method itu pasti ada — inilah yang dipakai untuk mengecek apakah
suatu bantuan boleh dikirim ke posko sebelum stok dikurangi.

### 7. Konstruktor (Constructor)

**Pengertian:** Konstruktor adalah method khusus `__construct()` yang otomatis
dijalankan PHP tepat saat sebuah object dibuat dengan `new`. Tugasnya adalah
mengisi keadaan awal object — memberi nilai pada properti-propertinya — supaya
object langsung berada dalam keadaan yang valid sejak pertama kali dipakai.

**Di project ini:** `ReliefResource::__construct(string $nama, string $satuan,
int $stok, int $stokMinimum = 0)` mengisi keempat properti object sekaligus,
dan memvalidasi stok lewat `setStok()` sehingga object tidak mungkin lahir
dengan stok negatif:

```php
$obat = new MedicalAid('Obat-obatan', 'paket', 100, 10);
// $obat langsung punya nama, satuan, stok 100, dan stok minimum 10.
```

Contoh konstruktor lain: `DistribusiController::__construct(protected
DistribusiService $service)` — konstruktor ini menerima service yang
dibutuhkan controller (lihat juga bagian 13, Dependency Injection).

### 8. Destruktor (Destructor)

**Pengertian:** Destruktor adalah method khusus `__destruct()` yang otomatis
dijalankan PHP tepat saat sebuah object dihancurkan — misalnya saat variabel
yang menampungnya sudah tidak dipakai lagi atau fungsi yang membuatnya selesai
dijalankan. Destruktor dipakai untuk pekerjaan penutup: menutup koneksi,
menyimpan data yang masih tertahan, atau menulis log terakhir.

**Di project ini:** `ActivityLogger` (`app/Domain/ActivityLogger.php`)
menampung pesan aktivitas di dalam buffer (array `$buffer`) lewat method
`tulis()`, dan baru menulis semuanya ke log Laravel di dalam `__destruct()`:

```php
public function __destruct()
{
    foreach ($this->buffer as $item) {
        Log::info('[aktivitas] ' . $item['waktu'] . ' - ' . $item['pesan']);
    }
}
```

Keuntungannya: pemanggil tidak perlu ingat memanggil method penutup secara
manual. Di `DistribusiService::buatDistribusi()`, logger dibuat, diisi satu
pesan, lalu ketika fungsi selesai dan object logger dihancurkan, pesannya
tetap tertulis ke log. Tanpa destruktor, pesan itu berisiko hilang kalau
pemanggil lupa mem-flush.

### 9. Method & Properti Static, dan Final Class

**Pengertian:** Method atau properti *static* adalah milik class itu sendiri,
bukan milik object. Method static dipanggil lewat nama class
(`NamaClass::namaMethod()`) tanpa perlu membuat object dulu dengan `new`.
Cocok untuk fungsi bantuan (helper) yang tidak bergantung pada keadaan satu
object tertentu. Sedangkan keyword `final` pada class berarti class tersebut
**tidak boleh diwarisi** oleh class lain — isinya sudah final dan tidak
dirancang untuk diubah lewat pewarisan.

**Di project ini:** `Statistik` (`app/Domain/Statistik.php`) hanya berisi
method static, karena fungsinya sekadar menghitung angka ringkasan dari
database: `Statistik::totalRelawan()`, `Statistik::totalPoskoAktif()`,
`Statistik::totalStokBantuan()`, `Statistik::totalDistribusi()`, dan
`Statistik::distribusiPerWilayah()`. Method-method ini dipanggil langsung
oleh `DashboardController` tanpa membuat object `Statistik`. Contoh static
lain: `ResourceResolver::dariBantuan()` dan `ResourceResolver::kebutuhanUntuk()`,
serta `KodeDistribusi::generate()`.

Contoh `final`: `KodeDistribusi` (`app/Domain/KodeDistribusi.php`)
dideklarasikan `final class KodeDistribusi` — tidak ada class lain yang boleh
menurunkan atau mengubah cara pembuatan kode distribusi. Satu-satunya methodnya
adalah `generate()` yang static dan menghasilkan kode unik dengan format
`DIST-YYYYMMDD-XXXX`, misalnya `DIST-20261207-5QWO`.

### 10. Trait

**Pengertian:** *Trait* adalah kumpulan method yang bisa "ditempelkan" ke
banyak class dengan kata kunci `use`. Trait menyelesaikan masalah PHP yang
hanya memperbolehkan satu class induk (single inheritance): kalau suatu
kemampuan dibutuhkan oleh banyak class yang tidak berhubungan, kemampuan itu
ditaruh di trait, lalu tiap class tinggal memakainya — tanpa harus mewarisi
class yang sama.

**Di project ini:** `LogsActivity` (`app/Domain/LogsActivity.php`) adalah
trait berisi satu method, `catatAktivitas(string $aksi, string $detail = '')`,
yang menulis aktivitas ke log Laravel. Semua controller memakainya dengan
satu baris:

```php
class DistribusiController extends Controller
{
    use LogsActivity;
    // ...
    $this->catatAktivitas('Buat Distribusi', 'Distribusi DIST-20261207-5QWO dibuat.');
}
```

Tanpa trait, method pencatatan yang sama harus ditulis ulang di setiap
controller — atau dipaksakan lewat pewarisan yang tidak masuk akal, karena
controller-controller itu sudah mewarisi `Controller` dan tidak berhubungan
satu sama lain.

### 11. Exception Handling (Penanganan Exception)

**Pengertian:** *Exception* adalah object yang dilempar (`throw`) ketika
terjadi keadaan yang tidak bisa dilanjutkan secara normal — misalnya stok
tidak cukup. Kode yang berisiko gagal dibungkus di blok `try`; kalau exception
dilempar di dalam `try`, eksekusi langsung lompat ke blok `catch` yang
menangkap jenis exception tersebut, sehingga aplikasi bisa merespons dengan
cara yang sopan (menampilkan pesan error) alih-alih berhenti mendadak.
Exception juga bisa dibuat sendiri dengan class turunan dari `Exception`
untuk jenis kesalahan yang spesifik.

**Di project ini:** ada exception khusus, `StokTidakCukupException`
(`app/Domain/StokTidakCukupException.php`), yang mewarisi `Exception`.
Alurnya ada dua lapis:

1. **Yang melempar:** `DistribusiService::buatDistribusi()` mengecek stok
   lewat `ResourceResolver` dan melempar exception ini kalau stok kurang,
   lengkap dengan pesan yang jelas: `"Stok Beras tidak cukup (tersedia 400,
   diminta 99999)."`. Karena seluruh proses berada di dalam
   `DB::transaction()`, exception yang dilempar juga otomatis membatalkan
   (rollback) semua perubahan database di transaksi itu — stok tetap utuh.
2. **Yang menangkap:** `DistribusiController::store()` dan `update()`
   membungkus pemanggilan service di dalam `try/catch`:

```php
try {
    $distribusi = $this->service->buatDistribusi($validated);
} catch (StokTidakCukupException $e) {
    return back()->withInput()->withErrors(['jumlah' => $e->getMessage()]);
}
```

Pengguna pun kembali ke formulir dengan pesan error tepat di kolom jumlah,
bukan halaman error. Contoh exception kedua: `InvalidArgumentException` yang
dilempar `setStok()` dan `kurangiStok()` kalau diberi nilai negatif atau nol
(lihat bagian 2).

### 12. Namespace

**Pengertian:** *Namespace* adalah cara mengelompokkan class ke dalam
ruang nama supaya nama class tidak bertabrakan. Dua class boleh bernama sama
asal berada di namespace yang berbeda. Di PHP, namespace ditulis di baris
pertama file dengan `namespace Nama\Sub;`, dan nama lengkap (fully qualified)
sebuah class adalah namespace + nama class. Laravel memakai standar PSR-4:
namespace dipetakan langsung ke folder, sehingga autoloader tahu file mana
yang harus dibuka untuk sebuah class.

**Di project ini:** setiap class berada di namespace sesuai foldernya:

| Namespace | Isi |
| --------- | --- |
| `App\Models` | Model Eloquent (`Posko`, `Relawan`, `Bantuan`, ...) |
| `App\Domain` | Logika domain PBO (`ReliefResource`, `Statistik`, ...) |
| `App\Services` | Service (`DistribusiService`) |
| `App\Http\Controllers` | Controller |

Contoh pemakaian: file `Statistik.php` diawali `namespace App\Domain;`,
sehingga nama lengkapnya adalah `App\Domain\Statistik` — dan controller yang
membutuhkannya menulis `use App\Domain\Statistik;` di atas file. Tanpa
namespace, semua class di atas akan berebut nama di satu ruang global dan
cepat bertabrakan.

### 13. Dependency Injection

**Pengertian:** *Dependency Injection* (DI) adalah pola ketika sebuah class
TIDAK membuat sendiri object-object yang dibutuhkannya (dengan `new` di dalam
method), melainkan menerima object tersebut dari luar — biasanya lewat
parameter konstruktor. Yang menyediakan object itu adalah *service container*
milik framework (di Laravel, container otomatis membuatkan dan menyuntikkan
dependency saat controller dibuat). Keuntungannya: class menjadi lebih mudah
diuji (dependency bisa diganti object tiruan saat testing) dan tidak terikat
pada cara membuat dependency-nya.

**Di project ini:** `DistribusiController` tidak pernah menulis
`new DistribusiService()` sendiri. Service itu disuntikkan lewat konstruktor:

```php
public function __construct(protected DistribusiService $service)
{
}
```

Saat Laravel membuat controller ini, container otomatis membuatkan
`DistribusiService` dan memberikannya ke konstruktor. Setelah itu, semua
method controller tinggal memakai `$this->service->buatDistribusi(...)` dan
`$this->service->ubahDistribusi(...)`. Controller fokus pada urusan HTTP
(validasi, redirect, pesan sukses), sedangkan seluruh logika stok dan
transaksi tinggal di dalam service — pemisahan tanggung jawab yang rapi.

### 14. Relasi Antar Class

**Pengertian:** Relasi antar class adalah hubungan antara satu class dengan
class lain yang mencerminkan hubungan antar data di dunia nyata — misalnya
satu relawan bisa punya banyak keahlian, dan satu keahlian bisa dimiliki
banyak relawan. Di Laravel, relasi ini ditulis sebagai method di model
Eloquent (`hasMany`, `belongsTo`, `belongsToMany`), dan Laravel menerjemahkannya
menjadi query ke tabel yang berelasi, termasuk lewat tabel pivot untuk relasi
many-to-many.

**Di project ini:** relasi-relasi utama adalah:

| Relasi | Method | Arti |
| ------ | ------ | ---- |
| Relawan ↔ Keahlian | `Relawan::keahlian()` — `belongsToMany(Keahlian::class, 'relawan_keahlian')` | Satu relawan punya banyak keahlian; satu keahlian dimiliki banyak relawan (lewat tabel pivot `relawan_keahlian`) |
| Relawan → Distribusi | `Relawan::distribusi()` — `hasMany` | Satu relawan bisa melakukan banyak distribusi |
| Posko → Distribusi | `Posko::distribusi()` — `hasMany` | Satu posko menerima banyak distribusi |
| Bantuan → Distribusi | `Bantuan::distribusi()` — `hasMany` | Satu jenis bantuan dipakai di banyak distribusi |
| Distribusi → Posko / Bantuan / Relawan | `Distribusi::posko()`, `bantuan()`, `relawan()` — `belongsTo` | Satu distribusi selalu mengarah ke satu posko, satu bantuan, dan satu relawan |

Relasi ini dipakai nyata di kode: `DistribusiController::index()` memuat
`Distribusi::with(['posko', 'bantuan', 'relawan'])` — sekali query untuk
mengambil distribusi beserta posko, bantuan, dan relawannya (ini disebut
*eager loading*, supaya tidak terjadi query berulang untuk tiap baris). Di
luar model, ada juga relasi antar class domain: `ResourceResolver` mengubah
satu record `Bantuan` dari database menjadi object domain yang tepat
(`MedicalAid`, `FoodSupply`, atau `LogistikAid`) berdasarkan kategorinya.

## Video Penjelasan

Tautan video YouTube: https://www.youtube.com/watch?v=5j6JEpSKdW0

## Screenshot Aplikasi

### Dashboard

![Dashboard](docs/screenshots/dashboard.png)

### Data Relawan

![Data Relawan](docs/screenshots/relawan.png)

### Distribusi

![Distribusi](docs/screenshots/distribusi.png)

## Menjalankan Test

```bash
php artisan test --filter=PboSmokeTest
```

Test memeriksa semua halaman utama bisa diakses admin (status 200) dan transaksi
distribusi mengurangi stok dengan benar serta menolak jumlah melebihi stok.
