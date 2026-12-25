# Prompt Desain UI/UX — Google Stitch
## Portal Institusi LPPM (Modul Khusus: Info Hibah Penelitian & Pengabdian)

- **Alat Desain:** Google Stitch (ekspor via MCP Stitch ke folder `design/`)
- **Target Viewport:** Desktop `1366px` (`1366x768` / full-height scroll) dan Mobile `360px` (`360x800` / full-height scroll)
- **Target Implementasi:** Laravel 13 Blade + Tailwind CSS + Alpine.js

---

## 1. Sistem Desain (Design System)

Gunakan konsistensi visual berikut pada seluruh layar di Google Stitch:
- **Gaya Visual:** Akademik modern, bersih, kredibel, minimalis, mudah dipindai (*high scannability*), kontras teks memenuhi standar WCAG AA.
- **Palet Warna:**
  - *Primary:* Deep Academic Navy (`#0F294A`) — header, heading utama, sidebar admin, tombol utama.
  - *Secondary / Accent:* Teal Emerald (`#0D9488`) — CTA hibah, indikator kategori penelitian, tautan aktif.
  - *Highlight / Badge:* Amber Gold (`#D97706`) — pengumuman penting (*pinned*) dan kategori pengabdian.
  - *Status Badges Hibah:*
    - `Dibuka` (`open`): latar `#DCFCE7`, teks `#166534`
    - `Segera` (`upcoming`): latar `#FEF3C7`, teks `#92400E`
    - `Ditutup` (`closed`): latar `#F1F5F9`, teks `#475569`
  - *Surface & Background:* Putih bersih (`#FFFFFF`), latar sekunder Slate ringan (`#F8FAFC`), border halus (`#E2E8F0`).
- **Tipografi:** `Plus Jakarta Sans` (heading) dan `Inter` (body & tabel), ukuran body minimum `14px`–`16px`.
- **Spacing & Radius:** Sudut kartu `rounded-xl` (`12px`), tombol `rounded-lg` (`8px`), jarak antar seksi lega (`64px`–`80px` desktop, `40px` mobile).

---

## 2. Prompt Terstruktur untuk Google Stitch

### Prompt 1 — Halaman Beranda Publik Portal LPPM (`1366px` & `360px`)

```text
Buatkan desain antarmuka web modern dan profesional untuk Halaman Beranda Portal Resmi LPPM (Lembaga Penelitian dan Pengabdian kepada Masyarakat) Perguruan Tinggi berbahasa Indonesia.

Target ukuran layar:
1. Desktop lebar 1366px (container max-width 1200px, grid 12 kolom).
2. Mobile lebar 360px (layout 1 kolom rapi tanpa horizontal scroll, menu hamburger).

Gaya visual:
- Gaya akademik modern, bersih, kredibel, dan kompatibel dengan utility Tailwind CSS.
- Warna utama Navy (#0F294A), aksen Teal (#0D9488), aksen sekunder Amber (#D97706), latar putih (#FFFFFF) dan slate terang (#F8FAFC).
- Tipografi Plus Jakarta Sans untuk judul dan Inter untuk isi teks.

Susunan seksi dari atas ke bawah:
1. Navbar Sticky:
   - Kiri: Logo LPPM + teks "LPPM Universitas".
   - Tengah: Tautan Beranda, Profil, Info Hibah (diberi highlight halus), Berita, Pengumuman, Program Studi, Fasilitas.
   - Kanan: Tombol outline "Login Admin".
   - Pada mobile 360px: tampilkan logo dan tombol ikon hamburger yang membuka drawer menu vertikal.
2. Hero Section:
   - Latar gradien Navy (#0F294A) dengan aksen pola geometris tipis.
   - Judul besar: "Mendorong Riset Unggul dan Pengabdian Berdampak".
   - Subjudul singkat tentang layanan penelitian, inovasi, dan pengabdian masyarakat LPPM.
   - Dua tombol CTA: tombol utama Teal "Lihat Info Hibah" dan tombol sekunder putih outline "Profil & Visi Misi".
   - Ringkasan 3 angka statistik di sisi kanan/bawah hero: Hibah Aktif, Judul Penelitian, Program Pengabdian.
3. Seksi Modul Khusus — Sorotan Info Hibah Penelitian & Pengabdian:
   - Judul seksi "Info Hibah Penelitian & Pengabdian Terbaru" + tautan "Lihat Semua Hibah ->".
   - Grid 3 kartu pada desktop 1366px (1 kolom stack pada 360px).
   - Setiap kartu menampilkan: badge kategori (Penelitian / Pengabdian), badge status (Dibuka hijau / Segera kuning / Ditutup abu-abu), judul hibah, sumber pendanaan, plafon maksimal dalam Rupiah (contoh: Rp 150.000.000), ikon kalender dengan batas waktu pengajuan, dan tombol "Detail Hibah".
4. Seksi Sambutan Ketua LPPM:
   - Layout 2 kolom di 1366px (foto potret Ketua LPPM dengan bingkai rounded-xl di kiri, teks kutipan sambutan, nama, dan jabatan di kanan); tumpuk vertikal di 360px.
5. Seksi Visi & Misi:
   - Kartu Visi berlatar Navy lembut/putih dengan aksen garis kiri Teal, berdampingan dengan daftar poin Misi bernomor yang rapi.
6. Seksi Berita Terbaru & Pengumuman (Layout 2 kolom 8:4 di 1366px, tumpuk di 360px):
   - Kiri (Berita): 3 kartu berita dengan thumbnail rasio 16:9, tanggal terbit, judul, dan kutipan singkat.
   - Kanan (Pengumuman): Daftar vertikal 4 pengumuman resmi dengan badge "Penting" untuk item pinned dan tanggal.
7. Seksi Program Studi & Fasilitas Riset:
   - Subseksi Program Studi Mitra: grid kartu ringkas menampilkan nama prodi, jenjang (S1/D4/S2), fakultas, dan fokus riset.
   - Subseksi Fasilitas LPPM: grid 3 kartu foto laboratorium/pusat studi dengan lokasi dan deskripsi singkat.
8. Footer:
   - Latar Navy gelap (#0F294A) dengan teks putih/slate terang, 4 kolom di desktop (1 kolom di 360px): Identitas LPPM, Tautan Cepat, Layanan Hibah, Kontak & Alamat, serta baris hak cipta di bagian bawah.
```

