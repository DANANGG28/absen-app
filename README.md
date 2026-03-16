<div align="center">
  <h1>🎓 Aplikasi Absensi Kelas</h1>
  <p>Sistem manajemen kehadiran kelas berbasis web yang dibangun dengan Laravel 12. Menawarkan pengalaman manajemen data presensi yang praktis dengan kontrol akses berbasis peran (Role-Based Access Control) yang disesuaikan untuk kebutuhan ekosistem kelas sekolah.</p>
</div>

---

## 🚀 Fitur Utama

- **Sistem Autentikasi Mandiri**: Login aman dengan enkripsi kata sandi yang kuat.
- **Manajemen Pengguna (Multi-Role)**:
    - 👔 **Superadmin (Wali Kelas)**: Memiliki kendali penuh terhadap manajemen pengguna, serta mengawasi rekapitulasi data kehadiran harian/bulanan.
    - 📝 **Admin (Sekretaris Kelas)**: Mengelola absensi harian dan memperbarui status siswa (Hadir, Izin, Sakit, Alpha).
    - 🎓 **Siswa (Student)**: Melihat rekapitulasi kehadiran pribadi secara transparan.
- **Antarmuka Intuitif**: UI yang dirancang agar mudah digunakan oleh seluruh tingkat staf akademis secara responsif (Mobile Friendly).
- **Laporan & Rekapitulasi Cepat**: Menghasilkan insight instan performa/kehadiran kelas.

---

## 🛠️ Teknologi yang Digunakan

Aplikasi ini dirancang menggunakan stack pengembangan modern terkini:

- **Framework PHP**: [Laravel 12](https://laravel.com)
- **Database**: MySQL/MariaDB
- **Frontend/Styling**: HTML5, CSS3, (Tailwind CSS/Bootstrap - *disesuaikan*)
- **Bahasa**: PHP 8.2+

---

## 📦 Instalasi & Menjalankan Project

Jika kamu ingin menjalankan project ini di komputer lokal, ikuti langkah-langkah di bawah ini:

### Persyaratan Minimum
- PHP 8.2 atau lebih baru
- Composer (Package manager PHP)
- MySQL / MariaDB Server (misalkan lewat XAMPP, Laragon, atau native)

### Langkah-langkah
1. **Clone repositori**
   ```bash
   git clone https://github.com/DANANGG28/absen-app.git
   cd absen-app
   ```
2. **Install depedensi**
   ```bash
   composer install
   ```
3. **Konfigurasi Lingkungan (Environment)**
   Mendapatkan salinan dari file `.env.example` ke `.env`
   ```bash
   cp .env.example .env
   ```
4. **Generate App Key**
   ```bash
   php artisan key:generate
   ```
5. **Konfigurasi Database**
   Buka file `.env` di text editor kamu, sesuaikan bagian database-nya dengan kredensial lokalmu:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_kamu
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. **Jalankan Migrasi dan Database Seeder** (Jika ada)
   Ini digunakan untuk membuat struktur tabel dan mengisi data *dummy* pengguna (Wali Kelas / Sekretaris):
   ```bash
   php artisan migrate --seed
   ```
7. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Aplikasi kini dapat dikunjungi di browser kesayangan kamu melalui link: `http://localhost:8000`

---

## 🤝 Kontribusi

Saran, kontribusi, dan pengajuan isu (Bug reports/Feature Requests) dipersilahkan lewat halaman *Issues* repositori ini.

---
<div align="center">
Dibuat dengan ❤️ untuk kemudahan pencatatan kehadiran. © 2026.
</div>
