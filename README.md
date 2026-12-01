# Lab10Web — Praktikum 10: PHP OOP dan Framework Modular

| | |
|---|---|
| **Nama** | Sairin bin Rubad |
| **NIM** | 312510134 |
| **Mata Kuliah** | Pemrograman Web |
| **Praktikum** | 10 — Class, Object, Class Library (Form & Database), dan Routing Modular |

---

## 1. Deskripsi Project

Project ini berisi seluruh hasil Praktikum 10, mulai dari pengenalan *class* dan *object* PHP, pembuatan *class library* (`Form` dan `Database`), integrasi keduanya, hingga kerangka aplikasi **modular** dengan *front controller*, *routing whitelist*, halaman 404, dan *URL rewrite* melalui `.htaccess`.

Tugas integrasi utama diwujudkan sebagai aplikasi **CRUD Artikel dan Kategori** yang memakai class `Form` untuk membangun form dan class `Database` untuk seluruh operasi data (semua memakai *prepared statement*).

Fitur utama:

- Class `Form` dinamis: `text`, `password`, `textarea`, `select`, `radio`, `checkbox`, `date`, `email`, atribut `required`, nilai *default*, pengisian ulang nilai, dan pesan kesalahan per field.
- Class `Database` (MySQLi) dengan *prepared statement*, whitelist tabel/kolom, dan penanganan error tanpa membocorkan detail koneksi.
- Struktur modular: `class/`, `module/`, `template/`, `assets/`, `config.php`.
- Front controller `index.php` dengan routing berbasis `PATH_INFO` dan **whitelist route**.
- Validasi server-side, *escaping* output (`htmlspecialchars`), dan *flash message* setelah aksi CRUD.

## 2. Kebutuhan Perangkat

- PHP 7.4 atau lebih baru (disarankan PHP 8.x) dengan ekstensi `mysqli`, `mysqlnd`, dan `mbstring`
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All` (XAMPP / Laragon)
- MySQL / MariaDB
- Browser dan Visual Studio Code

## 3. Instalasi

1. Salin folder `lab10_php_oop` ke *docroot* web server (`C:\xampp\htdocs\` pada XAMPP).
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buat database dan tabel dengan mengimpor `lab10_php_oop/database.sql` melalui phpMyAdmin (tab **SQL** / **Import**).
4. Sesuaikan `lab10_php_oop/config.php` bila perlu (lihat bagian 4).
5. Buka `http://localhost/lab10_php_oop/` di browser.

## 4. Konfigurasi Database

File `lab10_php_oop/config.php`:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop",
    "base_url" => "/lab10_php_oop"   // nama folder project di docroot
];
```

- Nama database: `latihan_oop`; tabel: `users`, `kategori`, `artikel` (relasi `artikel.kategori_id → kategori.id`, `ON DELETE SET NULL`).
- Jika folder project diberi nama lain, ubah `base_url` di `config.php` **dan** `RewriteBase` di `.htaccess`.
- `.htaccess` memblokir akses langsung ke `config.php` dan `database.sql`, sedangkan folder `class/`, `module/`, dan `template/` memiliki `.htaccess` sendiri (`Require all denied`).

## 5. Struktur Folder

```
Lab10Web/
├── README.md
├── screenshots/                  # gambar untuk laporan
└── lab10_php_oop/
    ├── .htaccess                 # URL rewrite + proteksi berkas sensitif
    ├── config.php                # konfigurasi koneksi database
    ├── database.sql              # skema + data contoh
    ├── index.php                 # front controller / router
    ├── assets/style.css
    ├── class/
    │   ├── Form.php              # class library Form
    │   └── Database.php          # class library Database
    ├── module/
    │   ├── artikel/              # index, tambah, ubah, hapus, _form
    │   └── kategori/             # index, tambah, ubah, hapus, _form
    ├── template/                 # header, sidebar, footer
    ├── mobil.php                 # praktik class Mobil
    ├── latihan1_mahasiswa.php    # Latihan 1
    ├── form_input.php            # penggunaan class Form
    ├── latihan2_form.php         # Latihan 2 (+ latihan2_terima.php)
    ├── test_koneksi.php          # uji koneksi database
    ├── latihan3_database.php     # Latihan 3
    ├── form_user.php             # integrasi Form + Database
    └── produk.php                # Latihan pengayaan A
