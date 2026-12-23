# Product Requirements Document (PRD)
# Portal Resmi Universitas Negeri Banjarmasin (UNIBAN)

| Informasi | Keterangan |
| :--- | :--- |
| **Nama Proyek** | Portal Institusi Universitas Negeri Banjarmasin (UNIBAN) |
| **Mahasiswa** | Akhmad Fadilah |
| **NIM** | C050425003 |
| **Nomor Project** | Project 1 (Universitas Negeri) |
| **Modul Khusus** | Kalender Akademik dengan Filter Semester (`academic_events`) |
| **Mata Kuliah** | Praktik Web (Semester III — Sistem Informasi Kota Cerdas) |
| **Dosen Pengampu** | Arifin Noor Asyikin |

---

## 1. Ringkasan Eksekutif & Tujuan
**Portal Universitas Negeri Banjarmasin (UNIBAN)** adalah aplikasi web profil dan layanan informasi akademik resmi bagi perguruan tinggi negeri fiktif/studi kasus di Banjarmasin. Portal ini menyajikan informasi institusi kepada masyarakat, calon mahasiswa, dosen, dan mahasiswa aktif melalui halaman publik yang responsif, serta menyediakan panel manajemen terproteksi berbasis peran (*Role-Based Access Control* / RBAC) untuk mengelola konten dan kalender akademik kampus.

### Tujuan Utama
1. Menyediakan pusat informasi resmi UNIBAN yang mudah diakses publik tanpa login dan tampil rapi di perangkat mobile (`360 px`) maupun desktop (`1366 px`).
2. Menyediakan **Modul Khusus Kalender Akademik (`academic_events`)** yang memudahkan pengunjung memantau jadwal kegiatan akademik dan memfilternya berdasarkan **semester** (serta tahun akademik dan kategori kegiatan).
3. Menyediakan sistem pengelolaan konten (CRUD) berbasis peran (`admin` dan `editor`) yang aman dengan validasi sisi server, paginasi, slug unik, dan uji otomatis.
4. Menerapkan alur pengembangan modern dari perancangan PRD, desain antarmuka (Google Stitch + MCP Antigravity IDE), implementasi Laravel 13, migrasi ke PostgreSQL & Storage Supabase, hingga *deployment* online di Vercel.

---

## 2. Pengguna & Persona
1. **Pengunjung Publik (Tamu / Mahasiswa / Calon Mahasiswa / Orang Tua)**
   - Mengakses informasi kampus, berita, pengumuman, program studi, fasilitas, dan jadwal kalender akademik berdasarkan filter semester tanpa perlu login.
2. **Editor Konten (`editor`)**
   - Staf humas atau staf akademik yang bertugas memperbarui berita, pengumuman, dan jadwal pada Kalender Akademik (`academic_events`), tanpa memiliki hak mengakses manajemen akun pengguna atau konfigurasi inti kampus.
3. **Administrator (`admin`)**
   - Pengelola utama sistem yang memiliki akses penuh ke seluruh modul, termasuk manajemen akun pengguna (`admin`/`editor`), pengaturan profil kampus (hero, sambutan rektor, visi-misi, footer), program studi, fasilitas, berita, pengumuman, dan kalender akademik.

---

## 3. Ruang Lingkup Fitur Publik (Tanpa Login)