---

### Prompt 2 — Halaman Modul Khusus: Direktori & Detail Info Hibah (`1366px` & `360px`)

```text
Buatkan desain 2 halaman modul khusus untuk Portal LPPM berbahasa Indonesia dengan konsistensi warna Navy (#0F294A), Teal (#0D9488), latar #F8FAFC, font Plus Jakarta Sans & Inter, masing-masing untuk viewport Desktop 1366px dan Mobile 360px:

HALAMAN A — Direktori Info Hibah Penelitian & Pengabdian (/hibah):
1. Header halaman (breadcrumb "Beranda / Info Hibah", judul "Info Hibah Penelitian & Pengabdian", subjudul singkat).
2. Bar Filter & Pencarian dalam satu kartu putih berbayangan halus:
   - Input pencarian judul/skema hibah.
   - Dropdown filter Kategori (Semua, Penelitian, Pengabdian).
   - Dropdown filter Status (Semua, Dibuka, Segera, Ditutup).
   - Dropdown Tahun Anggaran (2026, 2025).
   - Tombol "Terapkan Filter" (Teal) dan "Reset".
   - Pada 360px: elemen filter tersusun vertikal penuh (full-width) dan mudah diketuk (min-height 44px).
3. Grid Daftar Hibah:
   - 3 kolom di 1366px, 1 kolom di 360px.
   - Tiap kartu memuat banner tipis atau header warna kategori, badge Kategori & Status, judul hibah, nama skema, sumber dana, plafon dana maksimal (bold), tanggal deadline dengan penekanan visual, ringkasan 2 baris, dan tombol "Lihat Detail".
4. Komponen Paginasi di bagian bawah (Sebelumnya, nomor halaman 1 2 3, Berikutnya).

HALAMAN B — Detail Info Hibah (/hibah/{slug}):
1. Breadcrumb "Beranda / Info Hibah / Detail Hibah".
2. Layout 2 kolom (8 kolom konten utama + 4 kolom sidebar ringkasan sticky) di 1366px; pada 360px, kartu ringkasan status & deadline muncul di atas deskripsi utama.
3. Konten Utama:
   - Banner poster hibah rasio 16:9 dengan sudut membulat.
   - Badge kategori, badge status, dan judul lengkap hibah.
   - Seksi Deskripsi Skema, Persyaratan Pengusul, dan Linimasa Tahapan yang terformat rapi dengan tipografi mudah dibaca.
4. Sidebar Ringkasan Hibah:
   - Kartu informasi kunci: Status Pendaftaran, Skema, Sumber Pendanaan, Tahun Anggaran, Plafon Maksimal (Rp), Tanggal Buka, Batas Akhir Pengajuan.
   - Tombol utama full-width Teal "Unduh Panduan / Daftar" dengan ikon eksternal.
   - Tombol sekunder "Kembali ke Daftar Hibah".
```

---

### Prompt 3 — Panel Admin LPPM: Dashboard & CRUD Manajemen Hibah (`1366px` & `360px`)

