---
name: "Portal UNIBAN"
description: "Sistem desain resmi Portal Universitas Negeri Banjarmasin (UNIBAN) dengan estetika akademik modern, kontras tinggi, dan tata letak responsif."
---

## Overview

Portal Universitas Negeri Banjarmasin (UNIBAN) mengusung gaya **Corporate / Modern Academic** yang berwibawa, bersih, dan mudah diakses. Dirancang untuk melayani calon mahasiswa, sivitas akademika, masyarakat Kalimantan Selatan, serta administrator portal pada perangkat desktop (`1366px`) maupun mobile (`360px`).

## Colors

Palet warna memadukan **Deep Academic Navy** (`#0F2A4A`) sebagai warna primer untuk wibawa institusi dan kejelasan navigasi, **Warm Gold / Amber** (`#D97706` dan `#F59E0B`) sebagai aksen prestise dan penanda status aktif, serta latar netral **Soft Slate** (`#F8FAFC`) dan **Putih** (`#FFFFFF`) untuk keterbacaan optimal.

```yaml
colors:
  primary: "#0F2A4A"
  on-primary: "#FFFFFF"
  primary-hover: "#173151"
  primary-container: "#D4E3FF"
  on-primary-container: "#001C3A"
  accent: "#D97706"
  on-accent: "#0F172A"
  accent-bright: "#F59E0B"
  on-accent-bright: "#0F172A"
  accent-container: "#FFEDE3"
  on-accent-container: "#4D2600"
  surface: "#F8FAFC"
  on-surface: "#0F172A"
  surface-card: "#FFFFFF"
  on-surface-card: "#0F172A"
  surface-subtle: "#EFF1F3"
  on-surface-subtle: "#475569"
  text-secondary: "#475569"
  outline: "#CBD5E1"
  outline-variant: "#E2E8F0"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#410002"
```

## Typography

Seluruh antarmuka menggunakan **Plus Jakarta Sans** untuk keseimbangan antara karakter modern institusional dan keterbacaan tinggi pada ukuran kecil di layar mobile (`360px`) hingga tajuk utama desktop (`1366px`). Angka tanggal, statistik, dan tabel menggunakan `tabular-nums`.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 800
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 800
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (`max-w-7xl` / `1280px` dalam viewport `1366px`) pada desktop dan **Fluid Grid** satu kolom dengan margin `16px` pada mobile (`360px`). Skala jarak berpatokan pada kelipatan `4px` dan `8px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui kontras permukaan (`#FFFFFF` di atas `#F8FAFC`) dan garis tepi halus (`outline-variant` `#E2E8F0`) disertai bayangan sangat tipis saat hover, tanpa efek blur atau gradasi mencolok.

## Shapes

Sudut membulat yang terukur memberi kesan ramah namun formal: `8px` untuk tombol dan input, `12px`–`16px` untuk kartu konten, dan `9999px` untuk lencana kategori dan pil filter semester.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung cepat dan tegas agar interaksi filter kalender akademik, navigasi, dan tabel admin terasa responsif tanpa gerakan dekoratif berlebihan.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

Bahasa Indonesia baku namun hangat dan informatif. Menggunakan *Title Case* untuk nama menu, judul bagian, dan label tombol utama, serta *Sentence case* untuk deskripsi kegiatan, kutipan, dan isi berita. Format tanggal menggunakan standar Indonesia (`14–25 Agu 2026` atau `21 Desember 2026`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- **Tabs** → `@components/tabs.html` — `tabs-horizontal`, `tabs-with-icon`