### 3.1 Halaman Beranda (`/`)
Memuat seluruh komponen dasar portal secara terstruktur dan responsif:
1. **Header & Navigasi:** Logo/nama UNIBAN, menu ke bagian/halaman utama (Beranda, Tentang/Visi-Misi, Program Studi, Fasilitas, Berita & Pengumuman, Kalender Akademik), serta tautan Masuk/Dashboard di pojok kanan (menu hamburger interaktif menggunakan Alpine.js di layar `360 px`).
2. **Hero Section:** Judul utama, subjudul singkat identitas UNIBAN, tombol aksi (*call-to-action*) ke Program Studi dan Kalender Akademik, serta gambar latar/ilustrasi kampus.
3. **Sambutan Rektor:** Foto Rektor, nama dan jabatan, serta ringkasan pesan sambutan pimpinan universitas.
4. **Visi dan Misi:** Tampilan jelas Visi, poin-poin Misi, dan nilai utama Universitas Negeri Banjarmasin.
5. **Cuplikan Kalender Akademik (Modul Khusus):** Menampilkan beberapa agenda akademik terdekat beserta tautan langsung ke halaman Kalender Akademik lengkap.
6. **Program Studi Unggulan:** Kartu ringkas program studi beserta jenjang dan akreditasi, dengan tautan ke halaman daftar Program Studi.
7. **Berita & Pengumuman Terbaru:** Masing-masing menampilkan item terbaru yang berstatus terbit beserta tautan ke halaman daftar/detail masing-masing.
8. **Fasilitas Kampus:** Sorotan fasilitas utama kampus (perpustakaan, laboratorium, gedung kuliah, layanan mahasiswa) lengkap dengan foto.
9. **Footer:** Alamat kampus di Banjarmasin, kontak resmi (email/telepon), tautan cepat menu portal, dan hak cipta UNIBAN.

### 3.2 Halaman Publik Modul Khusus: Kalender Akademik (`/kalender-akademik`)
- Menampilkan seluruh agenda kalender akademik berstatus terbit dari tabel `academic_events`, diurutkan kronologis berdasarkan tanggal mulai (`start_date`).
- **Filter Semester (Wajib):** Pengunjung dapat memfilter kegiatan berdasarkan **Semester** (`Ganjil`, `Genap`, `Antara/Pendek`, atau `Semua Semester`), **Tahun Akademik** (misal `2026/2027`), serta **Kategori Kegiatan** (`Registrasi`, `Perkuliahan`, `Ujian`, `Wisuda`, `Libur Akademik`) dan kotak pencarian kata kunci.
- Menggunakan kombinasi parameter URL (`GET`) untuk paginasi & filter server-side serta interaksi UI yang halus dengan **Alpine.js** (misal tab semester/dropdown responsif dan modal/panel detail agenda).
- Mendukung halaman detail kegiatan akademik (`/kalender-akademik/{slug}`) atau tampilan detail ringkas berbasis slug unik, lengkap dengan rentang tanggal, semester, tahun akademik, kategori, dan deskripsi.
- Mendukung paginasi jika data melebihi batas per halaman.

### 3.3 Halaman Berita (`/berita` & `/berita/{slug}`)
- Daftar berita kampus dengan pencarian judul, paginasi server-side, gambar thumbnail, tanggal terbit, dan nama penulis.
- Halaman detail berita diakses melalui **slug unik** (`/berita/{slug}`), menampilkan konten lengkap berita serta daftar berita terkait lainnya.

### 3.4 Halaman Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)
- Daftar pengumuman resmi dengan penanda pengumuman penting (*pinned*), pencarian, dan paginasi.
- Halaman detail pengumuman diakses melalui **slug unik** (`/pengumuman/{slug}`).

### 3.5 Halaman Program Studi (`/program-studi` & `/program-studi/{slug}`)
- Daftar program studi dengan filter jenjang (`D3`, `D4`, `S1`, `S2`) atau fakultas dan paginasi.
- Menampilkan nama prodi, fakultas, jenjang, akreditasi, gelar lulusan, dan deskripsi program studi.

### 3.6 Halaman Fasilitas (`/fasilitas`)
- Daftar fasilitas kampus lengkap dengan foto, kategori, lokasi gedung, dan deskripsi, dilengkapi paginasi.

---

## 4. Ruang Lingkup Fitur Admin & Autentikasi

