# Prompt Frontend — Portal Universitas Negeri Banjarmasin (UNIBAN)

Dokumen ini berisi prompt implementasi antarmuka (Blade, Tailwind CSS, Alpine.js) yang diturunkan dari `docs/PRD.md`, `AGENTS.md`, dan ekspor desain Google Stitch di folder `design/` untuk **Akhmad Fadilah (`C050425003`)**.

---

## Prompt Utama Implementasi Frontend (Laravel 13 + Blade + Tailwind CSS + Alpine.js)

```text
Berdasarkan docs/PRD.md, AGENTS.md, dan referensi desain di folder design/ (DESIGN.md, design/screens/*, design/components/*), implementasikan seluruh lapisan antarmuka (Blade views, layout, Tailwind CSS v4 tokens, dan Alpine.js) untuk Portal Resmi Universitas Negeri Banjarmasin (UNIBAN):

1. Desain Sistem & Aset:
   - Terapkan token warna dari design/DESIGN.md pada resources/css/app.css (@theme):
     * Primary Deep Academic Navy: #0F2A4A (hover #173151)
     * Accent Warm Amber Gold: #D97706 dan #F59E0B
     * Surface Soft Slate: #F8FAFC, Card: #FFFFFF, Border: #E2E8F0 / #CBD5E1
   - Gunakan font Plus Jakarta Sans (Google Fonts) dengan tabular-nums untuk angka tanggal, statistik, dan tabel.
   - Integrasikan Alpine.js di resources/js/app.js untuk interaktivitas ringan (menu hamburger mobile, dropdown/tabs filter, modal konfirmasi hapus, dan preview upload gambar).

2. Layout Publik (resources/views/layouts/app.blade.php):
   - Navbar sticky dengan logo & nama UNIBAN, menu (Beranda, Visi & Misi, Program Studi, Fasilitas, Berita, Pengumuman, Kalender Akademik), serta tombol Login / Dashboard.
   - Responsif sempurna pada lebar 360px (menu drawer/hamburger Alpine.js, tanpa horizontal overflow) dan 1366px (max-w-7xl).
   - Footer institusi lengkap dengan alamat Banjarmasin, email, telepon, dan hak cipta UNIBAN.

3. Halaman Publik (Tanpa Login):
   - Beranda (/): Hero section dengan gambar kampus, Sambutan Rektor, Visi & Misi, Cuplikan Kalender Akademik (dengan filter cepat semester via Alpine.js/GET), Program Studi Unggulan, Berita & Pengumuman terbaru, dan Fasilitas Kampus.
   - Kalender Akademik (/kalender-akademik & /kalender-akademik/{slug}): Modul Khusus dengan filter Semester (Semua, Ganjil, Genap, Pendek), Tahun Akademik, Kategori, pencarian kata kunci, badge status kategori, serta paginasi.
   - Berita (/berita & /berita/{slug}): Daftar berita dengan pencarian, kartu responsif, paginasi, dan detail artikel lengkap dengan berita terkait.
   - Pengumuman (/pengumuman & /pengumuman/{slug}): Daftar pengumuman dengan penanda Penting (Pinned), pencarian, paginasi, dan halaman detail.
   - Program Studi (/program-studi & /program-studi/{slug}): Daftar prodi dengan filter jenjang (D3, D4, S1, S2), akreditasi, dan halaman detail.
   - Fasilitas (/fasilitas): Daftar fasilitas kampus dengan kategori, lokasi, foto, dan paginasi.

4. Layout & Halaman Admin (resources/views/layouts/admin.blade.php):
   - Sidebar navigasi responsif (collapsible drawer di mobile 360px menggunakan Alpine.js) yang menampilkan menu sesuai role:
     * admin: Dashboard, Berita, Pengumuman, Kalender Akademik, Program Studi, Fasilitas, Pengaturan Portal, Manajemen Pengguna.
     * editor: Dashboard, Berita, Pengumuman, Kalender Akademik.
   - Halaman Login (/login), Dashboard (/dashboard), serta tabel & form CRUD dengan flash message sukses/error, validasi input jelas, konfirmasi hapus, dan halaman error 403.blade.php yang informatif.
```
