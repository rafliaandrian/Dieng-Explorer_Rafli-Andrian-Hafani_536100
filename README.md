<p align="center">
  <img src="https://img.icons8.com/fluency/96/mountain.png" width="90" alt="Dieng Explorer Logo">
</p>

<h1 align="center">🏔️ Dieng Explorer</h1>

<p align="center">
  <b>Sistem Informasi Geografis Pariwisata Dataran Tinggi Dieng</b><br>
  Discover the Highland of Dieng
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat&logo=laravel&logoColor=white">
  <img src="https://img.shields.io/badge/PostgreSQL-PostGIS-336791?style=flat&logo=postgresql&logoColor=white">
  <img src="https://img.shields.io/badge/Leaflet.js-Map-199900?style=flat&logo=leaflet&logoColor=white">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap&logoColor=white">
  <img src="https://img.shields.io/badge/License-MIT-blue?style=flat">
</p>

---

## 📖 Tentang Proyek

**Dieng Explorer** adalah aplikasi WebGIS (Web-based Geographic Information System) yang dirancang untuk memetakan dan mengelola data pariwisata di kawasan Dataran Tinggi Dieng, Jawa Tengah. Aplikasi ini dikembangkan sebagai tugas responsi mata kuliah **Pemrograman Geospasial Web Lanjut (PGWL)**, Program Studi D4 Sistem Informasi Geografis, Universitas Gadjah Mada.

Pengguna dapat memetakan **titik wisata**, **jalur wisata**, dan **kawasan wisata** secara interaktif, lengkap dengan kategori, deskripsi, dan dokumentasi foto — semuanya tersimpan dalam database spasial PostgreSQL + PostGIS.

---

## ✨ Fitur Utama

- 🗺️ **Peta Interaktif** — digitasi titik, jalur, dan kawasan wisata langsung di peta menggunakan Leaflet.js & Leaflet Draw
- ⌨️ **Input Koordinat Manual** — tambahkan titik wisata dengan mengisi koordinat latitude/longitude secara langsung
- 🏷️ **Kategori Wisata** — klasifikasi data:
  - Titik: Destinasi Wisata, Penginapan, Kuliner, Tempat Ibadah, Fasilitas Umum
  - Jalur: Jalur Pendakian, Jalur Kendaraan
- ✏️ **Edit Geometri** — geser titik, garis, dan poligon langsung di peta saat mengedit data
- 📊 **Tabel Data** — rekap seluruh data wisata dengan fitur pencarian & paginasi (DataTables)
- 🔐 **Autentikasi** — sistem login & register menggunakan Laravel Breeze
- 📸 **Upload Foto** — dokumentasi visual untuk setiap data wisata
- 🧭 **Legenda Peta & Lokasi Saya** — navigasi peta dengan legenda kategori dan deteksi lokasi pengguna (geolocation)
- 📱 **Responsif** — tampilan menyesuaikan perangkat desktop maupun mobile
- 📈 **Dashboard Statistik** — grafik jumlah data per kategori menggunakan Chart.js

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| [Laravel 12](https://laravel.com) | Backend framework (PHP) |
| [PostgreSQL + PostGIS](https://postgis.net) | Database spasial |
| [Leaflet.js](https://leafletjs.com) + Leaflet Draw | Peta interaktif & digitasi |
| [Bootstrap 5](https://getbootstrap.com) | UI framework |
| [Laravel Breeze](https://laravel.com/docs/starter-kits) | Autentikasi (login & register) |
| [DataTables](https://datatables.net) | Tabel data interaktif |
| [Chart.js](https://www.chartjs.org) | Visualisasi grafik statistik |
| [Font Awesome](https://fontawesome.com) | Ikon |

---

## 📂 Struktur Data

| Layer | Geometry | Atribut |
|---|---|---|
| Titik Wisata | Point | nama, kategori, deskripsi, foto |
| Jalur Wisata | LineString | nama, kategori, deskripsi, foto |
| Kawasan Wisata | Polygon | nama, deskripsi, foto |

---

## 🚀 Instalasi & Menjalankan Proyek

### Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM
- PostgreSQL dengan ekstensi PostGIS

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/username/dieng-explorer.git
cd dieng-explorer

# 2. Install dependency PHP
composer install

# 3. Install dependency JavaScript
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate
```

### Konfigurasi Database

Buat database baru di PostgreSQL dan aktifkan ekstensi PostGIS:

```sql
CREATE DATABASE webgis_dieng;
CREATE EXTENSION IF NOT EXISTS postgis;
```

Sesuaikan konfigurasi `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=webgis_dieng
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

### Migrasi & Jalankan

```bash
# Jalankan migrasi database
php artisan migrate

# Buat symbolic link untuk storage
php artisan storage:link

# Build asset frontend
npm run build

# Jalankan server
php artisan serve
```

Buka aplikasi di **http://localhost:8000**

---

## 👤 Profil Pengembang

**Rafli Andrian Hafani**
D4 Sistem Informasi Geografis — Angkatan 2024
Universitas Gadjah Mada
Mata Kuliah: Pemrograman Geospasial Web Lanjut (PGWL)

---

## 📄 Lisensi

Proyek ini dibuat untuk keperluan tugas akademik dan bersifat open-source untuk pembelajaran.

---

<p align="center">Made with 🏔️ for Dataran Tinggi Dieng</p>
