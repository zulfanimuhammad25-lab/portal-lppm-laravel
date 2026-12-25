# AGENTS.md — Panduan Pengembangan Portal LPPM (Laravel 13)

Dokumen ini berisi aturan teknis yang **wajib dipatuhi** oleh seluruh AI coding agent (OpenCode, Antigravity IDE, dll.) selama membangun, memodifikasi, dan menguji proyek Portal Institusi LPPM dengan modul khusus Info Hibah Penelitian & Pengabdian (`grants`).

---

## 1. Sumber Kebenaran & Ruang Lingkup

- **PRD:** Selalu baca `docs/PRD.md` sebelum membuat migrasi, model, controller, rute, atau tampilan.
- **Referensi Desain:** Gunakan aset hasil ekspor Google Stitch di folder `design/` sebagai acuan tata letak, tipografi, warna, dan responsivitas.
- **Kejelasan Kode:** Tulis kode yang bersih, idiomatik, dan mudah dijelaskan oleh mahasiswa saat sesi demo. Hindari abstraksi berlebihan yang tidak diperlukan.

---

## 2. Aturan Stack Teknologi Wajib

1. **Backend — Laravel 13 (PHP 8.3+):**
   - Gunakan konvensi Laravel 13: registrasi middleware alias pada `bootstrap/app.php` (`withMiddleware`), bukan `app/Http/Kernel.php`.
   - Gunakan **Form Request** (`app/Http/Requests/...`) untuk seluruh validasi input server-side.
   - Gunakan **Eloquent ORM** dengan `$fillable` eksplisit pada setiap Model (dilarang menggunakan `$guarded = []` tanpa alasan kuat).
   - Gunakan paginasi bawaan (`->paginate(10)->withQueryString()`) untuk seluruh daftar konten publik dan tabel admin.
   - Pastikan setiap konten publik (`grants`, `news`, `announcements`, `facilities`, `study_programs`) memiliki `slug` unik dan mendukung *route model binding* berbasis `slug` pada rute publik.

2. **Templating — Blade:**
   - Pisahkan layout utama: `resources/views/layouts/public.blade.php` dan `resources/views/layouts/admin.blade.php`.
   - Pecah elemen berulang (navbar, footer, badge status hibah, kartu hibah, alert flash message, modal hapus) ke dalam Blade Components (`resources/views/components/`).
   - Gunakan `{{ $variable }}` untuk mencegah XSS; jangan gunakan `{!! !!}` kecuali pada konten yang sudah disanitasi ketat.
   - Sertakan `@csrf` dan `@method('PUT'|'DELETE')` pada setiap form mutasi.

3. **Styling — Tailwind CSS:**
   - Gunakan pendekatan **mobile-first** agar tampilan rapi pada viewport `360px` (mobile) maupun `1366px` (desktop) tanpa *horizontal scroll*.
   - Gunakan utility class Tailwind secara konsisten; hindari CSS inline yang tidak perlu.
   - Pastikan tabel di panel admin dibungkus `overflow-x-auto` agar tidak merusak layout pada layar `360px`.

4. **Interaktivitas — Alpine.js:**
   - Gunakan Alpine.js hanya untuk interaksi UI ringan: toggle menu navigasi mobile, dropdown profil, modal konfirmasi hapus, preview gambar sebelum unggah, dan tab/filter responsif.
   - **Dilarang** mengubah arsitektur menjadi SPA (Vue/React/Inertia) — seluruh rendering halaman utama tetap server-side dengan Blade.

---

## 3. Aturan Portabilitas Database (MySQL Lokal -> PostgreSQL Supabase)

Proyek dikembangkan secara lokal menggunakan **MySQL**, lalu dimigrasi ke **PostgreSQL di Supabase**. Agen **WAJIB** mematuhi aturan portabilitas berikut:

1. **DILARANG Menggunakan `ENUM` Native Database:**
   - Jangan pernah menulis `$table->enum(...)` di file migration.
   - Gunakan `$table->string('kolom', 20)` atau `$table->string('kolom', 30)` beserta `->index()`.
   - Definisikan daftar nilai valid menggunakan PHP Backed Enum di `app/Enums/` (mis. `UserRole`, `GrantCategory`, `GrantStatus`, `ContentStatus`) dan validasikan melalui `Rule::enum(...)` atau `Rule::in(...)` pada Form Request.

2. **Hindari Fitur & Sintaks Spesifik MySQL:**
   - Jangan gunakan tipe kolom `YEAR`, `unsignedTinyInteger` yang bergantung perilaku MySQL, atau `->after('kolom')` pada migration baru (PostgreSQL mengabaikan/tidak mendukung posisi kolom `AFTER`).
   - Jangan tulis raw SQL dengan backtick (`` ` ``), `IFNULL()`, `DATE_FORMAT()`, atau `MODIFY COLUMN`. Gunakan metode standar Query Builder / Eloquent.
   - Untuk pencarian teks (*search*) yang case-insensitive di MySQL dan PostgreSQL, hindari asumsi bahwa `LIKE` selalu case-insensitive di PostgreSQL. Gunakan pola aman lintas database, misalnya:
     ```php
     $query->whereRaw('LOWER(title) LIKE ?', ['%' . mb_strtolower($keyword) . '%']);
     ```
   - Gunakan nilai boolean eksplisit (`true` / `false`), bukan angka `1` / `0`, pada query kolom boolean (`is_active`, `is_pinned`).
   - Pastikan kolom uang seperti `budget_max` menggunakan `$table->decimal('budget_max', 15, 2)` dan tahun menggunakan `$table->smallInteger('fiscal_year')`.

3. **Penyimpanan Gambar (Local -> Supabase Storage):**
   - Simpan hanya path relatif file pada kolom database (`banner_path`, `thumbnail_path`, `image_path`).
   - Selalu unggah dan tampilkan file melalui abstraksi `Storage::disk(config('filesystems.media_disk', 'public'))` (menggunakan driver `s3` kompatibel S3 saat terhubung ke Supabase Storage).
   - Jangan pernah hardcode path `public/uploads/...` atau `asset('storage/...')` tanpa helper/accessor model yang membaca disk aktif.

4. **Keamanan & Konfigurasi Supabase/Vercel:**
   - **DILARANG** meng-commit `.env`, password database, Supabase service key, atau Stitch API key ke Git. Pastikan `.env` terdaftar di `.gitignore` dan hanya sediakan `.env.example` tanpa nilai rahasia.
   - Aplikasi berkomunikasi dengan Supabase melalui koneksi PostgreSQL langsung dan Storage — pastikan tidak mengandalkan Supabase Data API (PostgREST harus nonaktif).

---

## 4. Aturan RBAC & Penolakan HTTP 403

1. **Definisi Peran:**
   - `admin`: Akses penuh ke seluruh rute `/admin/*` termasuk manajemen pengguna (`/admin/users*`), program studi (`/admin/study-programs*`), dan profil institusi (`/admin/profile*`).
   - `editor`: Akses ke `/admin/dashboard`, `/admin/grants*`, `/admin/news*`, `/admin/announcements*`, dan `/admin/facilities*`.

2. **Implementasi Middleware:**
   - Buat middleware `App\Http\Middleware\EnsureUserHasRole` dan daftarkan alias `'role'` di `bootstrap/app.php`.
   - Jika `auth()->user()->role` tidak termasuk dalam daftar role yang diizinkan, middleware **WAJIB** memanggil `abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.')`.
   - **Dilarang** mengalihkan (`redirect`) `editor` ke dashboard saat mengakses `/admin/users*` — respons harus eksplisit **HTTP 403 Forbidden**.
   - Terapkan middleware `['auth', 'role:admin']` pada seluruh grup rute `/admin/users*`, `/admin/study-programs*`, dan `/admin/profile*`.

3. **Pencegahan Self-Delete & Inactive User:**
   - Admin tidak boleh menghapus akunnya sendiri melalui `UserController@destroy`.
   - User dengan `is_active = false` ditolak saat login.

---

## 5. Konvensi Penamaan & Struktur Modul Khusus (`grants`)

- **Model:** `App\Models\Grant` (tabel `grants`)
- **Enums:** `App\Enums\GrantCategory` (`penelitian`, `pengabdian`), `App\Enums\GrantStatus` (`draft`, `upcoming`, `open`, `closed`)
- **Controller Publik:** `App\Http\Controllers\PublicGrantController` (`index`, `show`)
- **Controller Admin:** `App\Http\Controllers\Admin\GrantController` (resource controller)
- **Form Request:** `App\Http\Requests\StoreGrantRequest`, `App\Http\Requests\UpdateGrantRequest`
- **Factory & Seeder:** `GrantFactory` dan `GrantSeeder` yang menyediakan minimal 12 data contoh realistis (campuran kategori penelitian & pengabdian serta berbagai status) agar paginasi dan filter langsung dapat diuji.

---

## 6. Checklist Pengujian (`php artisan test`)

Setiap perubahan fitur backend atau RBAC **wajib** diverifikasi dengan menjalankan `php artisan test` hingga seluruh test berstatus **PASS (hijau)**. Proyek wajib memiliki **minimal 5 Feature Test** yang mencakup skenario berikut:

- [ ] **Test 1 — Halaman Publik & Modul Khusus (`PublicPortalTest`):**
  - Beranda (`/`), daftar hibah (`/hibah`), detail hibah berbasis slug (`/hibah/{slug}`), berita, pengumuman, program studi, dan fasilitas mengembalikan status `200`.
  - Hibah berstatus `draft` tidak muncul di daftar/detail publik (`404`).
  - Filter kategori (`penelitian`/`pengabdian`) dan status pada `/hibah` bekerja akurat.
- [ ] **Test 2 — Proteksi Autentikasi Admin (`AdminAuthTest`):**
  - Pengunjung tanpa login (guest) yang mengakses `/admin/dashboard`, `/admin/grants`, dan `/admin/users` diarahkan ke `/login` (`302`).
  - User dengan kredensial valid berhasil login ke dashboard admin.
- [ ] **Test 3 — Penolakan RBAC HTTP 403 untuk Editor (`UserManagementRbacTest` — WAJIB):**
  - User dengan role `editor` mengakses `GET /admin/users` -> wajib menerima **`403 Forbidden`**.
  - User dengan role `editor` mengakses `GET /admin/users/create` -> wajib menerima **`403 Forbidden`**.
  - User dengan role `editor` mengirim `POST /admin/users` -> wajib menerima **`403 Forbidden`** dan data tidak tersimpan di DB.
  - User dengan role `editor` mengirim `PUT /admin/users/{user}` dan `DELETE /admin/users/{user}` -> wajib menerima **`403 Forbidden`**.
  - User dengan role `admin` mengakses `GET /admin/users` dan membuat pengguna baru -> berhasil (`200` / `302`).
- [ ] **Test 4 — CRUD Modul Khusus `grants` (`GrantCrudTest`):**
  - Role `admin` dan `editor` dapat membuat, mengubah, dan menghapus data di tabel `grants`.
  - Pembuatan hibah menghasilkan `slug` unik; pengiriman `slug` duplikat atau `deadline_date` lebih awal dari `open_date` ditolak validasi server.
- [ ] **Test 5 — Validasi Server & Paginasi Konten (`ContentValidationAndPaginationTest`):**
  - Input kosong atau nilai `category`/`status` di luar daftar valid ditolak oleh Form Request (`assertSessionHasErrors`).
  - Daftar `/hibah` dan `/admin/grants` melakukan paginasi dengan benar saat jumlah data melebihi batas per halaman.
- [ ] **Verifikasi Tambahan Sebelum Commit:**
  - Jalankan `php artisan migrate:fresh --seed` tanpa error.
  - Jalankan `php artisan test` dan pastikan 0 failed, 0 skipped.
  - Pastikan tidak ada `$table->enum(` di seluruh folder `database/migrations/`.
  - Pastikan tidak ada file `.env` atau kredensial rahasia di `git status`.