```text
Buatkan desain Panel Admin Portal LPPM berbahasa Indonesia untuk Desktop 1366px dan Mobile 360px dengan tema bersih Navy (#0F294A), Teal (#0D9488), dan latar konten #F8FAFC.

Struktur Layout:
- Desktop 1366px: Sidebar kiri tetap (lebar 256px, latar Navy #0F294A) + Topbar atas + Area konten utama.
- Mobile 360px: Sidebar tersembunyi menjadi drawer slide-over dengan tombol toggle di topbar.

Menu Sidebar:
- Dashboard
- Info Hibah (aktif — highlight Teal)
- Berita
- Pengumuman
- Fasilitas
- Divider "Administrasi (Khusus Admin)": Program Studi, Profil LPPM, Manajemen Pengguna.
- Footer sidebar: Info user aktif (nama + badge role "Admin") dan tombol Logout.

Konten Halaman Manajemen Hibah (/admin/grants):
1. Header halaman: Judul "Manajemen Info Hibah" + tombol primer Teal "+ Tambah Hibah".
2. Baris 4 Kartu Statistik ringkas di atas tabel (Total Hibah, Sedang Dibuka, Segera Dibuka, Ditutup) — 4 kolom di 1366px, 2x2 grid di 360px.
3. Kartu Tabel Data:
   - Toolbar atas: kotak pencarian, filter kategori, filter status.
   - Tabel responsif (horizontal scroll wrapper pada 360px) dengan kolom: Judul & Skema, Kategori, Plafon Maksimal, Periode/Deadline, Status (badge warna), dan Aksi (ikon/tombol Lihat, Edit, Hapus).
   - Paginasi di bagian bawah tabel.
4. Sertakan contoh tampilan modal konfirmasi hapus dan tampilan form Tambah/Edit Hibah yang rapi (2 kolom di 1366px, 1 kolom di 360px) dengan area unggah poster, input slug, dropdown kategori/status, dan pesan validasi error merah di bawah field.
```

---

## 3. Tabel Log Revisi Desain Google Stitch

Tabel berikut mencatat iterasi perbaikan desain di Google Stitch (minimal 2 kali revisi sesuai ketentuan Tugas 4 UAS). Sesuaikan tanggal dan nama berkas tangkapan layar saat menjalankan proses di akun Google Stitch Anda.

| Iterasi | Tanggal | Halaman & Viewport | Temuan / Masalah Awal | Prompt Revisi yang Dijalankan di Stitch | Hasil Perbaikan & Bukti |
| :---: | --- | --- | --- | --- | --- |
| **v1 (Awal)** | 2026-12-25 | Beranda, `/hibah`, `/admin/grants` (`1366px` & `360px`) | Desain awal berhasil dibuat, namun kartu hibah terlalu padat teks dan pada `360px` tombol filter di `/hibah` terpotong ke kanan (*horizontal overflow*). | *(Prompt dasar 1, 2, dan 3 dijalankan pertama kali)* | Struktur seluruh halaman terbentuk; tercatat 2 poin perbaikan responsivitas & keterbacaan. (`docs/screenshots/stitch-v1-*.png`) |
| **v2 (Revisi 1)** | 2026-12-26 | Direktori & Detail Hibah (`360px` & `1366px`) | Di `360px`, bar filter melebar keluar viewport dan informasi batas akhir (*deadline*) pada kartu hibah kurang menonjol dibanding judul. Pada Detail Hibah mobile, tombol "Unduh Panduan" terlalu jauh di bagian bawah halaman. | `"Perbaiki halaman Direktori Hibah dan Detail Hibah untuk viewport 360px dan 1366px: ubah bar filter menjadi stack vertikal full-width pada 360px tanpa overflow, tonjolkan plafon dana dan tanggal deadline dengan ikon serta warna kontras di setiap kartu, dan pindahkan kartu ringkasan status + tombol Unduh Panduan ke bagian atas sebelum deskripsi pada tampilan 360px."` | Filter rapi tanpa *overflow* di `360px`, deadline dan plafon langsung terbaca sekilas, CTA Detail Hibah langsung terlihat di layar mobile. (`docs/screenshots/stitch-v2-*.png`) |
| **v3 (Revisi 2)** | 2026-12-26 | Beranda & Panel Admin (`1366px` & `360px`) | Pada Beranda, seksi Program Studi dan Fasilitas belum tampak seimbang tinggi kartunya, sedangkan di Panel Admin belum terlihat pemisahan visual menu khusus Admin (`Manajemen Pengguna`) dan indikator responsif tabel pada `360px`. | `"Rapikan tinggi kartu Program Studi dan Fasilitas di Beranda agar seragam menggunakan grid seimbang. Pada Panel Admin, tambahkan label pembatas 'Khusus Admin' di sidebar untuk menu Manajemen Pengguna, Program Studi, dan Profil LPPM, ubah kartu statistik menjadi grid 2x2 pada 360px, serta tambahkan kontainer scroll halus pada tabel hibah mobile dan contoh pesan error validasi pada form tambah hibah."` | Konsistensi visual antar-seksi meningkat, hierarki RBAC di sidebar jelas, dan seluruh layar siap diekspor ke folder `design/` melalui MCP Stitch. (`docs/screenshots/stitch-v3-*.png`) |
