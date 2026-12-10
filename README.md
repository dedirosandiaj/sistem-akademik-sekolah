# Sistem Informasi Akademik Sekolah (SIAKAD) dengan Pembayaran SPP Midtrans

Aplikasi web Sistem Informasi Akademik Sekolah (SIAKAD) SMK Informatika Ciputat berbasis PHP Native dan MySQL/MariaDB. Sistem ini mengelola data master sekolah, pengguna multi-peran (`Admin`, `Kepala Sekolah`, `Guru`, dan `Siswa`), jadwal pelajaran, kartu ujian, penilaian siswa, distribusi dokumen, pengumuman, serta pembayaran SPP online melalui Midtrans Snap.

## Daftar Isi

- [Peran Pengguna & Hak Akses](#peran-pengguna--hak-akses)
- [Fitur & Modul Utama](#fitur--modul-utama)
- [Teknologi & Dependensi](#teknologi--dependensi)
- [Struktur Direktori](#struktur-direktori)
- [Skema Database](#skema-database)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi & Konfigurasi Lokal](#instalasi--konfigurasi-lokal)
- [Konfigurasi Midtrans (Pembayaran SPP)](#konfigurasi-midtrans-pembayaran-spp)
- [Sistem Desain & Antarmuka (UI)](#sistem-desain--antarmuka-ui)
- [Catatan Teknis](#catatan-teknis)
- [Kontak](#kontak)

---

## Peran Pengguna & Hak Akses

Aplikasi membagi otorisasi sesi melalui `auth/proses-login.php`, `env/session.php`, serta penjaga peran pada `env/page-session-*.php`:

| Peran (`role`) | Akses Utama |
| :--- | :--- |
| **`admin`** | Akses penuh: Dashboard ringkasan pengguna, Data Master (`kurikulum`, `jenis-ptk`, `tahun-akademik`, `gedung`, `ruangan`, `kelas`, `jurusan`), Data User (`siswa`, `guru`, `admin`, `kepala-sekolah`), Data Akademik (`jadwal-pelajaran`, `jadwal-pelajaran-2`, `mata-pelajaran`, `kartu-ujian`), Penilaian, Pembayaran & Laporan Keuangan, Dokumen, Pengumuman, dan Update Aplikasi. |
| **`kepsek`** | Melihat Dashboard statistik keuangan & pengguna, Data Master, Data Siswa & Guru, Jadwal & Mata Pelajaran, Penilaian, Laporan Pembayaran (`report-pembayaran`), Dokumen, dan Pengumuman. |
| **`guru`** | Dashboard tugas mengajar, Jadwal Pelajaran Guru (`jadwal-pelajaran-guru`), Input Penilaian Siswa dengan hitung otomatis grade & keterangan (`penilaian-guru`), serta Dokumen Guru (`dokumen-guru`). |
| **`siswa`** | Dashboard siswa, Lihat Nilai (`nilai-siswa`), Jadwal Pelajaran Siswa (`jadwal-pelajaran-siswa`), Kartu Ujian (`kartu-ujian-siswa`), Dokumen Surat (`dokumen-surat`), dan Pembayaran SPP online via Midtrans (`pembayaran`). |

---

## Fitur & Modul Utama

Seluruh rute halaman masuk melalui router utama [index.php](index.php) dengan parameter query `?pages=<halaman>&act=<aksi>`:

1. **Autentikasi & Manajemen Sesi (`auth/`, `env/`)**
   - Login berbasis `username` (NIP/NIPD/username) dengan verifikasi hash `password_verify()`.
   - Pemeriksaan status aktif akun (`status = '1'`), pesan umpan balik (`deactive`, `wrong`, `unregitered`), dan logout aman.
   - Deteksi path aplikasi dinamis lewat `env/url.php` (`app_base_url()` dan `app_url()`), sehingga semua redirect berjalan konsisten baik ketika proyek diakses di root domain (`/`) maupun di dalam subfolder (misalnya `/siakad/`).

2. **Data Master (`pages/data-master/`)**
   - CRUD lengkap dan toggle status aktif/nonaktif untuk Kurikulum, Jenis PTK, Tahun Akademik, Gedung, Ruangan, Kelas (filter per tahun akademik), dan Jurusan.

3. **Data User (`pages/data-user/`)**
   - Pengelolaan akun dan profil lengkap Siswa (data pribadi & data orang tua/wali), Guru, Admin, dan Kepala Sekolah, termasuk unggah foto profil (`assets/foto/`).

4. **Data Akademik (`pages/data-akademik/`)**
   - Pengelolaan Mata Pelajaran & penugasan Guru Pengajar.
   - Pengelolaan Jadwal Pelajaran per tahun akademik dan kelas, serta fitur unggah massal file `.xls` menggunakan `env/excel_reader2.php`.
   - Pengelolaan Kartu Ujian per kelas/tahun akademik dan tampilan cetak PDF (`html2pdf.js`).

5. **Penilaian (`pages/penilaian/`)**
   - Input nilai Tugas, Ulangan Harian, UTS, dan UAS per kelas dan tahun akademik oleh Admin maupun Guru.
   - Perhitungan otomatis rata-rata, grade (`A`, `B`, `C`, `D`), dan status ketuntasan di sisi klien (`layout/script.php`).

6. **Keuangan & Pembayaran SPP Midtrans (`pages/keuangan/`, `pages/report/`, `midtrans/`)**
   - Pengaturan jenis tagihan pembayaran SPP per kelas dan tahun akademik oleh Admin.
   - Pembuatan transaksi siswa dan checkout online melalui Midtrans Snap.
   - Pembaruan status pembayaran via webhook notifikasi HTTP POST (`proses-notification-handler-pembayaran-siswa.php`) dan rekap Laporan Pembayaran (`report-pembayaran`).

7. **Dokumen & Pengumuman (`pages/dokumen/`, `pages/pengumuman/`)**
   - Unggah, unduh, dan hapus dokumen sekolah (`files/dokumen/`) sesuai target peran.
   - Manajemen pengumuman sekolah (`files/gambar-pengumuman/`) yang tampil sebagai carousel pada Dashboard semua pengguna.

---

## Teknologi & Dependensi

- **Backend:** PHP Native (prosedural, ekstensi `mysqli`), Midtrans PHP SDK (`midtrans/Midtrans.php`).
- **Database:** MySQL / MariaDB.
- **Frontend & Aset Lokal (`assets/`):**
  - Template basis Mazer (Bootstrap 5 + Bootstrap Icons).
  - Font `Nunito` terpaket lokal (`assets/fonts/vendor/@fontsource/nunito`).
  - `simple-datatables` untuk pencarian, pengurutan, dan paginasi tabel.
  - `TinyMCE` & `Choices.js` terpaket lokal.
- **Dependensi Eksternal (CDN di `layout/style.php` & `layout/script.php`):**
  - `jQuery` (v3.5.0 slim), `Moment.js` (v2.29.1), `Select2` + `select2-bootstrap-5-theme`, `html2pdf.js` (v0.9.2), serta `Midtrans Snap.js` (`https://app.sandbox.midtrans.com/snap/snap.js`).

---

## Struktur Direktori

```text
siakad/
├── assets/
│   ├── css/
│   │   ├── main/                 # Stylesheet inti Mazer (app.css, app-dark.css)
│   │   └── pages/                # Stylesheet kustom SIAKAD (auth.css, siakad-app.css)
│   ├── extensions/               # Vendor lokal (simple-datatables, tinymce, choices.js)
│   ├── fonts/                    # Font lokal Nunito
│   ├── images/                   # Logo sekolah (logo-sek.svg, favicon.png) & aset gambar
│   └── js/                       # Script inti aplikasi & inisialisasi datatables
├── auth/
│   ├── login.php                 # Halaman masuk
│   ├── proses-login.php          # Verifikasi kredensial & pembuatan sesi
│   └── logout.php                # Penghancuran sesi & redirect ke login
├── db/
│   └── skid5928_sistem-akademik-sekolah.sql  # Skema database & data awal
├── env/
│   ├── connection.php            # Koneksi MySQLi & helper query()
│   ├── url.php                   # Helper base URL dinamis app_base_url() & app_url()
│   ├── session.php               # Pengecekan sesi login aktif
│   ├── page-session-*.php        # Penjaga hak akses peran (admin, guru, siswa)
│   └── excel_reader2.php         # Pembaca file .xls untuk impor jadwal
├── files/
│   ├── dokumen/                  # Penyimpanan file dokumen yang diunggah
│   ├── gambar-pengumuman/        # Penyimpanan gambar banner pengumuman
│   └── template-bulk-upload-jadwal.xls
├── layout/
│   ├── style.php                 # Tag <link> & stylesheet global
│   ├── script.php                # Tag <script> & fungsi hitungGrade()
│   └── sidebar-menu-*.php        # Menu navigasi samping berdasarkan peran
├── midtrans/                     # Library resmi Midtrans PHP
├── pages/                        # Modul tampilan & proses (view/ dan proses/)
│   ├── akun/
│   ├── dashboard/
│   ├── data-akademik/
│   ├── data-master/
│   ├── data-user/
│   ├── dokumen/
│   ├── error-page/
│   ├── keuangan/
│   ├── message-dev/
│   ├── pengumuman/
│   ├── penilaian/
│   └── report/
├── DESIGN.md                     # Spesifikasi sistem desain & palet antarmuka
├── index.php                     # Shell utama & router aplikasi
└── README.md
```

---

## Skema Database

File `db/skid5928_sistem-akademik-sekolah.sql` (dump asal MariaDB 10.6.14 / PHP 8.1.18) berisi 19 tabel:

- **Pengguna & Akun:** `tb_user`, `tb_info_siswa`, `tb_info_guru`, `tb_data` (relasi siswa terhadap kurikulum, tahun akademik, dan kelas)
- **Data Master:** `tb_kurikulum`, `tb_tahun_akademik`, `tb_gedung`, `tb_ruangan`, `tb_kelas`, `tb_jurusan`
- **Akademik & Penilaian:** `tb_mata_pelajaran_2`, `tb_guru_pelajaran_2`, `tb_jadwal_pelajaran_2`, `tb_kartu_ujian`, `tb_nilai`
- **Keuangan:** `tb_pembayaran`, `tb_transaksi_pembayaran`
- **Informasi:** `tb_dokumen`, `tb_pengumuman`

---

## Persyaratan Sistem

- **PHP:** Versi **8.1 atau lebih baru** (direkomendasikan PHP 8.1 - 8.3) dengan ekstensi `mysqli`, `curl`, `json`, dan `gd`/`fileinfo` aktif.
- **Database:** **MariaDB 10.6+** atau **MySQL 8.0+**.
- **Web Server:** Apache (XAMPP / ZAMPP / Laragon), Nginx + PHP-FPM, atau PHP built-in development server.
- **Koneksi Internet:** Diperlukan di browser/server untuk memuat beberapa dependensi CDN (jQuery, Select2, Moment.js, html2pdf.js) serta mengakses API Midtrans Snap.

---

## Instalasi & Konfigurasi Lokal

1. **Letakkan proyek di direktori server web**
   Salin folder `siakad` ke document root Anda (contoh: `htdocs/siakad` pada XAMPP/ZAMPP), atau langsung ke root web jika ingin diakses dari `/`.

2. **Buat database dan impor SQL**
   Buat database baru bernama `skid5928_sistem-akademik-sekolah`, lalu impor file `db/skid5928_sistem-akademik-sekolah.sql` melalui phpMyAdmin atau CLI MySQL/MariaDB:
   ```bash
   mysql -u root -p -P 3307 skid5928_sistem-akademik-sekolah < db/skid5928_sistem-akademik-sekolah.sql
   ```

3. **Sesuaikan koneksi database**
   Buka file `env/connection.php` dan sesuaikan host, username, password, nama database, serta port MySQL/MariaDB Anda (saat ini terkonfigurasi ke `127.0.0.1`, user `root`, database `skid5928_sistem-akademik-sekolah`, port `3307`):
   ```php
   $koneksi = mysqli_connect("127.0.0.1", "HOST_USER", "HOST_PASSWORD", "skid5928_sistem-akademik-sekolah", 3307);
   ```

4. **Pastikan izin tulis folder unggahan**
   Pastikan web server memiliki izin tulis (`write permission`) pada folder:
   - `files/dokumen/`
   - `files/gambar-pengumuman/`
   - `assets/foto/`

5. **Jalankan aplikasi**
   Akses melalui browser sesuai lokasi folder Anda, misalnya `http://127.0.0.1:8000/siakad/` atau `http://localhost/siakad/`. Helper `env/url.php` akan mendeteksi path subfolder secara otomatis dan mengarahkan pengguna yang belum login ke `/auth/login.php`.

---

## Konfigurasi Midtrans (Pembayaran SPP)

Integrasi Midtrans menggunakan Snap API pada mode Sandbox secara default. Sebelum dipakai di lingkungan nyata, ganti kredensial Sandbox/Production dengan akun Merchant Midtrans milik sekolah Anda:

1. **Halaman Checkout Siswa (`pages/keuangan/pembayaran-siswa/view/view-detail-pembayaran-siswa.php`)**
   - Mengimpor library dari `midtrans/Midtrans.php`.
   - Atur kunci API Anda:
     ```php
     Config::$serverKey = '<SERVER_KEY_MIDTRANS_ANDA>';
     Config::$clientKey = '<CLIENT_KEY_MIDTRANS_ANDA>';
     // Aktifkan baris berikut jika beralih ke Production:
     // Config::$isProduction = true;
     ```
   - Jika berpindah ke mode Production, ubah juga URL script `snap.js` dari `app.sandbox.midtrans.com` menjadi `app.midtrans.com`.

2. **Handler Notifikasi Webhook (`pages/keuangan/pembayaran-siswa/proses/proses-notification-handler-pembayaran-siswa.php`)**
   - Menerima HTTP POST callback dari Midtrans dan memperbarui kolom `transaction_status` di `tb_transaksi_pembayaran` (`3` untuk `settlement`, `2` untuk `pending`, `1` untuk `deny`/`expire`/`cancel`).
   - Pastikan path `require_once` mengarah ke `midtrans/Midtrans.php` di root proyek Anda (periksa baris `require_once` apabila masih merujuk `env/midtrans/Midtrans.php`), serta sesuaikan `Config::$serverKey` dan `Config::$isProduction`.

---

## Sistem Desain & Antarmuka (UI)

Panduan desain dan token visual terdokumentasi di [DESIGN.md](DESIGN.md) dengan stylesheet khusus di [auth.css](assets/css/pages/auth.css) (halaman masuk) dan [siakad-app.css](assets/css/pages/siakad-app.css) (aplikasi pasca-login):

- **Palet Institusi:** Berbasis Navy SMK (`#1E3A5F`), Crest Blue (`#2F6E9F`), dan motif aksen (`#59BFED`) di atas kanvas terang (`#F4F6F9`) maupun mode gelap (`#0F172A` / `#1E293B`).
- **Mode Terang & Mode Gelap:** Tersedia sakelar `#toggle-dark` di topbar aplikasi dengan ukuran font dan padding layout yang konsisten pada kedua mode.
- **Standar Ukuran Komponen:**
  - Desktop: tinggi standar button & input form utama `38px`, kontrol filter & DataTables `34px`, serta button aksi ikon di tabel `32px x 32px`.
  - Mobile & perangkat sentuh (`<= 767.98px`): kontrol utama menjaga area sentuh minimal `44px` agar nyaman digunakan di layar ponsel.

---

## Catatan Teknis

- **Mode Strict SQL (`ONLY_FULL_GROUP_BY`):** Beberapa query filter lama (misalnya `GROUP BY tahun_masuk` dengan `SELECT *` pada tampilan daftar siswa) dapat memunculkan warning pada MySQL 8+ apabila mode SQL `ONLY_FULL_GROUP_BY` aktif. Jika menemui warning query pada lingkungan MySQL modern, nonaktifkan `ONLY_FULL_GROUP_BY` pada konfigurasi MySQL/session atau sesuaikan daftar kolom query terkait.
- **Keamanan Produksi:** Seluruh kredensial database di `env/connection.php` dan key Midtrans pada kode masih ditujukan untuk konfigurasi lokal/sandbox. Sebelum deploy ke server publik, ganti seluruh kredensial default, aktifkan HTTPS, serta pertimbangkan migrasi query ke *prepared statements*.

---

## Kontak

Jika berminat atau membutuhkan informasi lebih lanjut terkait pengembangan sistem ini, hubungi melalui email: `dedirosandi@yahoo.com`.
