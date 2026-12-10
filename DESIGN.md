# DESIGN.md - Sistem Akademik SMK Informatika Ciputat

## Identity
- **Product:** Sistem Informasi Akademik (SIAKAD) SMK Informatika Ciputat
- **Users:** Siswa, Guru, Kepala Sekolah, dan Admin sekolah
- **Personality:** Resmi, tenang, jelas, dan dapat dipercaya seperti buku register akademik sekolah

## Dials
`Dial: ENERGY 1 / RHYTHM 2 / MOTION 1`

- **ENERGY 1 (Calm):** Layanan institusi pendidikan yang fokus pada kejelasan tugas utama, tanpa efek berlebihan atau dekorasi AI generik.
- **RHYTHM 2 (Balanced with contrast):** Pemisahan dua zona asimetris antara panel identitas sekolah dan area formulir masuk.
- **MOTION 1 (Hover & focus only):** Transisi halus hanya pada status hover dan fokus keyboard (`:focus-visible`), tanpa animasi loop atau parade fade-up.

## Color Palette
- **Core Canvas (Paper):** `#F4F6F9`
- **Core Surface:** `#FFFFFF`
- **Core Ink:** `#0F172A` (heading, label, nilai input) dan `#334155` / `#475569` (teks pendukung)
- **Core Brand Navy:** `#1E3A5F` (panel identitas institusi)
- **Accent (School Crest Blue, derived from `assets/images/logo/logo-sek.svg`):** `#2F6E9F` (CTA utama & indikator fokus aktif), `#1E4E75` (hover CTA), `#59BFED` (garis motif tipis di atas `#1E3A5F`)
- **Semantic Error:** `#991B1B` teks pada latar `#FEF2F2` dengan border `#DC2626`
- **Control Border:** `#64748B` (memenuhi rasio kontras non-teks >= 3:1 di atas putih)

## Typography
- **Primary Typeface:** `Nunito` (terpaket lokal di `assets/fonts/vendor/@fontsource/nunito`) untuk keterbacaan angka (NIP/NIPD) dan teks administratif berbahasa Indonesia di layar desktop maupun ponsel.
- **Scale:** Fluid `clamp()` pada judul agar tidak kebesaran di ponsel dan menjaga rasio hierarki di desktop.

## Visual Rules
- Gunakan logo resmi sekolah (`assets/images/logo/logo-sek.svg`); jangan gunakan ilustrasi stok kartun atau emoji dekoratif di dalam UI.
- Setiap kontrol interaktif wajib memiliki label atau `aria-label` yang jelas, indikator `:focus-visible` yang kontras, ukuran standar desktop (`38px` tombol & input utama, `34px` toolbar/filter, `32px` ikon aksi tabel), dan area sentuh minimal `44x44px` pada layar sentuh/ponsel.
- Radius terukur berdasarkan peran: `10px` pada kontainer kartu, `8px` pada lencana logo, `6px` pada input, tombol, badge, dan alert.
- Pada shell pasca-login (`assets/css/pages/siakad-app.css`), sidebar mempertahankan navy institusi (`#1E3A5F` terang / `#0B192E` gelap), sedangkan mode gelap (`body.theme-dark`) memakai kanvas `#0F172A`, permukaan `#1E293B`, teks `#F8FAFC`/`#CBD5E1`, dan indikator fokus `#7DD3FC`, dengan padding shell dan ukuran font identik di mode terang maupun gelap.

