# AGENTS.md — Panduan Kerja Agen AI untuk Proyek Portal UNIBAN

File ini menjadi acuan wajib bagi seluruh agen coding (Antigravity IDE, OpenCode, dan asisten AI lainnya) saat merancang, menulis kode, menguji, dan memelihara proyek **Portal Universitas Negeri Banjarmasin (UNIBAN)**.

---

## 1. Identitas & Konteks Proyek
- **Nama Aplikasi:** Portal Resmi Universitas Negeri Banjarmasin (UNIBAN)
- **Pemilik Proyek:** Akhmad Fadilah (`C050425003`) — Project 1
- **Sumber Kebenaran Spesifikasi:** Selalu rujuk [docs/PRD.md](docs/PRD.md) sebelum membuat atau mengubah skema tabel, rute, maupun hak akses.
- **Modul Khusus Pembeda:** Kalender Akademik dengan Filter Semester menggunakan tabel **`academic_events`**.

---

## 2. Stack Teknologi Wajib
- **Framework:** Laravel 13 (PHP 8.3+)
- **Templating & Styling:** Blade + Tailwind CSS (via Vite)
- **Interaktivitas Frontend:** Alpine.js (navigasi mobile, filter/tab interaktif kalender akademik, dropdown, modal konfirmasi)
- **Database:**
  - Pengembangan lokal: MySQL
  - Produksi / Cloud: PostgreSQL di Supabase (Data API nonaktif)
  - Pengujian otomatis (`php artisan test`): SQLite in-memory / testing DB
- **Penyimpanan Gambar:** Sistem abstraksi layanan upload sehingga mudah beralih dari penyimpanan lokal ke **Supabase Storage**
- **Hosting Produksi:** Vercel

---

## 3. Aturan Arsitektur & Konvensi Kode
1. **Ikuti Pola MVC Laravel 13:**
   - Rute web didefinisikan rapi di `routes/web.php` menggunakan *named routes* dan *route group* (`prefix`, `middleware`, `name`).
   - Logika request dipusatkan di Controller (`app/Http/Controllers/`) atau sub-folder `Admin/` sesuai kejelasan struktur.
   - Validasi input wajib dilakukan di sisi server (Form Request atau `$request->validate(...)`), termasuk aturan `Rule::unique(...)->ignore($id)` saat pembaruan data agar slug/email milik sendiri tidak tertolak.
2. **Eloquent & Performa Query:**
   - Definisikan `$fillable`, `casts()`, dan relasi Eloquent (`belongsTo`, `hasMany`) dengan tepat pada semua Model.
   - Gunakan *eager loading* (`with(...)` atau `load(...)`) saat menampilkan relasi (misalnya penulis berita/pengumuman/kalender akademik) untuk mencegah *N+1 Query Problem*.
   - Gunakan `paginate()` dengan `withQueryString()` pada daftar berita, pengumuman, program studi, fasilitas, kalender akademik, dan manajemen pengguna.
