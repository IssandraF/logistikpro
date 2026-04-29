# LogistikPro

LogistikPro adalah sistem informasi manajemen terpadu (*Enterprise Resource Planning* / ERP skala menengah) berbasis web yang dirancang khusus untuk mengelola operasional, logistik, dan administrasi keuangan pada perusahaan penyedia jasa *hauling* (transportasi/pengangkutan material) atau logistik proyek.

Sistem ini menjembatani seluruh alur kerja operasional, mulai dari pencatatan harian perjalanan armada (Trip), perekapan tagihan kepada pelanggan (Invoicing), manajemen pembayaran komisi/upah vendor armada (Slip Pembayaran & Kas Bon), hingga arus kas (*Cashflow*).

![LogistikPro](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php)

---

## 🔄 Alur Bisnis Utama (*Core Workflow*)

Sistem LogistikPro dirancang untuk mengikuti alur kerja nyata perusahaan transportasi material logistik.

1. **Pencatatan Trip (Operasional):** 
   Setiap perjalanan truk dicatat dalam modul Trip. Data yang dicatat meliputi Truk/Plat Nomor, Grup Mobil (Vendor), Lokasi Kuari (Pengambilan Material), Lokasi Proyek (Penurunan Material), Jenis Jasa, Volume/Kubikasi muatan, dan Tanggal. Disediakan fitur *Mass Create/Edit/Update* untuk input data massal.
2. **Pembuatan Tagihan / Invoice (Piutang Usaha):** 
   Kumpulan Trip yang belum ditagihkan akan dikelompokkan ke dalam sebuah Invoice yang ditujukan kepada Perusahaan Proyek. 
3. **Pembuatan Slip Pembayaran (Hutang Usaha / Payroll Vendor):** 
   Trip yang sudah dijalankan armada akan dibayarkan kepada *Grup Mobil* (Vendor). Slip Pembayaran berfungsi sebagai *payroll*.
4. **Pencatatan Kas & Hutang Kuari (Finance):**
   Seluruh uang yang masuk dari pencairan Invoice dan uang yang keluar untuk Slip Pembayaran dicatat dalam modul **Kas**. Sistem juga memiliki modul **Hutang Kuari** untuk mencatat kewajiban perusahaan kepada pemilik Kuari atas material yang telah diambil.

---

## 💰 Logika Perhitungan Harga & Potongan Material

Salah satu keunggulan logika bisnis LogistikPro adalah mekanisme penentuan harga dan potongan material yang fleksibel untuk Invoice dan Slip Pembayaran.

### 1. Logika Harga & Potongan pada Invoice (Tagihan Klien)
*   **Total Ongkos Kotor:** Dihitung berdasarkan kalkulasi otomatis dari data master `ProyekLokasi` (Harga Jasa × Volume Muatan) per masing-masing Trip.
*   **Logika Potongan Material:** Jika sebuah Invoice mencentang opsi "Potong Harga Material", sistem akan mengelompokkan Trip berdasarkan **Lokasi Kuari**. Pengguna dapat memasukkan harga potongan (override) *per lokasi kuari*.
    *   **Rumus Potongan:** `Jumlah Trip pada Kuari tersebut × Harga Material Override`. *(Potongan dihitung secara lumpsum per trip/ritase, bukan berdasarkan volume).*
*   **Total Harga Bersih:** `Total Ongkos Kotor - Total Potongan Material`.

### 2. Logika Harga & Potongan pada Slip Pembayaran (Pembayaran Vendor)
*   **Pengelompokan Rute:** Trip yang dipilih untuk dibayar akan dikelompokkan berdasarkan **Rute** (Kombinasi Lokasi Kuari - Lokasi Proyek).
*   **Input Harga Bayar & Potongan:** Pada saat *preview* slip, pengguna menginputkan `Harga Bayar` (tarif per volume untuk vendor) dan `Harga Material` (potongan per trip untuk vendor) untuk masing-masing Rute.
*   **Kalkulasi Hak Vendor:**
    *   Pendapatan Trip: `Volume Trip × Harga Bayar Rute`.
    *   Total Potongan Trip: `Harga Material (Flat per trip)`.
    *   Total Hak Vendor: `Total Pendapatan Trip - Total Potongan Trip`.

### 3. Logika Kasbon / Pinjaman Grup pada Slip Pembayaran
Sistem mengelola hutang-piutang antara Perusahaan dan Vendor Truk (Grup Mobil) saat proses pelunasan Slip Pembayaran:
*   Sistem membandingkan **Total Hak Vendor** dengan **Nominal Pembayaran Riil** yang diserahkan.
*   **Jika Pembayaran < Hak Vendor:** Selisihnya dianggap sebagai angsuran/potongan kasbon yang **mengurangi** saldo hutang vendor kepada perusahaan.
*   **Jika Pembayaran > Hak Vendor:** Selisihnya dianggap sebagai penambahan kasbon/pinjaman baru yang **menambah** saldo hutang vendor.
*   Sistem secara otomatis menyesuaikan nilai `sisa_kasbon` pada profil Grup Mobil dan mencatat mutasinya di tabel `KasbonMutasi`.

