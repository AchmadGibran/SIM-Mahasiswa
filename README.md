# 🎓 SIM-Mahasiswa

Sistem Informasi Manajemen Mahasiswa berbasis web yang dibangun menggunakan **Laravel**. Aplikasi ini membantu pengelolaan data akademik: mulai dari autentikasi pengguna, pengelolaan data mahasiswa dan program studi, pencetakan laporan PDF, hingga dashboard statistik yang interaktif.

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![Status](https://img.shields.io/badge/status-dalam%20pengembangan-yellow)

---

## 📑 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Teknologi](#-teknologi)
- [Tampilan Aplikasi](#-tampilan-aplikasi)
- [Instalasi](#-instalasi)
- [Struktur Data Mahasiswa](#-struktur-data-mahasiswa)
- [Tim Pengembang](#-tim-pengembang)

---

## ✨ Fitur Utama

| Fitur | Deskripsi |
| --- | --- |
| 🔐 Registrasi & Login | Daftar akun dan masuk menggunakan email dan password, tersedia juga lupa password |
| 📊 Dashboard | Tren pendaftaran, kartu ringkasan, grafik per program studi, dan komposisi jenis kelamin |
| 👥 Data Mahasiswa | Tambah, lihat, ubah, dan hapus data mahasiswa |
| 🔍 Pencarian & Filter | Cari berdasarkan NIM atau nama, serta filter per program studi |
| ⚡ Pencarian Cepat | Cari mahasiswa atau prodi dari halaman mana saja dengan Ctrl/Cmd + K |
| 🪪 Kartu Mahasiswa Digital | Kartu Tanda Mahasiswa dengan QR untuk verifikasi keaslian |
| 🖨️ Cetak PDF & Ekspor CSV | Laporan seluruh atau per program studi, dan data yang bisa dibuka di Excel |
| 🏫 Program Studi | Kelola program studi dengan pencarian kode, nama, atau fakultas |
| 🛡️ Hak Akses & Riwayat | Hanya admin yang dapat menghapus data dan melihat riwayat aktivitas |
| 👤 Profil & Keamanan | Perbarui nama, email, dan password |
| 🌙 Mode Gelap | Tampilan gelap yang dapat diaktifkan kapan saja |

---

## 💻 Teknologi

PHP 8.3+, Laravel 13, Laravel Breeze, MySQL, Blade, Bootstrap 5, Tailwind CSS, Alpine.js, Chart.js, laravel-dompdf, dan Vite.

---

## 📸 Tampilan Aplikasi

> Semua tangkapan layar menggunakan data contoh.

### Halaman Login

Pintu masuk aplikasi. Pengguna mengisi email dan password, lalu menekan **Masuk Sekarang**. Tersedia opsi *Ingat Saya*, lupa password, dan pendaftaran akun.

![Halaman Login](docs/screenshots/01-login.png)

### Dashboard

Menampilkan **tren pendaftaran mahasiswa** per bulan, panel **Aksi Cepat** (tambah mahasiswa dan ekspor CSV), serta kartu ringkasan dengan perbandingan terhadap tahun lalu.

![Dashboard](docs/screenshots/02-dashboard.png)

### Statistik Program Studi

Di bawah kartu ringkasan terdapat grafik batang jumlah mahasiswa per program studi, persentase tiap prodi, dan grafik jenis kelamin.

![Statistik Program Studi](docs/screenshots/03-statistik.png)

### Tambah Mahasiswa

Form untuk mengisi NIM, nama, program studi, jenis kelamin, tanggal lahir, telepon, email, dan alamat.

![Tambah Mahasiswa](docs/screenshots/04-tambah.png)

### Data Mahasiswa

Daftar mahasiswa dengan pencarian NIM atau nama, filter program studi, tombol aksi di tiap baris, **Print PDF**, dan **Ekspor CSV**.

![Data Mahasiswa](docs/screenshots/05-data.png)

### Detail Mahasiswa

Informasi lengkap satu mahasiswa, dengan tombol **Edit** dan **Kartu Mahasiswa**.

![Detail Mahasiswa](docs/screenshots/06-detail.png)

### Kartu Tanda Mahasiswa

Kartu digital yang bisa dicetak. **QR** di kartu mengarah ke halaman verifikasi publik yang hanya menampilkan NIM, nama, dan prodi.

![Kartu Tanda Mahasiswa](docs/screenshots/07-kartu.png)

### Laporan PDF

Laporan mengikuti filter yang dipilih. Contoh ini memuat mahasiswa Teknik Informatika.

![Laporan PDF](docs/screenshots/08-pdf.png)

### Pencarian Cepat

Tekan **Ctrl/Cmd + K**, ketik nama atau NIM, lalu tekan Enter untuk langsung membuka datanya.

![Pencarian Cepat](docs/screenshots/09-cari.png)

### Program Studi

Daftar program studi beserta fakultas dan jumlah mahasiswanya.

![Program Studi](docs/screenshots/10-prodi.png)

### Riwayat Aktivitas

Khusus **admin**: mencatat siapa menambah, mengubah, atau menghapus data, beserta waktunya.

![Riwayat Aktivitas](docs/screenshots/11-riwayat.png)

### Profil

Memperbarui nama dan email serta mengganti password.

![Profil](docs/screenshots/12-profile.png)

### Mode Gelap

Tampilan gelap yang diaktifkan lewat tombol di bagian atas.

![Mode Gelap](docs/screenshots/13-gelap.png)

---

## 🚀 Instalasi

> **Prasyarat:** PHP, Composer, Node.js & NPM, serta database (misalnya MySQL).

```bash
# 1. Clone repository
git clone https://github.com/<username>/<nama-repo>.git
cd <nama-repo>

# 2. Install dependensi
composer install
npm install

# 3. Salin file environment dan generate key
cp .env.example .env
php artisan key:generate
```

Atur koneksi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan dengan migrasi dan jalankan aplikasi:

```bash
# 4. Migrasi database
php artisan migrate
# (opsional) data contoh, termasuk akun admin@sim.test (password: password)
php artisan db:seed

# 5. Jalankan aplikasi
npm run dev
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser, lalu daftar akun melalui halaman `/register`.

---

## 🗂️ Struktur Data Mahasiswa

| Kolom | Keterangan |
| --- | --- |
| NIM | Nomor induk mahasiswa |
| Nama | Nama lengkap mahasiswa |
| Program Studi | Teknik Informatika, Sistem Informasi, atau Teknik Elektro |
| Jenis Kelamin | Laki-laki / Perempuan |
| Tanggal Lahir | Tanggal lahir mahasiswa |
| Telepon | Nomor telepon aktif |
| Email | Alamat email mahasiswa |
| Alamat | Alamat tempat tinggal |

---

## 👥 Tim Pengembang

| Nama | NIM |
| --- | --- |
| Muhammad Ikbal | 202412008 |
| Achmad Gibran | 202412003 |
| Mosyarofah | 202412032 |
| Vanesa Gladisya Mamanua | 202412021 |
| Sarmila | 202312080 |

---

<p align="center">Dibuat dengan menggunakan Laravel</p>