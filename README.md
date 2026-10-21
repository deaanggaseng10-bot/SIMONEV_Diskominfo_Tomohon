# SIMONEV — Sistem Informasi Monitoring dan Evaluasi Pelaksanaan Kegiatan
**Dinas Komunikasi dan Informatika Kota Tomohon**

Aplikasi web berbasis **Laravel 12 (PHP 8.2+)**, **MySQL**, **Bootstrap 5**, dan **Chart.js**.
Semua pustaka tampilan (Bootstrap, Bootstrap Icons, Chart.js) sudah ada di folder `public/vendor`,
sehingga **tidak perlu `npm`/Node.js** dan tampilan tetap jalan tanpa internet.

---

## 1. Fitur

| No | Fitur | Keterangan |
|----|-------|-----------|
| 1 | Login & logout | Dibatasi percobaan login (6x/menit), akun bisa dinonaktifkan |
| 2 | Dashboard | Kartu statistik, grafik status, grafik progres/capaian per bidang, grafik realisasi anggaran, tenggat terdekat, kegiatan terlambat |
| 3 | Manajemen pengguna | 3 role: Administrator, Operator Bidang, Pimpinan (khusus Administrator) |
| 4 | Manajemen bidang & kegiatan | CRUD bidang (Administrator) dan CRUD kegiatan |
| 5 | Target kegiatan | Banyak indikator per kegiatan (indikator, satuan, nilai target) |
| 6 | Monitoring progres | Catatan berdasarkan tanggal, persentase, catatan. Progres & status kegiatan otomatis ikut berubah |
| 7 | Realisasi | Nilai realisasi per indikator + realisasi anggaran |
| 8 | Evaluasi | Perbandingan target vs realisasi (tabel + grafik), kategori capaian, ketepatan jadwal, serapan anggaran, catatan evaluasi (kendala, rekomendasi, tindak lanjut) |
| 9 | Dokumentasi | Unggah foto/PDF/Word/Excel/PowerPoint (maks. 5 MB), pratinjau, unduh, ubah, hapus |
| 10 | Laporan | Filter (bidang, status, tahun, tanggal), **cetak**, **ekspor PDF**, **ekspor CSV** |
| 11 | Keamanan | Validasi formulir (pesan Bahasa Indonesia), pembatasan role di route & controller, CSRF, password di-hash, header keamanan, file dokumentasi disimpan privat |
| + | Notifikasi | Lonceng di navbar: progres/realisasi/dokumentasi/evaluasi/kegiatan baru |

### Hak akses per role
| Fitur | Administrator | Operator Bidang | Pimpinan |
|-------|:---:|:---:|:---:|
| Pengguna & Bidang | ✅ kelola | ❌ | ❌ |
| Kegiatan | ✅ semua (hapus hanya admin) | ✅ hanya bidangnya | 👁️ lihat semua |
| Target, Progres, Realisasi, Dokumentasi | ✅ semua | ✅ hanya bidangnya | 👁️ lihat semua |
| Catatan evaluasi | ✅ | 👁️ lihat | ✅ |
| Laporan & PDF/CSV | ✅ semua | ✅ hanya bidangnya | ✅ semua |

---

## 1b. Tampilan
Tampilan mengikuti prototipe `SIMONEV_Diskominfo_Kota_Tomohon.html`: header atas dengan menu, hero di dashboard,
kartu ringkasan, kartu per bidang berwarna, footer ungu, font Plus Jakarta Sans, serta mode gelap otomatis
(mengikuti pengaturan perangkat). Font dimuat dari Google Fonts; tanpa internet tampilan memakai font cadangan (Arial).

## 2. Akun demo

| Role | Email | Kata sandi |
|------|-------|-----------|
| Administrator | `admin@simonev.test` | `Admin@12345` |
| Operator Bidang IKP | `operator.ikp@simonev.test` | `Operator@12345` |
| Operator Bidang Aptika | `operator.aptika@simonev.test` | `Operator@12345` |
| Operator Bidang Infrastruktur | `operator.infra@simonev.test` | `Operator@12345` |
| Pimpinan | `pimpinan@simonev.test` | `Pimpinan@12345` |