### 4.1 Autentikasi (`/login`, `/logout`, `/dashboard`)
- Halaman login menggunakan email dan kata sandi dengan proteksi `@csrf`, regenerasi session setelah login (`session()->regenerate()`), pembatasan percobaan login (`throttle:5,1`), dan pesan kesalahan seragam agar tidak membocorkan email terdaftar.
- Logout menggunakan method `POST`, menghapus session (`invalidate()`), dan membuat ulang token CSRF.
- Tidak ada halaman registrasi publik; akun hanya dibuat oleh `admin`.
- **Dashboard (`/dashboard`):**
  - Jika login sebagai `admin`: menampilkan ringkasan jumlah pengguna per role, jumlah berita, pengumuman, program studi, fasilitas, dan agenda kalender akademik.
  - Jika login sebagai `editor`: menampilkan ringkasan konten editorial (berita, pengumuman, dan agenda kalender akademik) serta pintasan cepat menuju modul yang diizinkan.

### 4.2 Modul Panel Manajemen
1. **Manajemen Pengguna (`/admin/users`) — Khusus `admin`**
   - Daftar pengguna dengan filter role dan paginasi.
   - Tambah, ubah, dan hapus akun (`name`, `email`, `role`, `password`).
   - Aturan keamanan: admin tidak boleh menghapus akunnya sendiri atau menurunkan role akunnya sendiri; validasi password minimal 8 karakter dengan konfirmasi saat buat akun (opsional saat edit).
2. **Pengaturan Portal & Profil Universitas (`/admin/pengaturan`) — Khusus `admin`**
   - Mengelola konten **Hero** (judul, subjudul, teks tombol, gambar hero), **Sambutan Rektor** (nama, jabatan, isi sambutan, foto rektor), **Visi–Misi**, dan informasi **Footer** (alamat, telepon, email, deskripsi singkat).
3. **CRUD Program Studi (`/admin/program-studi`) — Khusus `admin`**
   - Tambah, ubah, cari, paginasi, dan hapus data program studi beserta validasi slug unik.
4. **CRUD Fasilitas (`/admin/fasilitas`) — Khusus `admin`**
   - Tambah, ubah, cari, paginasi, dan hapus data fasilitas beserta unggahan gambar.
5. **CRUD Berita (`/admin/berita`) — `admin` & `editor`**
   - Tambah, ubah, cari, paginasi, terbitkan/jadikan draft, unggah gambar sampul, dan hapus berita; slug dibuat unik otomatis dan tetap terjaga keunikannya saat pembaruan.
6. **CRUD Pengumuman (`/admin/pengumuman`) — `admin` & `editor`**
   - Tambah, ubah, cari, paginasi, atur status penting (*pinned*) dan terbit/draft, unggah gambar pendukung opsional, serta hapus pengumuman dengan slug unik.
7. **CRUD Kalender Akademik (`/admin/kalender-akademik`) — `admin` & `editor` *(Modul Khusus)***
   - Tambah, ubah, filter berdasarkan **semester/tahun akademik**, paginasi, dan hapus data pada tabel `academic_events`.
   - Validasi tanggal selesai harus sama dengan atau setelah tanggal mulai (`after_or_equal:start_date`), validasi semester (`Ganjil`, `Genap`, `Pendek`), dan slug unik.

---

## 5. Matriks Hak Akses (RBAC)
Perlindungan hak akses wajib ditegakkan di **sisi server** menggunakan middleware autentikasi (`auth`) dan middleware peran (`role:admin` serta `role:admin,editor`), bukan hanya menyembunyikan menu di tampilan antarmuka.

| Fitur / Modul | Publik (Tamu) | Editor (`editor`) | Admin (`admin`) |
| :--- | :---: | :---: | :---: |
| Halaman publik (Beranda, Berita, Pengumuman, Prodi, Fasilitas, Kalender Akademik + filter semester) | Ya | Ya | Ya |
| Login & Logout | Login (Tamu) / Logout (Auth) | Ya | Ya |
| Dashboard | Tidak (Redirect `/login`) | Ya (Ringkasan konten) | Ya (Ringkasan penuh) |
| CRUD Berita (`/admin/berita`) | Tidak | **Ya** | **Ya** |
| CRUD Pengumuman (`/admin/pengumuman`) | Tidak | **Ya** | **Ya** |
| CRUD Kalender Akademik `academic_events` (`/admin/kalender-akademik`) | Tidak | **Ya** | **Ya** |
| CRUD Program Studi (`/admin/program-studi`) | Tidak | **Ditolak (`403`)** | **Ya** |
| CRUD Fasilitas (`/admin/fasilitas`) | Tidak | **Ditolak (`403`)** | **Ya** |
| Pengaturan Portal (Hero, Sambutan, Visi-Misi, Footer) | Tidak | **Ditolak (`403`)** | **Ya** |
| Manajemen Pengguna (`/admin/users`) | Tidak | **Ditolak (`403`)** | **Ya** |

