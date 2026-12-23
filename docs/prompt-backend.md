# Prompt Backend — Portal Universitas Negeri Banjarmasin (UNIBAN)

Dokumen ini berisi prompt implementasi backend (Migration, Model, Seeder, Middleware RBAC, Controller, Validasi, Storage, dan Feature Test) yang diturunkan dari `docs/PRD.md` dan `AGENTS.md` untuk **Akhmad Fadilah (`C050425003`)**.

---

## Prompt Utama Implementasi Backend (Laravel 13 + RBAC + MySQL/PostgreSQL + Feature Test)

```text
Berdasarkan docs/PRD.md dan AGENTS.md, implementasikan seluruh arsitektur backend Laravel 13 untuk Portal Resmi Universitas Negeri Banjarmasin (UNIBAN) dengan ketentuan berikut:

1. Skema Database & Kompatibilitas MySQL + PostgreSQL:
   - Pastikan seluruh migration menggunakan tipe standar Laravel (string, text, boolean, date, timestamp, foreignId) tanpa ENUM spesifik MySQL maupun raw query ber-backtick agar berjalan mulus di MySQL (Laragon) dan PostgreSQL (Supabase).
   - Tabel yang dibuat:
     * users: tambahkan kolom role (string 20, default 'editor').
     * portal_settings: konfigurasi hero, sambutan rektor, visi, misi, alamat, telepon, email, footer_description.
     * news: user_id (FK nullOnDelete), title, slug (unique), excerpt, content, thumbnail, is_published, published_at.
     * announcements: user_id (FK nullOnDelete), title, slug (unique), category, content, image, is_pinned, is_published, published_at.
     * study_programs: name, slug (unique), faculty, degree_level, accreditation, description, is_active.
     * facilities: name, slug (unique), category, location, description, image, is_active.
     * academic_events (Modul Khusus): user_id (FK nullOnDelete), title, slug (unique), academic_year, semester ('Ganjil', 'Genap', 'Pendek'), category, start_date, end_date, description, is_published.

2. Model, Relasi & Slug Unik:
   - User: atribut role pada $fillable / #[Fillable], casts password => 'hashed', helper isAdmin() & isEditor(). Hindari double-hash saat seeding/CRUD.
   - Eager loading with('user') pada News, Announcement, dan AcademicEvent untuk mencegah N+1 query.
   - Helper pembuatan slug unik otomatis (menangani judul duplikat dengan suffix angka) pada create dan update.

3. Autentikasi & RBAC Server-Side:
   - AuthController: GET /login, POST /login (throttle:5,1, session()->regenerate()), POST /logout (invalidate & regenerateToken). Tidak ada registrasi publik.
   - RoleMiddleware ('role'): didaftarkan di bootstrap/app.php. Jika user tidak memiliki role yang diizinkan, kembalikan HTTP 403 (resources/views/errors/403.blade.php).
   - Matriks akses:
     * admin & editor: /dashboard, /admin/berita, /admin/pengumuman, /admin/kalender-akademik.
     * khusus admin (editor wajib ditolak 403): /admin/users, /admin/pengaturan, /admin/program-studi, /admin/fasilitas.
   - Proteksi UserController: admin tidak dapat menghapus akunnya sendiri atau menurunkan role-nya sendiri.

4. Controller, Validasi Server & Upload Gambar:
   - Validasi ketat di server (Rule::in, Rule::unique()->ignore($id), after_or_equal:start_date untuk academic_events, image max:2048).
   - Paginasi server-side menggunakan ->paginate()->withQueryString() agar filter semester/pencarian tetap terjaga.
   - Abstraksi penyimpanan gambar (MediaStorageService) agar mendukung disk lokal (public/storage) sekaligus siap menggunakan Supabase Storage (S3/REST) saat deploy online di Vercel.

5. Seeder & Pengujian Otomatis (Feature Tests):
   - DatabaseSeeder mengisi akun awal (admin & editor), PortalSetting UNIBAN, 6+ Berita, 5+ Pengumuman, 6+ Program Studi, 5+ Fasilitas, dan 10+ AcademicEvent lintas semester (Ganjil, Genap, Pendek).
   - Minimal 5 Feature Test pada tests/Feature/ menggunakan RefreshDatabase dan $this->withoutVite(), termasuk pengujian eksplisit bahwa akun editor mendapat status 403 saat mengakses /admin/users.
```
