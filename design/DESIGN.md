---
name: "Portal Universitas Pendidikan - Editorial Arsip Akademik Modern"
description: "Sistem desain editorial arsip akademik modern untuk Portal Universitas Pendidikan dengan fokus pada kejelasan informasi, hierarki tipografi kuat, dan struktur grid yang terprediksi."
---

## Overview

Portal Universitas Pendidikan dirancang dengan pendekatan **editorial arsip akademik modern**, terinspirasi dari publikasi universitas, katalog perpustakaan, dan sistem dokumentasi institusi pendidikan seperti MIT OpenCourseWare, Internet Archive, dan JSTOR. Desain ini mengutamakan kejelasan informasi di atas dekorasi visual, ruang putih yang terencana, dan fungsionalitas akses materi akademik untuk mahasiswa, dosen, dan pengelola administrasi.

### Do's and Don'ts
- **Dilarang:** Gradien warna (linear/radial gradient), glassmorphism (`backdrop-filter: blur`), drop shadow besar (> 4px blur), overlay gelap opacity tinggi, animasi mencolok, atau estetika SaaS/AI futuristik.
- **Diizinkan:** Warna solid dengan transisi halus, border 1–2px berwarna abu-abu (`silver` / `charcoal`), shadow tipis maksimal `0 1px 3px rgba(0,0,0,0.1)`, serta pembeda area menggunakan latar `white` dan `ash`.

## Colors

Palet warna berpusat pada skala abu-abu netral dengan satu aksen biru tua akademik (`accent: #243447`) serta warna status minimal untuk keterbacaan tingkat arsip. Mode tampilan adalah light mode secara eksklusif.

```yaml
colors:
  noir: "#0F1113"
  charcoal: "#2E343B"
  on-charcoal: "#FFFFFF"
  slate: "#5C646E"
  silver: "#D8DCE2"
  ash: "#F4F5F6"
  on-ash: "#0F1113"
  white: "#FFFFFF"
  on-white: "#0F1113"
  accent: "#243447"
  on-accent: "#FFFFFF"
  accent-hover: "#1A2633"
  accent-light: "#E8EBF0"
  on-accent-light: "#0F1113"
  success: "#2E5C3D"
  on-success: "#FFFFFF"
  warning: "#6B5416"
  on-warning: "#FFFFFF"
  danger: "#6B2121"
  on-danger: "#FFFFFF"
  info: "#1E3A5F"
  on-info: "#FFFFFF"
```

## Typography

Hierarki tipografi memadukan **Libre Franklin** untuk judul editorial yang tegas, **Inter** untuk keterbacaan teks panjang dan antarmuka tabel, serta **JetBrains Mono** untuk kode mata kuliah dan metadata teknis.

```yaml
typography:
  display-lg:
    fontFamily: "Libre Franklin"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 60px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Libre Franklin"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Libre Franklin"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 45px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Libre Franklin"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 35px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Libre Franklin"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
  headline-sm:
    fontFamily: "Libre Franklin"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
  title-lg:
    fontFamily: "Inter"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 29px
  body-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
  body-sm:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 21px
  label-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.6px
  mono-sm:
    fontFamily: "JetBrains Mono"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
```

## Layout & Spacing

Struktur tata letak menggunakan container maksimum `1280px` dengan grid 12 kolom dan sistem jarak kelipatan `4px`. Pada layar mobile (`360px`), padding section menyusut dari `64px` (`space-16`) menjadi `32px` (`space-8`) dan tabel bertransformasi menjadi kartu vertikal.

```yaml
spacing:
  space-1: 4px
  space-2: 8px
  space-3: 12px
  space-4: 16px
  space-5: 20px
  space-6: 24px
  space-8: 32px
  space-10: 40px
  space-12: 48px
  space-16: 64px
  space-20: 80px
  space-24: 96px
```

## Elevation & Depth

Portal mengadopsi pendekatan datar berbasis garis batas (*low-contrast outlines* dan *bold structural dividers*). Hierarki area dibentuk melalui pergantian latar belakang solid (`white` dan `ash`), border 1px `silver`, serta garis pemisah kepala tabel 2px `charcoal`. Tidak ada bayangan besar atau efek blur.

## Shapes

Bentuk elemen bersifat tajam dan arsitektural layaknya dokumen cetak akademik. Tombol, input formulir, dan kartu menggunakan sudut siku (`0px`), sedangkan foto profil dan badge status menggunakan sudut sangat halus (`2px`).

```yaml
rounded:
  none: 0px
  DEFAULT: 0px
  sm: 2px
```

## Motion & Micro-interaction

Transisi berlangsung cepat dan fungsional tanpa animasi dekoratif. Perubahan warna latar dan border pada hover menggunakan durasi `200ms`, sedangkan tautan menggunakan `150ms`.

```yaml
motion:
  link-hover:
    duration: 150ms
    delay: 0ms
    timingFunction: ease
  state-change:
    duration: 200ms
    delay: 0ms
    timingFunction: ease
  dialog-enter:
    duration: 300ms
    delay: 0ms
    timingFunction: ease
```

## Voice & Content Strategy

Komunikasi menggunakan Bahasa Indonesia baku yang lugas, informatif, dan berwibawa sesuai standar institusi pendidikan tinggi.
- **Label aksi:** Menggunakan kata kerja spesifik seperti *"Jelajahi Repositori"*, *"Unduh Materi"*, *"Lihat Semua"*, *"Tambah Baru"*, dan *"Kembali ke Beranda"*.
- **Format tanggal:** Menggunakan format lengkap `"DD MMMM YYYY"` (contoh: `20 Desember 2026`).
- **Keadaan kosong & error:** Menyampaikan alasan secara jelas dan menyertakan tautan tindakan pemulihan yang langsung dapat diakses.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
