# Product Requirements Document (PRD)
## Portal Institusi LPPM — Modul Khusus Info Hibah Penelitian & Pengabdian

- **Institusi:** Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM)
- **Modul Khusus:** Info Hibah Penelitian dan Pengabdian (`grants`)
- **Stack Teknologi:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL & Storage (Supabase), Vercel (deployment)
- **Target Viewport:** Desktop `1366px` dan Mobile `360px`

---

## 1. Ringkasan Produk & Tujuan

Portal LPPM adalah aplikasi web resmi Lembaga Penelitian dan Pengabdian kepada Masyarakat perguruan tinggi yang menyajikan informasi kelembagaan, berita, pengumuman, program studi mitra, fasilitas riset/pengabdian, serta **pusat informasi hibah penelitian dan pengabdian masyarakat** secara terstruktur.

**Tujuan utama:**
1. Memudahkan dosen, peneliti, dan mahasiswa mengakses informasi skema hibah penelitian dan pengabdian (jadwal, plafon dana, syarat, status pendaftaran, dan tautan panduan) secara cepat.
2. Menyediakan panel admin berbasis peran (*Role-Based Access Control*) agar tim pengelola LPPM dapat memperbarui konten publik dan data hibah secara aman dan tervalidasi.
3. Memenuhi standar rekayasa perangkat lunak modern yang siap dimigrasi dari MySQL lokal ke PostgreSQL (Supabase) dan dideploy ke Vercel.

---

## 2. Fitur Publik (Tanpa Login)

Seluruh halaman publik harus dapat diakses tanpa autentikasi, responsif pada lebar `360px` dan `1366px`, menggunakan paginasi pada halaman daftar, serta URL berbasis `slug` unik pada halaman detail.

### 2.1 Fitur Dasar Portal
1. **Navigasi & Hero Section:**
   - Menu navigasi responsif (drawer mobile pada `360px`), logo LPPM, tautan ke seluruh halaman publik, dan tombol *Login Admin*.
   - Banner utama (Hero) berisi tagline LPPM, ringkasan singkat peran lembaga, dan tombol CTA langsung menuju **Info Hibah Terbaru** serta **Profil LPPM**.
2. **Sambutan Ketua LPPM:**
   - Menampilkan foto Ketua LPPM, nama/jabatan, dan teks sambutan resmi pada halaman beranda.
3. **Visi & Misi (`/profil` atau seksi di beranda + halaman detail):**
   - Menampilkan visi, misi, tujuan, serta struktur ringkas LPPM.
4. **Berita (`/berita` dan `/berita/{slug}`):**
   - Daftar berita kegiatan penelitian, seminar, dan pengabdian lengkap dengan thumbnail, kategori, tanggal terbit, ringkasan, pencarian, dan paginasi.
   - Halaman detail berita menggunakan `slug` unik.
5. **Pengumuman (`/pengumuman` dan `/pengumuman/{slug}`):**
   - Daftar pengumuman resmi (mis. jadwal monev, batas unggah laporan akhir) dengan penanda *Pinned* untuk pengumuman penting, paginasi, dan halaman detail berbasis `slug` unik beserta tautan lampiran.
6. **Program Studi (`/program-studi`):**
   - Menampilkan daftar program studi di lingkungan perguruan tinggi beserta fakultas, jenjang, dan fokus bidang riset/pengabdian yang didukung LPPM.
7. **Fasilitas (`/fasilitas` dan `/fasilitas/{slug}`):**
   - Menampilkan laboratorium, pusat studi, ruang inkubasi, dan fasilitas pendukung riset/pengabdian beserta foto, lokasi, kategori, dan deskripsi.
8. **Footer:**
   - Alamat kantor LPPM, email/telepon kontak, jam layanan, tautan cepat, dan hak cipta.

### 2.2 Modul Khusus Publik: Info Hibah Penelitian & Pengabdian (`grants`)
- **Sorotan di Beranda:** Menampilkan 3–6 hibah berstatus `open` (Dibuka) terbaru dengan indikator batas waktu (*deadline*) dan tautan "Lihat Semua Hibah".
- **Halaman Direktori Hibah (`/hibah`):**
  - Daftar seluruh hibah berstatus publik (`upcoming`, `open`, `closed` — mengecualikan `draft`).
  - **Filter & Pencarian:** Filter berdasarkan kategori (`Penelitian` / `Pengabdian`), status (`Dibuka` / `Segera` / `Ditutup`), tahun anggaran, serta pencarian kata kunci judul/skema.
  - **Kartu/Daftar Hibah:** Menampilkan badge kategori, badge status, judul hibah, skema, sumber pendanaan, plafon dana maksimal (format Rupiah), tanggal tutup (*deadline*), dan tombol lihat detail.
  - **Paginasi:** Maksimal 9 atau 10 item per halaman dengan mempertahankan query string filter.
