# Daily Notes

Aplikasi jurnal pribadi dan pencatatan harian berbasis web yang modern, responsif, dan aman, dibangun menggunakan Laravel dan Tailwind CSS.

---

## Overview

**Daily Notes** adalah aplikasi berbasis web yang dirancang untuk membantu pengguna mendokumentasikan pengalaman, pemikiran, dan aktivitas harian mereka. Dengan antarmuka pengguna yang bersih dan intuitif, aplikasi ini memungkinkan pengguna mengelola catatan secara aman, melacak suasana hati (mood), mengelompokkan kategori entri, serta meninjau catatan masa lalu dengan mudah.

---

## Features

- **Autentikasi Aman**: Fitur bawaan untuk pendaftaran, masuk, pengaturan ulang kata sandi, serta pengelolaan profil pengguna yang didukung oleh Laravel Breeze.
- **CRUD Catatan**: Membuat, membaca, memperbarui, dan menghapus catatan dengan mudah.
- **Kategori & Pelacakan Suasana Hati (Mood)**: Mengelompokkan catatan ke dalam kategori tertentu (seperti Pribadi, Pekerjaan, dll.) serta mencatat suasana hati harian Anda (misalnya: 😄, 😐, 😢).
- **Pencarian & Filter**: Mencari catatan secara instan berdasarkan judul atau isi kontennya.
- **Statistik Dasbor**: Widget ringkas yang menampilkan total catatan yang telah ditulis dan catatan yang dibuat hari ini.
- **Antarmuka Responsif**: Desain modern dan elegan menggunakan Tailwind CSS, yang sepenuhnya responsif di perangkat desktop maupun seluler.

---

## System Architecture

Aplikasi ini mengikuti pola arsitektur Model-View-Controller (MVC):

- **Models**:
  - `User`: Mengelola data autentikasi dan profil pengguna.
  - `Note`: Representasi dari entri catatan harian. Terhubung dengan model `User` melalui relasi *one-to-many* (`User` memiliki banyak `Notes`).
- **Views**: Dibuat menggunakan Laravel Blade templates, Tailwind CSS, dan Alpine.js.
- **Controllers**:
  - `NoteController`: Mengatur pembuatan, pengambilan, pembaruan, dan penghapusan catatan harian.
  - `ProfileController`: Mengatur pengeditan profil dan penghapusan akun pengguna.

---

## Tech Stack

- **Backend**: [Laravel](https://laravel.com/) (PHP)
- **Frontend**: [Tailwind CSS](https://tailwindcss.com/), [Alpine.js](https://alpinejs.dev/)
- **Build Tool**: [Vite](https://vite.dev/)
- **Database**: MySQL / MariaDB (atau driver database lain yang didukung Laravel)

---

## Installation

Ikuti langkah-langkah di bawah ini untuk memasang proyek ini di komputer lokal Anda:

1. **Klon Repositori**
   ```bash
   git clone <repository-url>
   cd daily-notes
   ```

2. **Pasang Dependensi**
   * Pasang paket Composer (PHP):
     ```bash
     composer install
     ```
   * Pasang paket NPM (JS/CSS):
     ```bash
     npm install
     ```

3. **Konfigurasi Lingkungan (Environment)**
   * Salin file `.env.example` dan ubah namanya menjadi `.env`:
     ```bash
     cp .env.example .env
     ```
   * Buat application key baru:
     ```bash
     php artisan key:generate
     ```
   * Atur konfigurasi database Anda di dalam file `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=daily_notes
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Jalankan Migrasi Database**
   Jalankan migrasi untuk membuat tabel-tabel database yang diperlukan:
   ```bash
   php artisan migrate
   ```

5. **Jalankan Aplikasi**
   * Jalankan server lokal Laravel:
     ```bash
     php artisan serve
     ```
   * Jalankan Vite untuk kompilasi aset frontend:
     ```bash
     npm run dev
     ```

6. **Akses Aplikasi Web**
   Buka peramban (browser) Anda dan akses alamat `http://127.0.0.1:8000`.