```

## 6. Daftar Route

| URL | Berkas yang dimuat | Keterangan |
|---|---|---|
| `/lab10_php_oop/` | `module/artikel/index.php` | Halaman awal (default) |
| `/lab10_php_oop/artikel/index` | `module/artikel/index.php` | Daftar artikel |
| `/lab10_php_oop/artikel/tambah` | `module/artikel/tambah.php` | Form tambah artikel |
| `/lab10_php_oop/artikel/ubah?id=N` | `module/artikel/ubah.php` | Form ubah artikel |
| `/lab10_php_oop/artikel/hapus` | `module/artikel/hapus.php` | Hapus artikel (hanya POST) |
| `/lab10_php_oop/kategori/index` | `module/kategori/index.php` | Daftar kategori |
| `/lab10_php_oop/kategori/tambah` | `module/kategori/tambah.php` | Form tambah kategori |
| `/lab10_php_oop/kategori/ubah?id=N` | `module/kategori/ubah.php` | Form ubah kategori |
| `/lab10_php_oop/kategori/hapus` | `module/kategori/hapus.php` | Hapus kategori (hanya POST) |
| URL lain | — | Menampilkan **404** |

## 7. Langkah Pengujian

1. Impor `database.sql`, lalu buka `http://localhost/lab10_php_oop/test_koneksi.php` → harus tampil *"Koneksi database berhasil."*
2. Buka `mobil.php`, `latihan1_mahasiswa.php`, `form_input.php`, `latihan2_form.php`, `latihan3_database.php`, `form_user.php`, dan `produk.php`.
3. Buka `/artikel/index`, `/artikel/tambah`, dan `/kategori/index`; pastikan navigasi sidebar berfungsi.
4. **Create**: tambah artikel valid → muncul pesan berhasil dan data tampil di daftar.
5. **Validasi**: kosongkan/isi terlalu pendek field isi → form tampil lagi dengan pesan kesalahan **tanpa menghilangkan data input**.
6. **Read**: periksa kolom kategori, status, tag, dan tanggal pada daftar.
7. **Update**: klik *Ubah* → form terisi data lama → simpan → data berubah.
8. **Delete**: klik *Hapus* → konfirmasi → data hilang dari daftar.
9. Uji input berisi tanda kutip dan karakter khusus (`"OOP" & 'Prepared Statement'`) → tersimpan dan tampil utuh.
10. Uji `/lab10_php_oop/admin/rahasia` dan `/artikel/ubah?id=999` → menampilkan **404**.

---

# Hasil Praktikum

## A. Class dan Object (Class Mobil)

Class `Mobil` memiliki tiga *property* `private` (`warna`, `merk`, `harga`), *constructor* dengan nilai *default*, serta method `gantiWarna()` dan `tampilkanInfo()`.

![Kode class Mobil](screenshots/01_class_mobil_kode.png)

Hasil: `$mobilA` dan `$mobilB` adalah dua object berbeda; mengubah warna `$mobilA` tidak mengubah `$mobilB`.

![Output class Mobil](screenshots/02_class_mobil_output.png)

### Latihan 1 — Class Mahasiswa

Class `Mahasiswa` (property `nim`, `nama`, `programStudi`; constructor; `tampilkanData()`; `ubahProgramStudi()`).

![Kode Latihan 1](screenshots/03_latihan1_kode.png)

Tiga object dibuat, lalu `ubahProgramStudi()` hanya dipanggil pada object kedua. Hanya object kedua yang berubah, membuktikan setiap object independen.

