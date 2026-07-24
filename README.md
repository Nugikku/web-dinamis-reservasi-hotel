<div align="center">

# 🏨 ReserHotel

### Sistem Reservasi Hotel Berbasis Web

[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.x-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)](https://codeigniter.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

🌐 **Live Demo:** [reservasihotel-nugroho.infinityfreeapp.com](https://reservasihotel-nugroho.infinityfreeapp.com/)

</div>

---

## 📋 Daftar Isi

- [Tentang Proyek](#-tentang-proyek)
- [Fitur](#-fitur)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Struktur Proyek](#-struktur-proyek)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi & Konfigurasi](#-instalasi--konfigurasi)
- [Penggunaan](#-penggunaan)
- [Lisensi](#-lisensi)

---

## 🏨 Tentang Proyek

**ReserHotel** adalah aplikasi web dinamis untuk sistem manajemen dan reservasi hotel yang dibangun menggunakan framework **CodeIgniter 4**. Aplikasi ini memungkinkan tamu hotel untuk melihat ketersediaan kamar, melakukan reservasi secara online, dan mengelola pemesanan mereka — sementara admin dapat mengelola seluruh operasional hotel dari satu dasbor terpusat.

---

## ✨ Fitur

### 👤 Fitur Pengguna (Tamu)
- 🔐 Registrasi & Login akun
- 🛏️ Melihat daftar & detail kamar yang tersedia
- 📅 Melakukan reservasi kamar secara online
- 💳 Proses pembayaran reservasi
- 🧾 Cetak invoice/bukti pembayaran (PDF)
- 📊 Dasbor pengguna — riwayat reservasi

### 🛠️ Fitur Admin
- 📈 Dasbor admin dengan ringkasan data
- 🛏️ Manajemen data kamar (CRUD)
- 📋 Manajemen reservasi tamu
- 👥 Manajemen pengguna/akun tamu
- 📄 Laporan reservasi

### 🌐 Fitur Umum
- 🏠 Halaman beranda yang informatif
- 🏊 Halaman informasi fasilitas hotel
- 📞 Halaman kontak

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|-----------|-----------|
| **PHP 8.1+** | Bahasa pemrograman server-side |
| **CodeIgniter 4** | Framework PHP MVC |
| **MySQL** | Database management system |
| **HTML5 / CSS3** | Struktur & tampilan halaman |
| **JavaScript** | Interaktivitas halaman |
| **Composer** | Dependency manager PHP |

---

## 📁 Struktur Proyek

```
reserhotel/
├── app/
│   ├── Config/          # Konfigurasi aplikasi
│   ├── Controllers/     # Logika kontrol (Admin, Auth, Kamar, dll.)
│   ├── Models/          # Model database (Kamar, Reservasi, User, dll.)
│   ├── Views/           # Tampilan halaman (UI)
│   │   ├── admin/       # View khusus admin
│   │   └── ...
│   ├── Filters/         # Middleware autentikasi
│   └── Helpers/         # Fungsi pembantu
├── public/              # Entry point & asset publik
├── writable/            # Cache, log, session (auto-generated)
├── .env.example         # Contoh konfigurasi environment
├── composer.json        # Dependensi PHP
└── README.md
```

---

## ⚙️ Persyaratan Sistem

- **PHP** versi `8.1` atau lebih tinggi
- **MySQL** versi `5.7` atau lebih tinggi
- **Composer**
- Ekstensi PHP yang harus aktif:
  - `intl`
  - `mbstring`
  - `mysqlnd`
  - `json`

---

## 🚀 Instalasi & Konfigurasi

### 1. Clone Repository

```bash
git clone https://github.com/Nugikku/web-dinamis-reservasi-hotel.git
cd web-dinamis-reservasi-hotel
```

### 2. Install Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
# Salin file contoh konfigurasi
cp .env.example .env
```

Lalu edit file `.env` sesuai konfigurasi lokal Anda:

```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost/reserhotel/public/'

database.default.hostname = localhost
database.default.database = db_reserhotel
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 4. Import Database

Import file SQL ke database MySQL Anda:

```bash
mysql -u root -p db_reserhotel < database/db_reserhotel.sql
```

Atau melalui phpMyAdmin:
1. Buat database baru bernama `db_reserhotel`
2. Import file `database/db_reserhotel.sql`

### 5. Jalankan Aplikasi

```bash
php spark serve
```

Akses aplikasi di: `http://localhost:8080`

---

## 🔑 Penggunaan

### Akses Admin
Setelah import database, login sebagai admin menggunakan akun yang tersedia di file SQL.

| Role | URL |
|------|-----|
| **Tamu / User** | `/login` |
| **Admin** | `/login` → diarahkan ke dasbor admin |

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

---

<div align="center">

Dibuat dengan ❤️ menggunakan **CodeIgniter 4**

🌐 [Live Demo](https://reservasihotel-nugroho.infinityfreeapp.com/)

</div>

---
---

<div align="center">

# 🏨 ReserHotel

### Web-Based Hotel Reservation System

[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.x-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)](https://codeigniter.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

🌐 **Live Demo:** [reservasihotel-nugroho.infinityfreeapp.com](https://reservasihotel-nugroho.infinityfreeapp.com/)

</div>

---

## 📋 Table of Contents

- [About The Project](#-about-the-project)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Project Structure](#-project-structure)
- [System Requirements](#-system-requirements)
- [Installation & Setup](#-installation--setup)
- [Usage](#-usage)
- [License](#-license-1)

---

## 🏨 About The Project

**ReserHotel** is a dynamic web application for hotel management and reservation, built using the **CodeIgniter 4** framework. The application allows hotel guests to browse available rooms, make online reservations, and manage their bookings — while administrators can manage all hotel operations from a centralized dashboard.

---

## ✨ Features

### 👤 User (Guest) Features
- 🔐 Account registration & login
- 🛏️ Browse available rooms and view room details
- 📅 Make online room reservations
- 💳 Process reservation payments
- 🧾 Print invoice / payment receipt (PDF)
- 📊 User dashboard — reservation history

### 🛠️ Admin Features
- 📈 Admin dashboard with data summary
- 🛏️ Room data management (CRUD)
- 📋 Guest reservation management
- 👥 User/guest account management
- 📄 Reservation reports

### 🌐 General Features
- 🏠 Informative homepage
- 🏊 Hotel facilities information page
- 📞 Contact page

---

## 🛠️ Tech Stack

| Technology | Description |
|-----------|------------|
| **PHP 8.1+** | Server-side programming language |
| **CodeIgniter 4** | PHP MVC framework |
| **MySQL** | Database management system |
| **HTML5 / CSS3** | Page structure & styling |
| **JavaScript** | Page interactivity |
| **Composer** | PHP dependency manager |

---

## 📁 Project Structure

```
reserhotel/
├── app/
│   ├── Config/          # Application configuration
│   ├── Controllers/     # Control logic (Admin, Auth, Kamar, etc.)
│   ├── Models/          # Database models (Kamar, Reservasi, User, etc.)
│   ├── Views/           # Page views (UI)
│   │   ├── admin/       # Admin-specific views
│   │   └── ...
│   ├── Filters/         # Authentication middleware
│   └── Helpers/         # Helper functions
├── public/              # Entry point & public assets
├── writable/            # Cache, logs, sessions (auto-generated)
├── .env.example         # Example environment configuration
├── composer.json        # PHP dependencies
└── README.md
```

---

## ⚙️ System Requirements

- **PHP** version `8.1` or higher
- **MySQL** version `5.7` or higher
- **Composer**
- Required PHP extensions:
  - `intl`
  - `mbstring`
  - `mysqlnd`
  - `json`

---

## 🚀 Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Nugikku/web-dinamis-reservasi-hotel.git
cd web-dinamis-reservasi-hotel
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
# Copy the example configuration file
cp .env.example .env
```

Then edit the `.env` file to match your local configuration:

```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost/reserhotel/public/'

database.default.hostname = localhost
database.default.database = db_reserhotel
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 4. Import the Database

Import the SQL file into your MySQL database:

```bash
mysql -u root -p db_reserhotel < database/db_reserhotel.sql
```

Or via phpMyAdmin:
1. Create a new database named `db_reserhotel`
2. Import the file `database/db_reserhotel.sql`

### 5. Run the Application

```bash
php spark serve
```

Access the app at: `http://localhost:8080`

---

## 🔑 Usage

### Admin Access
After importing the database, log in as admin using the credentials available in the SQL file.

| Role | URL |
|------|-----|
| **Guest / User** | `/login` |
| **Admin** | `/login` → redirected to admin dashboard |

---

## 📄 License

This project is licensed under the [MIT License](LICENSE).

---

<div align="center">

Made with ❤️ using **CodeIgniter 4**

🌐 [Live Demo](https://reservasihotel-nugroho.infinityfreeapp.com/)

</div>