- **Halaman Detail Hibah (`/hibah/{slug}`):**
  - URL berbasis `slug` unik.
  - Menampilkan banner/poster hibah (dari Storage), judul, badge kategori & status, skema, sumber pendanaan, tahun anggaran, plafon maksimal, periode pendaftaran (`open_date` s.d. `deadline_date`), deskripsi & persyaratan lengkap, serta tombol unduh/buka tautan panduan (`guideline_url`).

---

## 3. Fitur Admin (Panel `/admin`)

Panel admin dilindungi autentikasi Laravel (login berbasis email & password) dan menggunakan layout terpisah dengan navigasi sidebar responsif.

1. **Autentikasi (`/login`, `/logout`):**
   - Login menggunakan email dan password dengan proteksi CSRF dan throttle.
   - Pengguna yang belum login diarahkan ke `/login`.
2. **Dashboard (`/admin/dashboard`):**
   - Kartu ringkasan statistik: total hibah aktif (`open`), total seluruh hibah, total berita terbit, total pengumuman, total fasilitas, dan (khusus Admin) total pengguna.
   - Daftar singkat hibah yang mendekati batas waktu pendaftaran.
3. **CRUD Modul Khusus — Manajemen Hibah (`/admin/grants`):**
   - Melihat daftar hibah dengan pencarian, filter kategori/status, dan paginasi.
   - Tambah, ubah, dan hapus data hibah (`grants`).
   - Generasi otomatis `slug` unik (dengan opsi edit dan validasi unik di server).
   - Validasi server (termasuk validasi `deadline_date >= open_date`, tipe file gambar, nilai kategori & status valid).
   - Unggah banner/poster hibah melalui Laravel Storage (lokal saat pengembangan, Supabase Storage saat produksi).
4. **CRUD Berita (`/admin/news`):**
   - Kelola berita (`draft`/`published`), unggah thumbnail, slug unik, validasi server, dan paginasi.
5. **CRUD Pengumuman (`/admin/announcements`):**
   - Kelola pengumuman (`draft`/`published`), toggle *pinned*, tautan lampiran, slug unik, validasi server, dan paginasi.
6. **CRUD Fasilitas (`/admin/facilities`):**
   - Kelola fasilitas riset/pengabdian, unggah gambar, status aktif, slug unik, dan paginasi.
7. **CRUD Program Studi (`/admin/study-programs`):**
   - Kelola daftar program studi mitra, fakultas, jenjang, dan fokus riset.
8. **Pengaturan Profil Institusi (`/admin/profile`):**
   - Mengelola teks Hero, Sambutan Ketua LPPM (beserta foto), Visi-Misi, dan informasi kontak Footer.
9. **Manajemen Pengguna (`/admin/users`):**
   - Tambah, ubah, hapus akun, atur role (`admin` / `editor`), dan status aktif/nonaktif pengguna.
   - Proteksi agar admin tidak dapat menghapus akunnya sendiri secara tidak sengaja.

---

## 4. Hak Akses (RBAC: `admin` vs `editor`)

Sistem menerapkan dua peran pada tabel `users` kolom `role` (`string`, bukan ENUM native).

| Modul / Rute | `admin` | `editor` | Perilaku Penolakan |
| --- | :---: | :---: | --- |
| Halaman Publik (`/`, `/hibah`, `/berita`, dll.) | Akses Penuh | Akses Penuh | — |
| Dashboard Admin (`/admin/dashboard`) | Akses Penuh | Akses Penuh | Redirect `/login` (jika guest) |
| CRUD Info Hibah (`/admin/grants*`) | CRUD Penuh | CRUD Penuh | Redirect `/login` (jika guest) |
| CRUD Berita (`/admin/news*`) | CRUD Penuh | CRUD Penuh | Redirect `/login` (jika guest) |
| CRUD Pengumuman (`/admin/announcements*`) | CRUD Penuh | CRUD Penuh | Redirect `/login` (jika guest) |
| CRUD Fasilitas (`/admin/facilities*`) | CRUD Penuh | CRUD Penuh | Redirect `/login` (jika guest) |
| CRUD Program Studi (`/admin/study-programs*`) | CRUD Penuh | Tidak Diizinkan | **HTTP 403 Forbidden** |
| Pengaturan Profil LPPM (`/admin/profile*`) | Ubah Penuh | Tidak Diizinkan | **HTTP 403 Forbidden** |
| **Manajemen Pengguna (`/admin/users*`)** | **CRUD Penuh** | **Tidak Diizinkan** | **HTTP 403 Forbidden** |