![Output Latihan 1](screenshots/04_latihan1_output.png)

## B. Class Library Form

Class `Form` (`class/Form.php`) menyimpan daftar field lewat `addField()` dan menampilkannya lewat `displayForm()`. Selain tipe dasar, ditambahkan `date` dan `email`, atribut `required`, nilai *default*, `setValues()` untuk mengisi ulang data, dan `setErrors()` untuk pesan kesalahan. Semua nilai di-*escape* dengan `htmlspecialchars`.

![Form.php bagian 1](screenshots/05_class_form_kode_1.png)
![Form.php bagian 2](screenshots/05_class_form_kode_2.png)
![Form.php bagian 3](screenshots/05_class_form_kode_3.png)

### Penggunaan class Form

File `form_input.php` memuat class dengan `require_once __DIR__ . '/class/Form.php'`, membuat object `Form`, menambahkan field (text, password, radio, select, checkbox, textarea), lalu memanggil `displayForm()`.

![Kode penggunaan Form](screenshots/06_form_penggunaan_kode.png)

![Output penggunaan Form](screenshots/07_form_penggunaan_output.png)

### Latihan 2 — Pengembangan Form

Ditambahkan field **tanggal lahir** (`date`), atribut **required**, serta **nilai default** untuk radio, select, dan textarea. Data dikirim ke `latihan2_terima.php` yang menampilkannya kembali dengan *escaping* HTML (termasuk checkbox yang mengirim beberapa nilai).

![Kode Latihan 2](screenshots/08_latihan2_kode.png)

![Form Latihan 2](screenshots/09_latihan2_form.png)

![Hasil Latihan 2](screenshots/10_latihan2_hasil.png)

## C. Class Database dan Konfigurasi Koneksi

Konfigurasi dipisahkan ke `config.php` agar class `Database` tidak berisi kredensial dan mudah disesuaikan.

![config.php](screenshots/11_config_kode.png)

Class `Database` menggunakan MySQLi dengan **prepared statement** pada semua operasi yang menerima input (`insertUser`, `deleteUser`, `insert`, `update`, `delete`, `find`, `exists`). Nama tabel dan kolom dibatasi oleh *whitelist* karena *identifier* tidak dapat berupa parameter prepared statement. Kegagalan koneksi dicatat dengan `error_log()` dan hanya menampilkan pesan umum ke pengguna.

![Database.php bagian 1](screenshots/12_class_database_kode_1.png)
![Database.php bagian 2](screenshots/12_class_database_kode_2.png)
![Database.php bagian 3](screenshots/12_class_database_kode_3.png)

Skema database (`database.sql`):

![database.sql](screenshots/13_database_sql.png)

### Uji koneksi

![Kode uji koneksi](screenshots/14_koneksi_kode.png)

![Koneksi berhasil](screenshots/15_koneksi_berhasil.png)

### Latihan 3 — Class Database

Halaman `latihan3_database.php` menguji koneksi, menampilkan seluruh user (`getAllUsers`), menambah user (`insertUser`), dan menghapus user (`deleteUser`), lengkap dengan pesan berhasil/gagal.

![Kode Latihan 3 bagian 1](screenshots/16_latihan3_kode_1.png)
![Kode Latihan 3 bagian 2](screenshots/16_latihan3_kode_2.png)

Pesan **berhasil**:

![Latihan 3 berhasil](screenshots/17_latihan3_output.png)

Pesan **gagal** (email duplikat karena kolom `email` bersifat `UNIQUE`):

![Latihan 3 gagal](screenshots/18_latihan3_gagal.png)

**Mengapa input tidak boleh langsung digabungkan ke string SQL?** Karena input pengguna dapat berisi karakter SQL (misalnya `' OR '1'='1`) yang mengubah makna query sehingga terjadi *SQL injection*. Pada prepared statement, struktur query dikirim lebih dulu dan data dikirim terpisah sebagai parameter, sehingga data selalu diperlakukan sebagai nilai, bukan perintah SQL.