3. **Kompatibilitas Penuh MySQL & PostgreSQL:**
   - **Dilarang** memakai fungsi atau tipe SQL khusus MySQL (seperti `ENUM` yang sulit diubah, `YEAR()`, `FIELD()`, atau raw SQL ber-backtick `` ` ``) di migration atau query.
   - Gunakan `string()` dengan validasi `Rule::in([...])` di level aplikasi untuk kolom bertipe pilihan seperti `role`, `semester`, `degree_level`, dan `category`.
   - Pastikan query pencarian memakai `LIKE` / `ILIKE` atau pola yang aman di MySQL, PostgreSQL, dan SQLite (atau gunakan operator case-insensitive sesuai driver bila perlu).
4. **Slug Unik:**
   - Semua konten publik (`news`, `announcements`, `study_programs`, `facilities`, `academic_events`) memiliki kolom `slug` unik yang aman untuk URL (`Str::slug`) serta terjamin keunikannya.

---

## 4. Aturan Keamanan & RBAC (Wajib Diperiksa)
1. **Dua Role Resmi:**
   - `admin`: akses penuh seluruh modul, termasuk manajemen pengguna (`/admin/users`), pengaturan portal, program studi, fasilitas, berita, pengumuman, dan kalender akademik (`academic_events`).
   - `editor`: hanya boleh mengakses dashboard editorial serta CRUD **Berita**, **Pengumuman**, dan **Kalender Akademik (`academic_events`)**.
2. **Penegakan Hak Akses di Server:**
   - Wajib gunakan middleware `auth` dan `RoleMiddleware` (`role:admin`, `role:admin,editor`) yang didaftarkan di `bootstrap/app.php`.
   - Menyembunyikan menu di Blade saja **tidak cukup**. Setiap endpoint terlarang bagi `editor` (terutama `/admin/users` dan modul non-editorial) wajib mengembalikan HTTP **403 Forbidden** menggunakan halaman `resources/views/errors/403.blade.php`.
   - `admin` dilarang menghapus atau menurunkan role akunnya sendiri.
3. **Keamanan Umum & Rahasia:**
   - **JANGAN PERNAH** menaruh kredensial, API key, token Supabase, atau `.env` ke dalam repositori Git atau kode sumber. Gunakan `.env` dan pastikan `.env` selalu ada di `.gitignore`.
   - Jangan pernah menggunakan `Hash::make()` pada model `User` jika sudah memakai cast `'password' => 'hashed'` (menghindari *double hashing*).
   - Selalu gunakan `{{ $var }}` di Blade agar aman dari XSS, `@csrf` pada semua form mutasi (`POST`, `PUT`, `PATCH`, `DELETE`), serta `throttle:5,1` pada route `POST /login`.

---

## 5. Aturan Frontend, Desain & Responsivitas
1. **Kesesuaian dengan Desain:**
   - Mengacu pada hasil desain Google Stitch yang telah diekspor ke folder `design/` sebelum mengimplementasikan tampilan Blade + Tailwind CSS.
2. **Responsivitas Wajib:**
   - Uji dan pastikan seluruh halaman publik maupun admin bebas dari overflow horizontal dan tetap nyaman dibaca pada lebar **`360 px` (mobile)** dan **`1366 px` (desktop)**.
3. **Alpine.js:**
   - Gunakan Alpine.js untuk komponen interaktif ringan seperti menu navigasi mobile, filter/tab semester interaktif pada Kalender Akademik, alert/toast yang dapat ditutup, serta modal/konfirmasi atau preview upload.

---

## 6. Aturan Pengujian (`php artisan test`)
- Setiap fitur utama wajib disertai **Feature Test** di `tests/Feature/`.
- Minimal terdapat **5 feature test** yang berjalan lulus tanpa error, wajib mencakup:
  1. Halaman publik (beranda, detail slug unik, paginasi) dapat diakses tanpa login.
  2. Filter semester pada modul khusus Kalender Akademik (`academic_events`) menampilkan data sesuai semester yang dipilih.
  3. Tamu yang belum login diarahkan ke `/login` saat membuka halaman dashboard/admin, dan login berhasil/gagal bekerja semestinya.
  4. Role `admin` dapat mengakses manajemen pengguna dan CRUD modul penuh, sedangkan role **`editor` ditolak dengan status `403 Forbidden` saat mengakses manajemen pengguna (`/admin/users`)**.
  5. Role `editor` dapat mengelola konten yang diizinkan di PRD (berita, pengumuman, kalender akademik) dan validasi server menolak input tidak valid.
- Pada test yang merender view Vite, gunakan `$this->withoutVite()` di `setUp()` serta trait `RefreshDatabase`.

---

## 7. Dokumentasi Prompt & Kebersihan Proyek
- Setiap prompt penting (desain, frontend, backend) wajib disimpan di folder `docs/` sebagai bukti proses pengerjaan ujian.
- Jangan meninggalkan kode mati, route duplikat, atau kredensial hardcoded.
- Setiap kode yang dihasilkan harus bersih, mudah dibaca, dan dipahami sepenuhnya oleh pemilik proyek agar siap dijelaskan saat sesi demo dan tanya jawab.