> **Aturan Penting:** Tautan menu *Manajemen Pengguna*, *Program Studi*, dan *Profil LPPM* disembunyikan dari sidebar untuk `editor`, **dan** seluruh endpoint terkait wajib dilindungi middleware server-side yang mengembalikan status **HTTP 403 Forbidden** apabila diakses langsung oleh `editor`.

---

## 5. Skema Database

Terdapat **6 tabel utama selain `users`** (melampaui ketentuan minimal 4 tabel selain `users`). Seluruh tipe kolom dirancang portabel untuk **MySQL** (lokal) dan **PostgreSQL** (Supabase) tanpa menggunakan tipe `ENUM` native database.

### 5.1 Tabel Referensi: `users`
| Kolom | Tipe Laravel Migration | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `name` | `string('name', 120)` | Nama lengkap |
| `email` | `string('email', 150)->unique()` | Email login unik |
| `password` | `string('password')` | Password ter-hash (`bcrypt`) |
| `role` | `string('role', 20)->default('editor')->index()` | Nilai valid di aplikasi: `admin`, `editor` |
| `is_active` | `boolean('is_active')->default(true)` | Status aktif akun |
| `remember_token` | `rememberToken()` | Token sesi |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 5.2 Tabel 1 (Modul Khusus): `grants`
| Kolom | Tipe Laravel Migration | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `title` | `string('title', 200)` | Judul informasi hibah |
| `slug` | `string('slug', 220)->unique()` | Slug unik untuk URL publik |
| `category` | `string('category', 30)->index()` | Nilai valid: `penelitian`, `pengabdian` |
| `scheme` | `string('scheme', 120)` | Nama skema (mis. Penelitian Dasar, PKM) |
| `funding_source` | `string('funding_source', 150)` | Sumber dana (mis. Kemendikbudristek, Internal) |
| `budget_max` | `decimal('budget_max', 15, 2)->nullable()` | Plafon dana maksimal (Rp) |
| `fiscal_year` | `smallInteger('fiscal_year')->index()` | Tahun anggaran (mis. `2026`) |
| `open_date` | `date('open_date')` | Tanggal pembukaan pendaftaran |
| `deadline_date` | `date('deadline_date')->index()` | Batas akhir pendaftaran |
| `status` | `string('status', 20)->default('draft')->index()` | Nilai valid: `draft`, `upcoming`, `open`, `closed` |
| `summary` | `text('summary')` | Ringkasan singkat untuk tampilan kartu |
| `description` | `text('description')` | Deskripsi lengkap, syarat, dan jadwal |
| `guideline_url` | `string('guideline_url', 500)->nullable()` | Tautan buku panduan / formulir pengajuan |
| `banner_path` | `string('banner_path', 255)->nullable()` | Path relatif file poster di Storage |
| `user_id` | `foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()` | Relasi ke pembuat data |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 5.3 Tabel 2: `news`
| Kolom | Tipe Laravel Migration | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `title` | `string('title', 200)` | Judul berita |
| `slug` | `string('slug', 220)->unique()` | Slug unik |
| `category` | `string('category', 50)->default('Umum')` | Kategori berita (Penelitian, Pengabdian, Seminar) |
| `excerpt` | `text('excerpt')` | Kutipan ringkas |
| `content` | `text('content')` | Isi berita lengkap |
| `thumbnail_path` | `string('thumbnail_path', 255)->nullable()` | Path gambar thumbnail di Storage |
| `status` | `string('status', 20)->default('draft')->index()` | Nilai valid: `draft`, `published` |
| `published_at` | `timestamp('published_at')->nullable()->index()` | Tanggal publikasi |
| `user_id` | `foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()` | Penulis |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 5.4 Tabel 3: `announcements`
| Kolom | Tipe Laravel Migration | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `title` | `string('title', 200)` | Judul pengumuman |
| `slug` | `string('slug', 220)->unique()` | Slug unik |
| `content` | `text('content')` | Isi pengumuman |
| `attachment_url` | `string('attachment_url', 500)->nullable()` | Tautan dokumen lampiran |
| `is_pinned` | `boolean('is_pinned')->default(false)->index()` | Penanda pengumuman prioritas |
| `status` | `string('status', 20)->default('draft')->index()` | Nilai valid: `draft`, `published` |
| `published_at` | `timestamp('published_at')->nullable()->index()` | Tanggal publikasi |
| `user_id` | `foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()` | Pembuat |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 5.5 Tabel 4: `facilities`
| Kolom | Tipe Laravel Migration | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `name` | `string('name', 150)` | Nama fasilitas / pusat studi / lab |
| `slug` | `string('slug', 180)->unique()` | Slug unik |
| `category` | `string('category', 60)` | Jenis fasilitas (Laboratorium, Pusat Studi, Inkubator) |
| `location` | `string('location', 150)->nullable()` | Lokasi gedung/ruangan |
| `description` | `text('description')` | Deskripsi kapasitas dan layanan |
| `image_path` | `string('image_path', 255)->nullable()` | Path foto fasilitas di Storage |
| `is_active` | `boolean('is_active')->default(true)->index()` | Status tampil di publik |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 5.6 Tabel 5: `study_programs`
| Kolom | Tipe Laravel Migration | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `name` | `string('name', 150)` | Nama program studi |
| `slug` | `string('slug', 180)->unique()` | Slug unik |
| `faculty` | `string('faculty', 150)` | Nama fakultas |
| `degree_level` | `string('degree_level', 20)` | Jenjang (`D3`, `D4`, `S1`, `S2`, `S3`) |
| `research_focus` | `text('research_focus')->nullable()` | Bidang unggulan riset & pengabdian |
| `description` | `text('description')->nullable()` | Deskripsi singkat |
| `is_active` | `boolean('is_active')->default(true)->index()` | Status tampil di publik |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 5.7 Tabel 6: `institution_profiles`
| Kolom | Tipe Laravel Migration | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `key` | `string('key', 80)->unique()` | Kunci pengaturan (mis. `hero_title`, `chair_message`, `vision`, `mission`, `footer_address`) |
| `label` | `string('label', 150)` | Nama field di panel admin |
| `value` | `text('value')->nullable()` | Isi teks/HTML aman |
| `image_path` | `string('image_path', 255)->nullable()` | Path gambar (mis. foto Ketua LPPM / banner hero) |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

