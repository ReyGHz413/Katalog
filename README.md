# <img src="https://raw.githubusercontent.com/Tarikul-Islam-Anik/Animated-Fluent-Emojis/master/Emojis/Objects/Camera%20with%20Flash.png" alt="Camera" width="40" /> Galeri Foto Produk - UKK 2026

<p align="left">
  <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" />
</p>

> **Platform Manajemen Katalog Digital** yang dirancang dengan prinsip *Minimalist UI* untuk performa maksimal. Dikembangkan khusus untuk Uji Kompetensi Keahlian (UKK) SMKN 11 Malang.

---

## 🚀 Fitur Unggulan
Aplikasi ini menerapkan sistem **Role-Based Access Control (RBAC)** dengan fitur:
- [x] **Multi-Role Auth**: Login berbeda untuk Admin & User.
- [x] **CRUD Expert**: Manajemen foto produk lengkap dengan hapus otomatis file di storage.
- [x] **Interaction**: Sistem komentar antar pengguna pada setiap produk.

---

## 🏛️ Arsitektur & Database

### Struktur Relasi (ERD)
Sistem ini menggunakan relasi database yang dinormalisasi untuk menjaga integritas data.

<p align="center">
  <img width="539" height="519" alt="Image" src="https://github.com/user-attachments/assets/5275d662-6853-4a9d-a595-d627a29acec3" />
</p>



### 📊 Data Dictionary
| Tabel | Primary Key | Foreign Key | Fungsi |
| :--- | :--- | :--- | :--- |
| `users` | `id` | - | Autentikasi & Role |
| `fotos` | `id` | `user_id` | Katalog Produk |
| `komentarfotos` | `id` | `photo_id`, `user_id` | Interaksi User |

---

## 🖼️ Dokumentasi Visual (Output)

### 🔐 Autentikasi
Antarmuka Login dan Register yang bersih dan simpel.
<p align="center">
  <img width="1919" height="926" alt="Image" src="https://github.com/user-attachments/assets/88c055dc-6746-4e62-8455-56174e7f1e2a" /> 
</p>

### 📱 Dashboard (User & Admin)
Grid produk yang responsif untuk berbagai ukuran layar.
<p align="center">
  <img width="1919" height="917" alt="Image" src="https://github.com/user-attachments/assets/515d306b-0fc6-4145-b384-1a53fc90bd1a" />
  <img width="1919" height="919" alt="Image" src="https://github.com/user-attachments/assets/b6e015be-3146-4183-9f6a-198404d3f850" />
  <img width="1919" height="916" alt="Image" src="https://github.com/user-attachments/assets/f8177976-2b41-4ca0-8f70-9a90500b9b47" />
</p>

### 🛠️ Panel Manajemen & Form (Admin Only)
Kontrol penuh bagi administrator untuk mengelola konten galeri.
<p align="center">
  <img width="1919" height="920" alt="Image" src="https://github.com/user-attachments/assets/ec2a46fd-65e9-4f64-adff-64ca05645fe9" />
  <img width="1919" height="922" alt="Image" src="https://github.com/user-attachments/assets/01c67dc6-33b7-4bd3-9ea4-cee56c731b72" />
  <img width="1919" height="926" alt="Image" src="https://github.com/user-attachments/assets/1ea3ed0b-9e2c-498a-9168-55a251e4578b" />
</p>

---

## ⚙️ Instalasi Cepat
Cukup 4 langkah untuk menjalankan aplikasi di komputer lokal:

```bash
# 1. Clone Repositori
git clone [https://github.com/ReyGHz413/Katalog](https://github.com/ReyGHz413/Katalog) && cd katalog

# 2. Persiapan Environment
composer install && cp .env.example .env && php artisan key:generate

# 3. Migrasi Database & Storage
php artisan migrate && php artisan storage:link

# 4. Jalankan Aplikasi
php artisan serve