---

## 6. Rancangan Data & Skema Database
Sesuai syarat teknis, sistem memiliki **6 tabel utama selain `users`** (melebihi syarat minimal 4 tabel utama selain `users`), termasuk tabel modul khusus **`academic_events`**.

### 6.1 `users` (Tabel Pengguna)
- `id` (PK)
- `name` (string, 150)
- `email` (string, unique)
- `password` (string, hashed)
- `role` (string, 20 — nilai: `'admin'`, `'editor'`, default `'editor'`)
- `remember_token`, `timestamps`

### 6.2 `portal_settings` (Tabel Pengaturan Portal Dasar)
- `id` (PK)
- `university_name` (string, default `'Universitas Negeri Banjarmasin'`)
- `university_abbr` (string, 20, default `'UNIBAN'`)
- `hero_title` (string, 200)
- `hero_subtitle` (text)
- `hero_image` (string, nullable — path gambar lokal/Supabase Storage)
- `rector_name` (string, 150)
- `rector_position` (string, 150)
- `rector_greeting` (text)
- `rector_photo` (string, nullable — path gambar)
- `vision` (text)
- `mission` (text)
- `address` (text)
- `phone` (string, 50, nullable)
- `email` (string, 150, nullable)
- `footer_description` (text, nullable)
- `timestamps`

### 6.3 `news` (Tabel Berita)
- `id` (PK)
- `user_id` (FK -> `users.id`, `nullOnDelete`)
- `title` (string, 200)
- `slug` (string, unique)
- `excerpt` (text, nullable)
- `content` (text)
- `thumbnail` (string, nullable — path gambar)
- `is_published` (boolean, default `true`)
- `published_at` (timestamp, nullable)
- `timestamps`

### 6.4 `announcements` (Tabel Pengumuman)
- `id` (PK)
- `user_id` (FK -> `users.id`, `nullOnDelete`)
- `title` (string, 200)
- `slug` (string, unique)
- `category` (string, 50, default `'Umum'`)
- `content` (text)
- `image` (string, nullable — path gambar opsional)
- `is_pinned` (boolean, default `false`)
- `is_published` (boolean, default `true`)
- `published_at` (timestamp, nullable)
- `timestamps`

### 6.5 `study_programs` (Tabel Program Studi)
- `id` (PK)
- `name` (string, 150)
- `slug` (string, unique)
- `faculty` (string, 150)
- `degree_level` (string, 20 — `'D3'`, `'D4'`, `'S1'`, `'S2'`)
- `accreditation` (string, 50 — `'Unggul'`, `'Baik Sekali'`, `'Baik'`, `'A'`, `'B'`)
- `description` (text)
- `is_active` (boolean, default `true`)
- `timestamps`

### 6.6 `facilities` (Tabel Fasilitas)
- `id` (PK)
- `name` (string, 150)
- `slug` (string, unique)
- `category` (string, 100)
- `location` (string, 150, nullable)
- `description` (text)
- `image` (string, nullable — path gambar)
- `is_active` (boolean, default `true`)
- `timestamps`