## D. Integrasi Class Form dan Database

`form_user.php`: `Form` bertugas membuat elemen input, `Database` bertugas menyimpan data, dan pemrosesan POST (validasi `trim`, `filter_var` email, penanganan `try/catch`) dilakukan pada halaman aplikasi.

![Kode integrasi](screenshots/19_integrasi_kode.png)

![Integrasi berhasil](screenshots/20_integrasi_output.png)

![Integrasi validasi gagal](screenshots/21_integrasi_validasi.png)

## E. Kerangka Aplikasi Modular

### Struktur direktori

![Struktur direktori](screenshots/22_struktur_direktori.png)

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Gerbang utama (front controller) dan pengelola routing |
| `config.php` | Konfigurasi koneksi database dan `base_url` |
| `class/` | Class library yang digunakan kembali (`Form`, `Database`) |
| `module/` | Halaman/fitur yang dikelompokkan per modul (`artikel`, `kategori`) |
| `template/` | Komponen layout bersama (header, sidebar, footer) |
| `.htaccess` | Aturan URL rewrite pada Apache |

### Template

![Template header, sidebar, footer](screenshots/23_template_kode.png)

### Routing dan URL Rewrite

`.htaccess` meneruskan semua URL yang bukan berkas/direktori nyata ke `index.php/$1`, sehingga URL cukup `/lab10_php_oop/artikel/tambah`.

![.htaccess](screenshots/24_htaccess_kode.png)

`index.php` membaca `PATH_INFO`, memecahnya menjadi segmen modul dan halaman, lalu mencocokkannya dengan **whitelist route**. Route yang tidak terdaftar menghasilkan HTTP 404.

![Router bagian 1](screenshots/25_router_kode_1.png)
![Router bagian 2](screenshots/25_router_kode_2.png)

### Pengujian routing

`/artikel/index` — daftar artikel tampil:

![Route artikel/index](screenshots/32_route_artikel_index.png)

`/artikel/tambah` — form tampil:

![Route artikel/tambah](screenshots/33_route_artikel_tambah.png)

`/artikel/ubah?id=1` — form ubah terisi data lama:

![Route artikel/ubah](screenshots/36_route_artikel_ubah.png)

`/admin/rahasia` — route tidak terdaftar menghasilkan **404**:

![404 admin/rahasia](screenshots/39_routing_404_admin_rahasia.png)

`/artikel/ubah?id=999` — data tidak ditemukan menghasilkan **404**:

![404 ubah id salah](screenshots/40_routing_404_ubah_id_salah.png)

## F. Tugas Integrasi Utama — CRUD Artikel dan Kategori

Aplikasi CRUD dipindahkan ke struktur modular. Form dibangun dengan class `Form`, operasi data memakai class `Database`, halaman dikelompokkan per module, dan layout memakai template bersama.

Kode module artikel:

![module artikel index](screenshots/26_modul_artikel_index_kode.png)
![module artikel _form bagian 1](screenshots/27_modul_artikel_form_kode_1.png)
![module artikel _form bagian 2](screenshots/27_modul_artikel_form_kode_2.png)
![module artikel tambah](screenshots/28_modul_artikel_tambah_kode.png)
![module artikel ubah](screenshots/29_modul_artikel_ubah_kode.png)
![module artikel hapus](screenshots/30_modul_artikel_hapus_kode.png)

### Hasil pengujian CRUD Artikel

**Create — validasi server-side**: form kembali dengan pesan kesalahan dan data input tidak hilang.

![Tambah validasi](screenshots/34_crud_tambah_validasi.png)

**Create — berhasil**: artikel baru dengan judul berisi tanda kutip dan karakter khusus (`Belajar "OOP" & 'Prepared Statement'`) tersimpan dan tampil utuh (diuji sekaligus sebagai pengujian prepared statement).

