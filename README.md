# 🎓 SmartLink Ecosystem

**SmartLink** adalah platform ekosistem alumni modern berbasis PHP MVC yang dirancang untuk mempererat koneksi, berbagi peluang karir melalui Peta Kerja, dan menjadi wadah diskusi teknis bagi komunitas alumni.

---

## 📸 Key Visuals & UI
- **Branding**: Menggunakan palet warna *Slate 900* dan *Amber 500* untuk kesan profesional dan premium.
- **Smart Avatar**: Sistem inisial otomatis berbasis huruf pertama nama pengguna.
- **Native Integration**: Mendukung Web Share API dan URL Schemes (tel:, mailto:) untuk pengalaman mobile-first.

---

## 🚀 Fitur Utama

### 1. 💼 Peta Kerja (Job Board)
* Pencarian lowongan kerja berdasarkan kata kunci, perusahaan, atau lokasi.
* Detail gaji yang transparan dan daftar keahlian (*skills*) yang dibutuhkan.
* Tombol "Lamar Sekarang" yang terintegrasi langsung ke sistem email perusahaan.

### 2. 💬 Forum Diskusi
* Kategori diskusi yang terorganisir (Lowongan, Diskusi Teknis, dll).
* Fitur interaksi: Like (dengan haptic feedback) dan Share (Native HP Share).
* Snippet konten otomatis untuk menjaga kerapian tata letak.

### 3. 📂 Direktori Alumni
* Pencarian rekan alumni berdasarkan angkatan dan tempat kerja.
* Profil yang menampilkan total prestasi dan jumlah postingan.

### 4. 📚 Pusat Bantuan (Docs)
* Layout khusus dengan sidebar navigasi untuk Panduan Komunitas, Kebijakan Privasi, dan FAQ.
* Halaman bantuan terperinci untuk manajemen akun dan moderasi forum.


### 5. 🔐 Admin Panel (New!)
Aplikasi ini menyediakan Panel Administrasi khusus bagi pengelola untuk mengontrol seluruh data di balik layar:
* Manajemen Konten: Kontrol penuh atas postingan forum, kategori, dan komentar untuk menjaga kualitas diskusi.
* Skill & Karier: Menghubungkan kebutuhan keahlian spesifik dengan lowongan kerja aktif melalui fitur Skill Perusahaan.
* Database Alumni: Mengelola biodata, riwayat pendidikan, pengalaman kerja, hingga prestasi alumni.
* Master Data: Manajemen jurusan dan daftar keahlian (master skills) yang dinamis.
---

## 🛠️ Tech Stack

| Komponen | Teknologi |
| :--- | :--- |
| **Backend** | PHP 8.2+ (Pure MVC Pattern) |
| **Database** | MySQL 8.0 |
| **Frontend** | Tailwind CSS 3.0+ |
| **Icons** | Lucide Icons (Dynamic Injection) |
| **Typography** | Plus Jakarta Sans |
| **Integrasi** | Web Share API & Vibrate API |

---

## 📂 Struktur Direktori

```text
SmartLink/
├── app/
│   ├── controllers/    # Handler navigasi & logika bisnis (inc. Admin Controller)
│   ├── core/           # Inti framework MVC (App, Controller, Database)
│   ├── models/         # Blueprint data & Query SQL (CRUD Logic)
│   └── views/          # Template PHP
│       ├── admin/      # View khusus Panel Manajemen
│       ├── layouts/    # Layout Header/Footer (Main, Admin, Docs, Auth)
│       └── ...         # View per modul (Job, Forum, Profile)
├── public/
│   ├── img/            # Gambar upload
│   └── .htaccess       # URL Clean Routing
└── README.md
```

## ⚙️ Instalasi & Konfigurasi

1. **Clone repository ke mesin Anda**
```bash
$ git clone https://github.com/XyStar123123/SmartLink/users
```

2. **Impor Database**
  - Buka phpMyAdmin.
  - Buat database baru bernama smartlink.
  - Impor file smartlink.sql yang tersedia di folder root.

3. **Konfigurasi URL**
```text
Edit file app/core/Constants.php:
```
```php
define('BASEURL', 'http://localhost/SmartLink/public');
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'smartlink');
```

4. **Akses Admin Panel**
```text
Login ke area admin dapat dilakukan melalui:
```

- URL: http://localhost/smartlink/admin/public/auth
- Akun: Gunakan akun admin yang terdaftar di tabel admin

## 🛡️ Panduan Komunitas
```text
Kami menjunjung tinggi profesionalisme. Setiap alumni diwajibkan:
```
1. **Menggunakan bahasa yang sopan.**
2. **Tidak menyebarkan konten SARA/Politik.**
3. **Memastikan info lowongan kerja di Peta Kerja adalah valid.**

## 📄 Lisensi
```text
Distribusi di bawah MIT License. Dibuat untuk tujuan pengembangan komunitas pendidikan.
```

## 📝 Build with ❤️ by SmartLink Team