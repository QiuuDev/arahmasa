# ArahMasa: Sistem Pakar Analisis Minat Bakat

Aplikasi web sistem pakar berbasis **PHP Native** dan **MySQL** untuk menganalisis minat dan bakat pengguna menggunakan metode **Certainty Factor (CF)**, dilengkapi panel admin untuk pengelolaan basis pengetahuan.

## Fitur Utama

- **Autentikasi & Role Pengguna:** halaman registrasi (`register.php`), login (`login.php`), logout (`logout.php`), dan proteksi sesi (`functions/auth.php`).
- **Kuesioner Analisis Minat (`diagnosa.php`):** menampilkan daftar gejala dari database dengan 5 tingkat keyakinan pengguna (*Tidak Tahu 20%* hingga *Sangat Yakin 100%*).
- **Perhitungan Certainty Factor (`functions/cf_algoritma.php`):** memproses bobot keyakinan pengguna terhadap aturan pakar untuk menghasilkan rekomendasi minat utama pada `hasil.php`.
- **Riwayat Analisis (`riwayat.php`):** menyimpan dan menampilkan hasil analisis sebelumnya milik pengguna.
- **Panel Admin (`admin/`):** manajemen CRUD untuk data gejala (`gejala.php`), kategori minat (`minat.php`), dan aturan/bobot pakar (`rules.php`).

## Tech Stack

- **Backend:** PHP Native (MySQLi Object-Oriented)
- **Database:** MySQL (`db_minat_bakat`)
- **Frontend:** HTML, Tailwind CSS, JavaScript

## Struktur Proyek

```text
arahmasa/
├── index.php               # Halaman utama / dashboard pengguna
├── diagnosa.php            # Form kuesioner analisis minat
├── hasil.php               # Tampilan hasil perhitungan Certainty Factor
├── riwayat.php             # Riwayat diagnosa pengguna
├── login.php / register.php / logout.php
├── seed_admin.php          # Skrip inisialisasi akun admin awal
├── admin/                  # Panel admin (index, gejala, minat, rules)
├── config/database.php     # Konfigurasi koneksi MySQL
├── functions/              # Helper auth, CRUD, dan algoritma CF (cf_algoritma.php)
└── layouts/                # Komponen UI (head, header, navbar, sidebar, footer)
```

## Cara Menjalankan

1. Letakkan folder proyek ke dalam direktori server lokal (misalnya `htdocs/arahmasa` pada XAMPP atau `www/arahmasa` pada Laragon).
2. Buat database MySQL bernama `db_minat_bakat` dan siapkan tabel basis pengetahuan (`pakar_gejala`, minat, rules, users, dan riwayat) sesuai kebutuhan.
3. Sesuaikan konfigurasi host, username, password, dan nama database di `config/database.php`.
4. Jalankan `seed_admin.php` sekali di lokal jika perlu membuat akun admin awal (jangan ekspos file ini di server produksi).
5. Akses melalui browser di `http://localhost/arahmasa`.

---

Proyek oleh [Muhammad Qodri (@QiuuDev)](https://github.com/QiuuDev)