![Tambah berhasil](screenshots/35_crud_tambah_berhasil.png)

**Update**:

![Ubah berhasil](screenshots/37_crud_ubah_berhasil.png)

**Delete** (via POST dengan konfirmasi):

![Hapus berhasil](screenshots/38_crud_hapus_berhasil.png)

### Hasil pengujian CRUD Kategori (Pengayaan D)

Modul kategori memiliki halaman `index`, `tambah`, `ubah`, dan `hapus`, serta terdaftar pada whitelist route dan menu sidebar.

![module kategori index kode](screenshots/31_modul_kategori_index_kode.png)

![Kategori index](screenshots/41_route_kategori_index.png)

![Kategori tambah](screenshots/42_route_kategori_tambah.png)

Validasi nama kategori duplikat:

![Kategori duplikat](screenshots/43_crud_kategori_duplikat.png)

Kategori berhasil ditambahkan:

![Kategori berhasil](screenshots/44_crud_kategori_berhasil.png)

## G. Latihan Pengayaan

**A. Class Produk** — property `kode`, `nama`, `harga`, `stok` bersifat `private`; perubahan hanya lewat `ubahHarga()` dan `tambahStok()` (dengan validasi nilai).

![Kode produk](screenshots/45_produk_kode.png)
![Output produk](screenshots/46_produk_output.png)

**B. Form dinamis** — form artikel (judul, kategori, status, tag, isi) dengan validasi server-side dan data input yang dipertahankan saat terjadi kesalahan (lihat bagian F).

**C. Database** — operasi baca, insert, update, delete memakai prepared statement dan diuji dengan tanda kutip serta karakter khusus (lihat bagian F).

**D. Routing dan template** — modul kategori, menu sidebar kategori, whitelist route, dan 404 untuk route tidak valid (lihat bagian E dan F).

---

# Jawaban Pertanyaan Pemahaman

