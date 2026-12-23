# Prompt Desain UI — Portal Universitas Negeri Banjarmasin (UNIBAN)

Dokumen ini berisi prompt terstruktur yang diturunkan dari `docs/PRD.md` untuk dijalankan di **Google Stitch** (Tugas 4), kemudian direvisi minimal dua kali dan diekspor ke folder `design/` melalui MCP Stitch di Antigravity IDE (Tugas 6).

---

## A. Panduan Identitas Visual & Tata Letak
- **Institusi:** Universitas Negeri Banjarmasin (UNIBAN) — Perguruan tinggi negeri modern yang berakar di Kalimantan Selatan (kota seribu sungai) dengan visi riset, inovasi kota cerdas, dan pengabdian masyarakat.
- **Palet Warna:**
  - Primer: Deep Academic Navy (`#0F2A4A`) — wibawa akademik, bersih, dan terpercaya.
  - Aksen: Warm Gold / Amber (`#D97706` / `#F59E0B`) — prestise, sorotan tombol CTA, dan penanda semester aktif.
  - Netral & Latar: Soft Slate/Off-White (`#F8FAFC`), Putih (`#FFFFFF`), Teks Gelap (`#0F172A`), Teks Sekunder (`#475569`).
- **Tipografi:** Modern sans-serif yang mudah dibaca (`Plus Jakarta Sans` atau `Inter`), dengan kontras hierarki heading yang jelas.
- **Target Viewport:** Desain harus responsif dan rapi untuk tampilan **Desktop (`1366px` lebar)** dan **Mobile (`360px` lebar)**.

---

## B. Prompt Utama untuk Google Stitch (Salin & Jalankan)

> **Prompt 1 — Halaman Utama Publik (Beranda Portal UNIBAN)**
>
> Design a modern, authoritative, and clean university portal landing page in Indonesian for **"Universitas Negeri Banjarmasin (UNIBAN)"**.
>
> Visual style: Deep Academic Navy (`#0F2A4A`) primary color, Warm Amber Gold (`#D97706`) accents, crisp white cards on a light `#F8FAFC` background, clear typography (`Plus Jakarta Sans`), clean spacing, and accessible contrast. Designed to look crisp at `1366px` desktop width and responsive down to `360px` mobile width.
>
> Include these exact sections from top to bottom:
> 1. **Header & Navbar**: UNIBAN emblem/logo + text "Universitas Negeri Banjarmasin", navigation links: "Beranda", "Profil", "Program Studi", "Kalender Akademik", "Berita", "Fasilitas", and a "Masuk" button on the right (collapses cleanly into a hamburger menu on 360px mobile).
> 2. **Hero Section**: Headline "Membangun Generasi Unggul dan Berdaya Saing dari Jantung Kalimantan", brief subtitle introducing UNIBAN as a public university committed to innovation and smart society, two CTA buttons ("Lihat Program Studi" and "Kalender Akademik"), paired with a clean modern university campus architectural visual/banner.
> 3. **Sambutan Rektor**: Asymmetric 2-column card with a portrait placeholder of the Rector ("Prof. Dr. H. Ahmad Fauzi, M.Si. — Rektor UNIBAN"), an inspiring greeting quote, and key university highlights (e.g., Akreditasi Unggul, Fakultas, Mahasiswa Aktif).
> 4. **Visi & Misi**: Split modern layout with a highlighted Vision card on the left and numbered Mission list on the right.
> 5. **Cuplikan Kalender Akademik (Featured Module)**: A dedicated highlight section titled "Kalender Akademik UNIBAN" showing semester filter pills ("Semua Semester", "Ganjil 2026/2027", "Genap 2026/2027", "Semester Pendek"), 3–4 upcoming academic schedule cards (e.g., Pengisian KRS, Awal Perkuliahan, UTS, Wisuda) with date badges, category pills, and a link "Lihat Kalender Lengkap →".
> 6. **Program Studi**: 4 clean cards showing study programs with degree badges (`S1`, `D4`, `S2`), faculty names, and accreditation tags (`Unggul`, `Baik Sekali`).
> 7. **Berita & Pengumuman Terbaru**: A 2-part asymmetric section — left/top 3 News cards with cover image thumbnails, dates, and titles; right sidebar "Pengumuman Resmi" listing 4 pinned/latest announcements with category tags.
> 8. **Fasilitas Kampus**: 3–4 clean image-backed cards showcasing campus facilities (Perpustakaan Pusat, Laboratorium Terpadu, Auditorium, Klinik Kampus) with location labels.
> 9. **Footer**: Deep Navy `#0F2A4A` footer with UNIBAN logo, Banjarmasin campus address, email/phone contact, quick links, and copyright notice.

---