### 6.7 `academic_events` (Tabel Modul Khusus: Kalender Akademik)
- `id` (PK)
- `user_id` (FK -> `users.id`, `nullOnDelete`)
- `title` (string, 200)
- `slug` (string, unique)
- `academic_year` (string, 20 — contoh: `'2026/2027'`)
- `semester` (string, 20 — nilai: `'Ganjil'`, `'Genap'`, `'Pendek'`)
- `category` (string, 50 — contoh: `'Registrasi'`, `'Perkuliahan'`, `'Ujian'`, `'Wisuda'`, `'Libur'`)
- `start_date` (date)
- `end_date` (date)
- `description` (text, nullable)
- `is_published` (boolean, default `true`)
- `timestamps`

---

## 7. Kebutuhan Teknis & Arsitektur
1. **Stack Wajib:**
   - Backend & View: Laravel 13, Blade, Tailwind CSS, Alpine.js.
   - Database Tahap Lokal: MySQL (melalui Laragon).
   - Database & Storage Tahap Online: PostgreSQL di Supabase (dengan **Data API dinonaktifkan**) dan **Supabase Storage** untuk penyimpanan berkas gambar unggahan.
   - Deployment: Vercel (terhubung dengan repositori GitHub tanpa file `.env` maupun kunci rahasia).
2. **Kompatibilitas Lintas Database (MySQL & PostgreSQL):**
   - Seluruh migration dan query Eloquent wajib kompatibel dengan MySQL maupun PostgreSQL (hindari sintaks SQL spesifik MySQL di migration/query).
3. **Validasi & Keamanan:**
   - Semua form memakai validasi di server, proteksi `@csrf`, auto-escape `{{ }}` untuk mencegah XSS, serta penanganan `403.blade.php` yang jelas.
   - Slug harus unik dan otomatis menangani duplikasi judul jika diperlukan.
   - Unggahan gambar divalidasi (format gambar & batas ukuran maksimal 2 MB).
4. **Responsivitas:**
   - Antarmuka publik dan admin wajib tertata rapi tanpa horizontal overflow pada lebar layar **`360 px` (mobile)** dan **`1366 px` (desktop)**.
5. **Pengujian Otomatis:**
   - Minimal **5 feature test** dengan PHPUnit (`php artisan test`), termasuk pengujian eksplisit yang membuktikan akun `editor` mendapat respons **`403 Forbidden`** saat mengakses rute manajemen pengguna (`/admin/users`).

---

## 8. Kriteria Selesai (*Definition of Done*)
Proyek dinyatakan selesai apabila seluruh poin berikut terpenuhi:
1. Dokumen `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`, prompt frontend, dan prompt backend tersusun lengkap di folder proyek.
2. Desain antarmuka portal UNIBAN telah dibuat di Google Stitch, direvisi minimal 2 kali, dan diekspor ke folder `design/` melalui MCP Stitch di Antigravity IDE.
3. Proyek Laravel 13 terinisialisasi dengan Git dan seluruh halaman publik (Hero, Sambutan, Berita, Pengumuman, Visi–Misi, Program Studi, Fasilitas, Footer, serta Modul Khusus Kalender Akademik dengan filter semester) berfungsi responsif pada `360 px` dan `1366 px`.
4. Panel admin berfungsi dengan 2 role (`admin` dan `editor`), seluruh tabel utama (`portal_settings`, `news`, `announcements`, `study_programs`, `facilities`, `academic_events`, `users`) memiliki migration, seeder, validasi server, paginasi, dan slug unik.
5. `php artisan test` lulus semua dengan minimal **5 feature test**, termasuk bukti bahwa `editor` ditolak `403` saat mengakses manajemen pengguna.
6. Database berhasil dimigrasikan ke PostgreSQL Supabase (`php artisan migrate --seed` berhasil), Data API Supabase dinonaktifkan, dan unggahan gambar berjalan di Supabase Storage.
7. Aplikasi berhasil di-deploy ke Vercel, seluruh fitur publik dan admin teruji online, serta laporan PDF (`Laporan_UAS_WEB_AKHMAD_FADILAH_C050425003.pdf`), repositori GitHub (tanpa `.env`/secret), dan video demo YouTube (5–8 menit) siap dikumpulkan.