1. **Perbedaan class dan object.** Class adalah cetak biru yang mendefinisikan property dan method; object adalah *instance* nyata dari class yang dibuat dengan `new`. Contoh: `Mobil` adalah class, sedangkan `$mobilA = new Mobil()` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000)` adalah dua object dengan data berbeda.

2. **Fungsi constructor.** Constructor (`__construct()`) menginisialisasi property saat object dibuat. Method ini dijalankan otomatis tepat ketika `new NamaClass(...)` dipanggil.

3. **public, private, protected.** `public` dapat diakses dari mana saja; `private` hanya dari class yang mendeklarasikannya; `protected` dari class itu sendiri dan class turunannya.

4. **Fungsi `$this`.** `$this` adalah referensi ke object yang sedang menjalankan method, dipakai untuk mengakses property dan method milik object tersebut (mis. `$this->warna`).

5. **Mengapa file class tidak langsung menghasilkan halaman.** File class hanya berisi deklarasi (cetak biru) dan tidak mencetak output. Class baru bekerja setelah file dimuat (`require_once`) dan object dibuat serta method-nya dipanggil, sehingga satu class dapat dipakai ulang di banyak halaman.

6. **Alur penggunaan class Form.** (1) `require_once` file `Form.php`; (2) buat object `new Form($action, $submit)`; (3) tambahkan field dengan `addField()`; (4) opsional `setValues()` / `setErrors()`; (5) panggil `displayForm()` di tempat form akan ditampilkan.

7. **Tanggung jawab class Database.** Mengelola koneksi ke database dan menyediakan operasi data (baca, tambah, ubah, hapus) secara aman dan terpusat, sehingga halaman aplikasi tidak perlu menulis kode koneksi/SQL berulang.

8. **Mengapa konfigurasi dipisahkan dari class Database.** Agar class tetap generik dan dapat dipakai ulang; kredensial mudah diganti sesuai lingkungan (lokal/produksi) tanpa mengubah class, dan `config.php` mudah dikecualikan dari repository publik.

9. **Perbedaan module dan template.** *Module* berisi halaman/fitur (logika dan konten spesifik, mis. `module/artikel/`), sedangkan *template* berisi komponen layout yang dipakai bersama (header, sidebar, footer) untuk membungkus konten module.

10. **Fungsi `index.php` sebagai front controller.** Menjadi pintu masuk tunggal semua request: memuat class library, membaca path, memilih route, menyusun layout (header → module → footer), dan menangani 404. Dengan begitu logika umum terpusat di satu tempat.

11. **Bagaimana `.htaccess` meneruskan URL.** `RewriteEngine On` mengaktifkan rewrite; dua `RewriteCond` memastikan URL bukan berkas atau direktori yang benar-benar ada; `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` meneruskan path ke `index.php` sebagai `PATH_INFO` dan mempertahankan query string (`QSA`).

12. **Mengapa router perlu whitelist route.** Jika path file dibentuk langsung dari input URL, penyerang dapat memanggil file yang tidak direncanakan (mis. `../config`) atau membuka celah *local file inclusion*. Whitelist hanya mengizinkan route terdaftar dan sisanya menghasilkan 404.

13. **Risiko SQL injection dan peran prepared statement.** SQL injection terjadi ketika input pengguna disisipkan langsung ke query sehingga mengubah perintah SQL (mis. membaca, mengubah, atau menghapus data tanpa izin). Prepared statement mengirim struktur query dan data secara terpisah, sehingga input selalu diperlakukan sebagai nilai dan bukan bagian dari perintah SQL.

14. **Alur request browser hingga konten module tampil.** Browser meminta `/lab10_php_oop/artikel/tambah` → Apache menjalankan `.htaccess` dan menulis ulang ke `index.php/artikel/tambah` → `index.php` memuat class library, membaca `PATH_INFO`, dan mencocokkan route dengan whitelist → `template/header.php` dan `sidebar.php` dimuat → file module (`module/artikel/tambah.php`) dijalankan dan memakai `Form`/`Database` → `template/footer.php` dimuat → HTML dikirim ke browser sebagai response.

---

# Kendala dan Solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| URL `/artikel/tambah` menghasilkan *Not Found* dari Apache | `mod_rewrite` belum aktif atau `AllowOverride` bernilai `None` | Aktifkan `mod_rewrite` di `httpd.conf` dan ubah `AllowOverride All` untuk docroot, lalu restart Apache |
| Link dan CSS tidak tampil / route selalu 404 | `RewriteBase` dan `base_url` tidak sesuai nama folder project | Samakan `RewriteBase` di `.htaccess` dan `base_url` di `config.php` dengan nama folder |
| *Class not found* / *Cannot redeclare class* | Path salah atau file class dimuat berulang | Gunakan `require_once __DIR__ . '/class/...'` |
| *Call to undefined method mysqli_stmt::get_result()* | Ekstensi `mysqlnd` tidak aktif | Gunakan PHP bawaan XAMPP/Laragon yang menyertakan `mysqlnd` |
| Koneksi database gagal | MySQL belum berjalan atau konfigurasi `config.php` salah | Jalankan service MySQL dan periksa `config.php`; detail error dibaca dari `error_log` |
| Pengguna dapat membuka file module langsung lewat URL | File fisik tidak melewati rewrite (`!-f`) | Tambahkan `.htaccess` `Require all denied` di `module/`, `class/`, `template/`, serta pengecekan `BASE_URL` di setiap file module |
| `header()` redirect gagal setelah form disimpan (*headers already sent*) | Template sudah mengirim output sebelum redirect | Gunakan output buffering `ob_start()` di `index.php` dan `exit` setelah `header()` |

---

*Dibuat oleh Sairin bin Rubad (NIM 312510134) — Praktikum Pemrograman Web.*