---

## 6. Kriteria Selesai (Definition of Done)

Proyek dinyatakan selesai apabila seluruh kriteria berikut terpenuhi:

1. **Desain & Ekspor UI:** Desain halaman publik dan admin selesai dibuat di Google Stitch (minimal 2 kali revisi tercatat di `docs/prompt-desain.md`) dan diekspor ke folder `design/` melalui MCP Stitch.
2. **Halaman Publik Lengkap & Responsif:** Seluruh fitur dasar portal (hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, footer) serta halaman daftar & detail modul khusus `grants` tampil rapi tanpa *horizontal overflow* pada lebar `360px` dan `1366px`.
3. **CRUD Admin & Validasi Server:** Seluruh modul (`grants`, `news`, `announcements`, `facilities`, `study_programs`, `institution_profiles`, `users`) berfungsi penuh dengan validasi server-side, paginasi, dan `slug` unik.
4. **RBAC Teruji:** Role `admin` dapat mengakses seluruh modul, sementara `editor` hanya dapat mengelola modul konten yang diizinkan dan **ditolak dengan HTTP 403** pada `/admin/users*` (serta `/admin/study-programs*` dan `/admin/profile*`).
5. **Automated Testing Lulus:** Minimal 5 *Feature Test* (termasuk uji penolakan `403` untuk `editor` pada manajemen pengguna dan CRUD `grants`) lulus 100% melalui perintah `php artisan test`.
6. **Portabilitas Database & Storage:** `php artisan migrate --seed` berjalan mulus di MySQL lokal dan PostgreSQL Supabase tanpa error tipe data; Data API Supabase dalam kondisi nonaktif; unggahan gambar tersimpan dan tampil dari Supabase Storage.
7. **Deployment & Keamanan:** Aplikasi live di Vercel (fitur publik & admin berjalan normal), kode terdorong ke GitHub tanpa `.env`, API key, atau kredensial sensitif, serta seluruh kode dapat dijelaskan saat demo.
