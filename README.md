# ARISMA – Company Profile Website & CMS

Website Company Profile PT. Arisma Smart Solution merupakan aplikasi berbasis web yang dikembangkan untuk menampilkan informasi perusahaan sekaligus menyediakan Content Management System (CMS) agar admin dapat mengelola konten website dengan lebih mudah.

Project ini dikembangkan menggunakan Laravel dengan pendekatan monolith, menggunakan Blade sebagai template engine dan Tailwind CSS untuk membangun tampilan antarmuka yang responsif.

## 📌 Tentang Project

Website ini bertujuan untuk memberikan informasi mengenai profil perusahaan, bidang usaha, produk, layanan, galeri, dan informasi kontak perusahaan.

Selain halaman publik, website ini dilengkapi dengan CMS yang memungkinkan admin mengelola konten website melalui halaman dashboard.

## ✨ Fitur Utama

### Halaman Publik
- Beranda
- Tentang Kami
- Bidang Usaha
- Produk
- Layanan
- Galeri
- Kontak

### Content Management System (CMS)
- Dashboard Admin
- Pengelolaan konten halaman website
- Pengelolaan informasi perusahaan
- Pengelolaan produk dan layanan
- Pengelolaan galeri
- Pengaturan tampilan konten website
- Pengelolaan CTA dan Footer

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP 8.5.11 | Bahasa pemrograman backend |
| Laravel 13 | Framework backend |
| MySQL | Database |
| Blade | Template engine Laravel |
| Tailwind CSS 4 | Framework CSS |
| Alpine.js | Interaksi pada frontend |
| JavaScript | Bahasa pemrograman frontend |
| Vite | Build tool frontend |
| Laravel Breeze | Autentikasi login dan logout |
| Composer | Dependency manager PHP |
| Node.js | Runtime JavaScript |
| NPM | Package manager JavaScript |
| Git & GitHub | Version control dan penyimpanan repository |

## 💻 Tools Pengembangan

- Visual Studio Code
- Laragon
- Browser Google Chrome
- Terminal PowerShell
- GitHub

## 📂 Struktur Project

```text
arisma/
├── app/
│   ├── Helpers/
│   ├── Http/
│   ├── Models/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## ⚙️ Instalasi dan Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/WulanMariska/arisma-company-profile.git
```

### 2. Masuk ke Folder Project

```bash
cd arisma-company-profile
```

### 3. Install Dependency Laravel

```bash
composer install
```

### 4. Buat File Environment

Salin file `.env.example` menjadi `.env`.

```bash
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Buat database MySQL, kemudian sesuaikan konfigurasi database pada file `.env`.

Contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arisma_db
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Jalankan Migration

```bash
php artisan migrate
```

### 8. Install Dependency Frontend

```bash
npm install
```

### 9. Build Frontend

```bash
npm run build
```

### 10. Buat Storage Link

```bash
php artisan storage:link
```

### 11. Jalankan Laravel

```bash
php artisan serve
```

Buka website melalui browser:

```text
http://127.0.0.1:8000
```

## 🏗️ Arsitektur Pengembangan

Project ini menggunakan pola pengembangan Laravel Monolith dengan beberapa prinsip:

- **Service Pattern:** Logika bisnis dan query database dikelola melalui Service.
- **Thin Controller:** Controller bertugas menangani request dan response.
- **Form Request:** Validasi input dikelola menggunakan Form Request.
- **UploadHelper:** Proses upload file menggunakan helper yang telah disediakan.
- **Blade Components:** Komponen tampilan digunakan kembali agar struktur UI lebih konsisten.

## 📌 Catatan

- File `.env` tidak disertakan dalam repository demi keamanan konfigurasi aplikasi.
- Folder `vendor` dan `node_modules` tidak disertakan karena dapat dibuat kembali melalui Composer dan NPM.
- Database MySQL dan data hasil upload perlu disiapkan secara terpisah ketika project dijalankan di lingkungan baru.
- Pastikan konfigurasi database sudah sesuai sebelum menjalankan migration.

## 👩‍💻 Developer

**Project:** Arisma Company Profile Website & CMS  
**Company:** PT. Arisma Smart Solution  
**Repository:** [arisma-company-profile](https://github.com/WulanMariska/arisma-company-profile)

---

Developed as part of an internship project.