> **Prompt 2 — Halaman Khusus Kalender Akademik dengan Filter Semester (Desktop & Mobile)**
>
> Design a dedicated Indonesian web page for **"Kalender Akademik — Universitas Negeri Banjarmasin (UNIBAN)"**, consistent with the `#0F2A4A` Navy and `#D97706` Amber Gold university design system (`1366px` desktop and `360px` mobile).
>
> Include:
> 1. **Page Header / Breadcrumb**: Title "Kalender Akademik UNIBAN", subtitle explaining academic schedules per semester, and a clear active academic year indicator (`Tahun Akademik 2026/2027`).
> 2. **Interactive Filter Bar**:
>    - Semester tabs/pills: "Semua Semester", "Ganjil", "Genap", "Pendek"
>    - Dropdown filter for Tahun Akademik (`2026/2027`, `2025/2026`)
>    - Dropdown filter for Kategori (`Semua Kategori`, `Registrasi`, `Perkuliahan`, `Ujian`, `Wisuda`, `Libur`)
>    - Search input ("Cari kegiatan akademik...") and a "Reset Filter" button.
> 3. **Schedule Timeline / List View**: Clean cards/table rows showing date range badge (e.g., `14–25 Agu 2026`), event title (e.g., "Registrasi Ulang & Pengisian KRS"), semester badge (`Semester Ganjil`), category pill, brief description, and status/detail link.
> 4. **Pagination**: Clean numbered pagination bar at the bottom.
> 5. Ensure the filter bar stacks cleanly without horizontal overflow on a `360px` mobile screen.

---

> **Prompt 3 — Halaman Daftar Berita & Detail Berita (Public Content)**
>
> Design two clean Indonesian university screens consistent with the UNIBAN `#0F2A4A` Navy and `#D97706` Gold design system:
> 1. **Berita UNIBAN List Page**: Search bar, category/date info, responsive 3-column grid of news cards (cover image, date, title, short excerpt, "Baca Selengkapnya →"), and pagination bar.
> 2. **Berita UNIBAN Detail Page**: Breadcrumb, article category & published date, bold headline, author name, wide cover photo, well-spaced article body typography, and a "Berita Lainnya" sidebar/bottom section.

---

> **Prompt 4 — Halaman Login & Dashboard Admin/Editor UNIBAN**
>
> Design two clean Indonesian admin interface screens consistent with the UNIBAN `#0F2A4A` Navy and `#D97706` Gold design system:
> 1. **Login Page (`/login`)**: Centered white card on a subtle `#F8FAFC` background with UNIBAN crest/title "Portal Administrasi UNIBAN", email input, password input, "Ingat saya" checkbox, full-width primary `#0F2A4A` "Masuk" button, and a "← Kembali ke Beranda Publik" link.
> 2. **Admin & Editor Dashboard (`/dashboard` & CRUD Kalender Akademik)**:
>    - Left sidebar navigation (`#0F2A4A`) with sections: "Dashboard", "Kalender Akademik", "Berita", "Pengumuman", and admin-only sections ("Program Studi", "Fasilitas", "Pengaturan Portal", "Manajemen Pengguna").
>    - Top bar showing logged-in user name, role badge (`Admin` or `Editor`), and "Keluar" button.
>    - Main content showing 4 clean summary stat cards at the top, and below it a clean CRUD management table for **"Kelola Kalender Akademik (`academic_events`)"** with "+ Tambah Agenda", semester filter dropdown, search bar, columns (`Kegiatan`, `Tahun Akademik`, `Semester`, `Tanggal`, `Status`, `Aksi: Ubah / Hapus`), and pagination.

---

## C. Catatan Revisi Desain di Google Stitch (Diisi Saat Tugas 4)

- **Iterasi Awal (v1):**
  - Generate sistem desain (`DESIGN.md`, `tailwind.config.js`, `components/*.html`) dengan palet Deep Academic Navy (`#0F2A4A`), Warm Gold/Amber (`#D97706` / `#F59E0B`), latar Soft Slate (`#F8FAFC`), dan tipografi `Plus Jakarta Sans`.
  - Generate 6 halaman utama responsif: Beranda Portal UNIBAN, Kalender Akademik UNIBAN, Daftar Berita UNIBAN, Detail Berita UNIBAN, Login Portal Administrasi UNIBAN, dan Dashboard Admin & CRUD Kalender Akademik.
  - Memperbaiki kontras lencana akreditasi pada kartu (`card.html`) agar memenuhi standar aksesibilitas WCAG AA.

- **Revisi 1 (v2) — Responsivitas Mobile 360px & Kontras Lencana:**
  - Menambahkan `min-w-0` pada kontainer logo dan judul header di seluruh halaman publik serta topbar Dashboard Admin agar teks `"Universitas Negeri Banjarmasin"` dan `"Dashboard & Kalender Akademik"` tidak mendorong tombol menu hamburger keluar batas viewport pada layar mobile `360px`.
  - Mengganti warna latar lencana non-interaktif jenjang program studi (`S1`, `D4`, `S2`) dari solid primer menjadi `primary-container` agar tombol CTA utama tetap menjadi fokus visual paling menonjol.

- **Revisi 2 (v3 — Final) — Filter Semester Kalender Akademik, Hierarki Sidebar & Konsistensi Footer:**
  - Menyempurnakan pil filter semester pada halaman **Kalender Akademik UNIBAN** dengan sorotan aktif Warm Gold (`#F59E0B`) serta indikator jumlah agenda per semester (`Semua Semester (5)`, `Ganjil (3)`, `Genap (1)`, `Pendek (1)`), serta menyeragamkan lencana semester pada daftar kegiatan.
  - Memperjelas hierarki navigasi sidebar kiri pada **Dashboard Admin & CRUD Kalender Akademik** dengan memisahkan kelompok menu **Admin & Editor** dan **Khusus Admin** secara tegas.
  - Menyeragamkan **Footer** pada halaman **Detail Berita UNIBAN** agar identik dengan *shell* footer portal publik lainnya (alamat kampus Banjarmasin, kontak, tautan cepat, dan hak cipta).