> ⚠️ Segera **ganti kata sandi** (menu *Profil Saya*) atau hapus akun demo sebelum dipakai sungguhan.
> Nama bidang, kegiatan, dan angka pada data demo adalah **CONTOH (fiktif)**.

---

## 3. Cara menjalankan di Windows (langkah demi langkah)

### Langkah 0 — Siapkan aplikasi pendukung (sekali saja)
1. **XAMPP** dengan **PHP 8.2 atau lebih baru** (https://www.apachefriends.org). *Alternatif: Laragon.*
2. **Composer** (https://getcomposer.org/download/) — pasang dengan installer Windows, lalu pilih PHP dari XAMPP (`C:\xampp\php\php.exe`).
3. **VS Code** (https://code.visualstudio.com/).
4. Agar perintah `php` bisa dipakai di terminal: tambahkan `C:\xampp\php` ke **PATH** Windows (cari "Environment Variables"). Tutup & buka ulang VS Code. Cek dengan:
   ```
   php -v
   composer -V
   ```
   Versi PHP harus **8.2+**.

### Langkah 1 — Ekstrak ZIP
Klik kanan `SIMONEV_Diskominfo_Tomohon.zip` → **Extract All…** (misalnya ke `C:\projects\`).
Buka folder hasil ekstrak di VS Code: **File → Open Folder…** → pilih `SIMONEV_Diskominfo_Tomohon`.
Buka terminal: menu **Terminal → New Terminal**.

### Langkah 2 — Buat database MySQL
1. Buka **XAMPP Control Panel**, klik **Start** pada **Apache** dan **MySQL**.
2. Buka http://localhost/phpmyadmin
3. Klik **New / Baru**, isi nama database `simonev_tomohon`, pilih collation `utf8mb4_unicode_ci`, klik **Create**.

### Langkah 3 — Atur file `.env`
Di terminal VS Code:
```
copy .env.example .env
```
Buka file `.env`, pastikan bagian database seperti ini (default XAMPP: user `root`, tanpa password):
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simonev_tomohon
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 4 — Instal dependensi
```
composer install
```
(Butuh internet; proses beberapa menit.)

### Langkah 5 — Kunci aplikasi, buat tabel, isi data awal
```
php artisan key:generate
php artisan migrate --seed
```
Perintah ini membuat semua tabel dan mengisi bidang, akun demo, serta contoh kegiatan.
Untuk mengulang dari nol: `php artisan migrate:fresh --seed` (**menghapus semua data**).

### Langkah 6 — Jalankan website
```
php artisan serve
```
Buka browser ke **http://127.0.0.1:8000** lalu masuk dengan akun demo di atas.
Hentikan server dengan `Ctrl + C`.

---

## 4. Struktur folder penting
```
app/Http/Controllers/    Logika tiap halaman (Auth, Dashboard, Kegiatan, Target, Progres, Realisasi, Dokumentasi, Evaluasi, Laporan, User, Bidang, Profil, Notifikasi)
app/Http/Middleware/     RoleMiddleware (pembatas role), SecurityHeaders
app/Models/              Model Eloquent + relasi + perhitungan capaian
database/migrations/     Skema database (9 tabel)
database/seeders/        Bidang, akun demo, kegiatan contoh
resources/views/         Tampilan Blade (layouts, dashboard, kegiatan, dll.)
public/css, public/js    CSS & JavaScript buatan sendiri
public/vendor/           Bootstrap, Bootstrap Icons, Chart.js (sudah disertakan)
routes/web.php           Seluruh route + pembatasan role
lang/id/                 Pesan validasi Bahasa Indonesia
storage/app/private/dokumentasi/   Tempat berkas dokumentasi yang diunggah (privat)
```
Tabel database: `bidang`, `users`, `kegiatan`, `target_kegiatan`, `progres_kegiatan`, `realisasi_kegiatan`, `dokumentasi_kegiatan`, `evaluasi_kegiatan`, `notifikasi` (+ `sessions`, `password_reset_tokens`).

## 5. Cara kerja perhitungan
- **Progres** kegiatan = persentase pada catatan progres dengan tanggal terbaru. Jika 100% → status otomatis *Selesai*.
- **Capaian per indikator** = total realisasi ÷ target × 100%.
- **Capaian kegiatan** = rata-rata capaian semua indikator (masing-masing dibatasi maks. 100%).
- **Kategori** (usulan, sama dengan prototipe HTML): ≥90% Sangat Baik · 70–89,99% Baik · 50–69,99% Cukup · <50% Kurang.
- **Terlambat** = tanggal selesai sudah lewat tetapi status belum *Selesai*.

---

## 6. Catatan jujur & keterbatasan
- **Proyek ini belum dijalankan/diuji di lingkungan pembuatnya.** Lingkungan tempat kode ini dibuat tidak bisa mengunduh paket Composer (`vendor`), sehingga yang sudah diverifikasi hanyalah: (a) seluruh file PHP lolos pengecekan sintaks (`php -l`), (b) semua nama route, view, komponen, controller, dan tabel/migrasi saling cocok lewat skrip pemeriksaan, (c) fungsi helper diuji. **Pengujian penuh (login, CRUD, upload, PDF) belum dilakukan.** Jika muncul error saat dijalankan, salin pesan error-nya dan laporkan agar bisa diperbaiki.
- Templat Blade belum dikompilasi sebelum pengiriman; kesalahan kecil pada tampilan mungkin masih ada.
- **Ekspor PDF** memakai paket `barryvdh/laravel-dompdf` (terpasang otomatis lewat `composer install`). Jika PDF bermasalah, gunakan tombol **Cetak** (browser → *Simpan sebagai PDF*) atau **Ekspor CSV**.
- Tidak ada fitur lupa-kata-sandi lewat email; administrator dapat mengatur ulang kata sandi lewat menu Pengguna.
- Tidak ada pengujian otomatis (unit/feature test) di proyek ini.
- Laporan per-kegiatan (satu kegiatan satu dokumen) belum ada; yang tersedia adalah laporan rekap. Rincian per kegiatan dapat dilihat di halaman Detail dan Evaluasi.
- Nama bidang pada seeder adalah contoh; ubah lewat menu **Bidang** agar sesuai struktur resmi.
- Batas unggah berkas 5 MB. Jika gagal, periksa `upload_max_filesize` dan `post_max_size` di `php.ini` XAMPP.
- Untuk produksi: set `APP_ENV=production`, `APP_DEBUG=false`, gunakan HTTPS, ganti seluruh kata sandi demo, dan lakukan backup database berkala.

## 7. Masalah umum
| Masalah | Solusi |
|---------|--------|
| `php` tidak dikenali | Tambahkan `C:\xampp\php` ke PATH, buka ulang terminal |
| `could not find driver` | Di `C:\xampp\php\php.ini` aktifkan `extension=pdo_mysql`, restart terminal |
| `SQLSTATE[HY000] [1049] Unknown database` | Database `simonev_tomohon` belum dibuat (Langkah 2) |
| `SQLSTATE[HY000] [2002]` | MySQL belum di-Start di XAMPP |
| `No application encryption key` | Jalankan `php artisan key:generate` |
| Composer minta ekstensi PHP | Aktifkan di `php.ini`: `mbstring`, `openssl`, `fileinfo`, `dom` / `xml` lalu ulangi |
| Berkas Word/Excel ditolak saat unggah | Pastikan `extension=fileinfo` aktif di `php.ini` |
| Halaman error setelah ubah `.env` | `php artisan config:clear` |