---

## 🛡️ Hak Akses (*Role-Based Access Control*)

Sistem dibagi menjadi 3 *Role* utama menggunakan *middleware* untuk mengamankan data:

| Modul / Role | 👑 Super Admin | 💼 Finance (Keuangan) | 👷 Operator |
| :--- | :---: | :---: | :---: |
| **Dashboard** | ✅ | ✅ | ✅ |
| **Data Master** (User, Proyek, Kuari, dll) | ✅ | ❌ | ❌ |
| **Transaksi Trip** (CRUD & Excel) | ✅ | ✅ | ✅ |
| **Invoice** (Tagihan) | ✅ | ✅ | ❌ |
| **Slip Pembayaran & Kasbon** | ✅ | ✅ | ❌ |
| **Kas & Hutang Kuari** | ✅ | ✅ | ❌ |

---

## 🌟 Daftar Fitur Lengkap

### 1. Data Master (Master Data)
*   Manajemen Pengguna (*Users*) & Role.
*   Manajemen *Owner* (Entitas penandatangan Invoice).
*   Manajemen *Grup Mobil* (Vendor/Pemilik Truk) & Plat Nomor Armada.
*   Manajemen Logistik: *Proyek*, *Lokasi Proyek*, *Proyek Lokasi* (Pivot Rute & Harga), *Lokasi Kuari*, dan *Jenis Jasa*.

### 2. Modul Operasional (Trips)
*   Dual-date tracking: *Tanggal Muat* & *Tanggal Bongkar*.
*   *Mass Create, Edit, & Update* form untuk input rute masif secara cepat.
*   Cetak rekapitulasi Trip dengan PDF *layouting* berdasar grup tanggal, serta ekspor Excel (*maatwebsite/excel*).

### 3. Modul Keuangan (Finance)
*   **Invoicing:** Generator Invoice dinamis (custom nomor, TTD, kepada/penerima), kalkulasi potongan material kuari otomatis, serta export Excel.
*   **Slip Pembayaran:** Sistem *payroll* vendor yang mengkalkulasi harga per rute dan menyesuaikan potongan kasbon secara otomatis.
*   **Buku Kas:** Laporan arus kas masuk/keluar harian dengan ekspor PDF & CSV.
*   **Kasbon Mutasi:** Rekam jejak *cash advance* (pinjaman) vendor.

---

## 🏗️ Struktur Database Utama (Entity Relationship)

Aplikasi dibangun menggunakan model database relasional yang kuat:
*   `Proyek`, `LokasiProyek`, `LokasiKuari`, `JenisJasa`: Tabel Master Referensi.
*   `ProyekLokasi`: *Pivot table* yang menghubungkan Proyek dan Lokasi Proyek (menyimpan parameter referensi *default*).
*   `Trip`: *Centerpiece table*, menghubungkan Armada (`GrupMobil`), Asal (`LokasiKuari`), dan Tujuan (`ProyekLokasi`).
*   `Invoice`: *One-to-Many* ke `Trip` (Satu invoice terdiri dari banyak trip).
*   `InvoiceQuarryPrice`: *Pivot table* untuk menyimpan riwayat harga potongan material per Kuari pada sebuah Invoice.
*   `SlipPembayaran`: *One-to-Many* ke `Trip` (Satu slip merangkum pembayaran banyak trip vendor).
*   `PinjamanGrup` & `KasbonMutasi`: Mencatat status saldo kasbon saat ini dan mutasi historisnya per Grup Mobil.

---

## 💻 Technology Stack

*   **Framework Backend:** Laravel 12.0 (PHP 8.2+)
*   **Frontend:** Blade Templating, Vanilla CSS, Vite
*   **Database:** MySQL / MariaDB
*   **Library Tambahan:** `maatwebsite/excel` (Excel Export), `dompdf` (PDF Generation)

---

## 🛠️ Panduan Instalasi & Setup Lokal

Ikuti langkah-langkah berikut untuk menjalankan LogistikPro di environment lokal Anda:

1. **Clone Repository**
   ```bash
   git clone https://github.com/IssandraF/logistikpro.git
   cd logistikpro
   ```

2. **Install Dependensi PHP (Composer)**
   ```bash
   composer install
   ```

3. **Install Dependensi Frontend (NPM)**
   ```bash
   npm install
   npm run build
   ```

4. **Konfigurasi Environment**
   Salin file konfigurasi *example* dan buat *Application Key* baru:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   > **Catatan:** Jangan lupa untuk mengatur kredensial database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada file `.env` yang baru saja dibuat.

5. **Jalankan Migrasi Database (dan Seeder jika ada)**
   ```bash
   php artisan migrate
   ```

6. **Jalankan Aplikasi**
   Jalankan server PHP lokal:
   ```bash
   php artisan serve
   ```
   *(Opsional)* Jika Anda memodifikasi file *frontend*, jalankan Vite *dev server*:
   ```bash
   npm run dev
   ```

---

## 📄 Lisensi

Proyek ini menggunakan lisensi **MIT License**.
