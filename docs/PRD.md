# PRD & Arsitektur Teknis: Portal Kelulusan, Logbook Karya & SEO Alumni SMK

**Status:** Decisions Locked — Siap Implementasi  
**Target Stack:** Laravel 13.x (PHP 8.3+), Blade SSR + Tailwind CSS + Alpine.js, MySQL 8.0 (Windows + Apache / Laragon-ready)  
**Prinsip Desain:** Ponytail (monolit modular, nol *over-engineering*, keamanan & privasi ketat *by-design*)

---

## 1. Assumptions & Boundaries

### Assumptions
1. **Single-School Deployment (v1):** Sistem melayani 1 institusi SMK per instalasi (tanpa multi-tenancy antar-sekolah di v1).
2. **Hosting Target (Windows + Apache):** Berjalan di lingkungan Windows + Apache (Laragon/XAMPP/Windows Server, PHP 8.3+ & MySQL 8.0). Pemrosesan gambar WebP (GD) berjalan *synchronous* saat upload dan `sitemap.xml` memakai cache driver `file`/`database` dengan invalidasi otomatis (tanpa ketergantungan `supervisor` Linux).
3. **Alur Pengisian Data (Anti-Cold Start & Fleksibel):** Siswa mulai mengisi logbook proyek/PKL/sertifikat sejak kelas XI–XII di bawah verifikasi Guru Produktif. Siswa kelas XI maupun XII bebas menentukan karya mana yang dipublikasikan (`public`) dan mana yang disimpan sebagai cadangan (`unlisted`/`private`).
4. **Kepatuhan UU PDP & Syarat SEO:** Publikasi ke Google (`seo_indexable = true`) berlaku bagi siswa aktif (kelas XI/XII) maupun alumni **hanya jika** memilih `visibility = 'public'`, memiliki persetujuan wali (`consent_by_guardian = true` untuk < 18 thn), dan lolos threshold kualitas anti-*thin content*.
5. **SKL Digital:** Surat Keterangan Lulus (SKL) di-render *on-the-fly* menjadi PDF dengan scan TTD Kepala Sekolah + stempel + QR Code verifikasi ke `/verify/{verification_code}` (tanpa TTE eksternal BSrE di v1).

### Boundaries
- **Always:**
  - Pisahkan zona **Publik SEO** (`/alumni/*`, `/karya/*`, hub direktori) dari zona **Privat** (`/cek-kelulusan`, `/verify/*`, `/portal/*`, `/admin/*`) via middleware, header HTTP (`X-Robots-Tag`), dan query scope.
  - Gunakan *Server-Side Rendering* (Blade) penuh untuk semua halaman publik agar HTML, meta tag, dan JSON-LD langsung terbaca Googlebot tanpa eksekusi JS.
  - Kunci (*immutable lock*) record resmi sekolah (status kelulusan, sertifikat terverifikasi, proyek disetujui guru) saat transisi `active` → `graduated`.
  - Validasi upload file (MIME type asli, ekstensi, ukuran maksimal ≤ 3MB) dan simpan dokumen sensitif di disk `private`, hanya thumbnail/foto karya publik di disk `public`.
- **Ask First:**
  - Integrasi pihak ketiga berbayar (SMTP khusus, WhatsApp Gateway, S3 Object Storage, BSrE).
  - Perubahan struktur `graduation_records` atau aturan default publikasi SEO.
- **Never:**
  - Mengekspos NIK, NISN lengkap, tanggal lahir, alamat rumah, nomor HP pribadi, atau nilai rapor angka mentah ke halaman publik, JSON-LD, sitemap, maupun `/verify/{code}`.
  - Menggunakan ID auto-increment (`1, 2, 3`) atau NISN sebagai parameter URL verifikasi HRD maupun slug profil publik.
  - Membiarkan alumni mengedit atau menghapus status kelulusan, nomor SKL, atau detail sertifikat yang sudah dikunci sekolah.
  - Memasang SPA/React/Inertia, *page builder* berat, atau Elasticsearch pada v1.

---

## 2. Capability Map

| Module ID | Responsibility | Depends On |
|---|---|---|
| `identity-access` | Auth multi-konteks (NISN/Email login, RBAC Admin TU, Guru, Siswa/Alumni), binding `personal_email` sebelum lulus, session & rate-limiting | — |
| `academic-master` | Master Jurusan (Kompetensi Keahlian), Angkatan/Tahun, Daftar Skill Tag, Mapping Guru Produktif ke Jurusan | `identity-access` |
| `portfolio-logbook` | Logbook karya/proyek kelas XI–XII & PKL, unggah bukti WebP, narasi studi kasus, approval & endorsement Guru Produktif, plus karya mandiri alumni (`alumni_self`) | `identity-access`, `academic-master` |
| `credential-vault` | Manajemen sertifikat (LSP/BNSP, Industri/PKL, Sekolah), validasi guru/admin, pemisahan dokumen privat vs badge/preview publik | `identity-access`, `academic-master` |
| `graduation-engine` | Impor/input kelulusan oleh TU, generate `verification_code` & PIN 6-digit, transisi `active` → `graduated`, penguncian *Immutable School Record*, gate `/cek-kelulusan` & render PDF SKL | `identity-access`, `academic-master`, `portfolio-logbook`, `credential-vault` |
| `hrd-verification` | Endpoint publik terproteksi `noindex` `/verify/{verification_code}` untuk validasi QR SKL & sertifikat tanpa membocorkan PII sensitif | `graduation-engine`, `credential-vault` |
| `seo-directory` | Profil publik `/alumni/{slug}`, detail karya `/karya/{slug}`, hub direktori (`/angkatan/{tahun}`, `/jurusan/{slug}`, `/keahlian/{slug}`), *quality gate* anti-thin content, JSON-LD generator, `sitemap.xml` & `robots.txt` | `academic-master`, `portfolio-logbook`, `credential-vault`, `graduation-engine` |

**Build Order:**  
`identity-access` → `academic-master` → `portfolio-logbook` & `credential-vault` (paralel) → `graduation-engine` → `hrd-verification` & `seo-directory` (paralel)

---

## 3. Arsitektur Sistem & Tech Stack

- **Backend:** Laravel 13.x (PHP 8.3+), MVC standar + Form Requests + Action Classes (`GraduateStudentAction`, `LockGraduationBatchAction`, `RecalculateSeoIndexabilityAction`).
- **Frontend:** Blade SSR + Tailwind CSS + Alpine.js (via Vite).
- **Database:** MySQL 8.0+ (`utf8mb4_unicode_ci`, `JSON` snapshot, `FULLTEXT` index).
- **PDF & QR:** `barryvdh/laravel-dompdf` (SKL PDF *on-the-fly*) + `bacon/bacon-qr-code` (SVG inline, tanpa `imagick`).
- **Image Processing:** `intervention/image` v3 (driver GD PHP) dijalankan *synchronous* saat upload (max 3MB, konversi ke WebP `1200px` + thumbnail `400px`).
- **Cache:** Driver `file`/`database`; `sitemap.xml` di-cache 6 jam dan auto-invalidate saat status karya/visibilitas berubah.
- **Storage Partitioning (Windows-Friendly):**
  - `storage/app/public/` (`public` disk via `php artisan storage:link` / `mklink /J`): avatar publik, galeri karya, logo jurusan.
  - `storage/app/private/` (`local` disk): scan sertifikat asli, template TTD/stempel Kepsek, CSV impor kelulusan.

---

## 4. Skema Database MySQL 8.0 (11 Tabel)

1. **`users`**: `id`, `name`, `email` (UNIQUE NULLABLE), `nisn` (`CHAR(10)` UNIQUE NULLABLE), `password`, `role` (`ENUM('admin','teacher','student')`), `email_verified_at`, `is_active`, `remember_token`, `timestamps`.
2. **`majors`**: `id`, `code` (UNIQUE), `name`, `slug` (UNIQUE), `description`, `competency_summary`, `timestamps`.
3. **`skills`**: `id`, `name` (UNIQUE), `slug` (UNIQUE), `category`, `timestamps`.
4. **`teacher_major`**: `user_id` (FK), `major_id` (FK), `PRIMARY KEY(user_id, major_id)`.
5. **`student_profiles`**: `id`, `user_id` (UNIQUE FK), `major_id` (FK), `cohort_year` (`YEAR`), `current_grade` (`ENUM('XI','XII','ALUMNI')`), `lifecycle_status` (`ENUM('active','graduated','dropped')`), `public_slug` (UNIQUE), `headline`, `bio_narrative`, `avatar_path`, `career_status` (`ENUM('studying','working','entrepreneur','seeking','unspecified')`), `current_company_or_campus`, `current_role_or_major`, `external_links` (`JSON`), `visibility` (`ENUM('public','unlisted','private') DEFAULT 'private'`), `consent_given_at`, `consent_by_guardian` (`BOOLEAN`), `seo_indexable` (`BOOLEAN DEFAULT false`), `birth_date` (`DATE`), `personal_email_bound_at`, `timestamps`, `softDeletes`.
6. **`student_skill`**: `student_profile_id` (FK), `skill_id` (FK), `is_verified` (`BOOLEAN`), `PRIMARY KEY(student_profile_id, skill_id)`.
7. **`portfolio_items`**: `id`, `student_profile_id` (FK), `title`, `slug` (UNIQUE), `category` (`ENUM('project','pkl','ukk','competition','alumni_work')`), `source_type` (`ENUM('school_logbook','alumni_self')`), `period_label`, `organization_name`, `problem_statement`, `process_and_role`, `outcome_summary`, `demo_url`, `repo_url`, `cover_image_path`, `gallery_paths` (`JSON`), `approval_status` (`ENUM('draft','submitted','approved','revision_needed','rejected')`), `reviewed_by` (FK), `reviewed_at`, `teacher_endorsement_note`, `is_locked` (`BOOLEAN`), `is_hidden_by_owner` (`BOOLEAN`), `timestamps`, `softDeletes`. (`FULLTEXT` pada `title, problem_statement, outcome_summary`).
8. **`portfolio_skill`**: `portfolio_item_id` (FK), `skill_id` (FK), `PRIMARY KEY(portfolio_item_id, skill_id)`.
9. **`certificates`**: `id`, `student_profile_id` (FK), `title`, `issuer_name`, `issuer_type` (`ENUM('lsp','industry','school','competition')`), `credential_number`, `issued_at`, `expires_at`, `document_path` (disk `private`), `verification_status` (`ENUM('pending','verified','rejected')`), `verified_by` (FK), `verified_at`, `is_locked` (`BOOLEAN`), `show_on_public_profile` (`BOOLEAN`), `timestamps`.
10. **`graduation_records`**: `id`, `student_profile_id` (UNIQUE FK `ON DELETE RESTRICT`), `graduation_year` (`YEAR`), `skl_number` (UNIQUE NULLABLE), `graduation_status` (`ENUM('passed','delayed','failed')`), `predicate`, `access_pin_hash`, `verification_code` (`CHAR(26)` UNIQUE ULID), `published_at`, `immutable_snapshot` (`JSON` + SHA-256), `locked_at`, `locked_by` (FK), `timestamps`.
11. **`audit_logs`**: `id`, `actor_id` (FK NULLABLE), `action`, `subject_type`, `subject_id`, `metadata` (`JSON`), `created_at`.

---

## 5. Routing & SEO Matrix

| Route | Zona | Aturan Robots & Header | Schema.org JSON-LD |
|---|---|---|---|
| `GET /` | Publik | `index, follow` | `WebSite` + `EducationalOrganization` + `SearchAction` |
| `GET /alumni` | Publik | `index, follow` (hanya `seo_indexable=true`) | `CollectionPage` |
| `GET /alumni/{slug}` | Publik | `private` → `404`; `public` & `seo_indexable=true` → `index, follow`; lainnya → `noindex, nofollow` | `ProfilePage` + `Person` + `EducationalOccupationalCredential` |
| `GET /karya/{slug}` | Publik | Karya `approved` & `is_hidden_by_owner=false`; pemilik `public` & narasi ≥ 120 kata → `index, follow`; lainnya → `noindex, follow` | `CreativeWork` + `BreadcrumbList` |
| `GET /angkatan/{tahun}` | Publik | Ada data → `index, follow`; kosong → `noindex, follow` | `CollectionPage` + `BreadcrumbList` |
| `GET /jurusan/{slug}` | Publik | `index, follow` | `CollectionPage` + `EducationalOrganization` + `BreadcrumbList` |
| `GET /keahlian/{slug}` | Publik | ≥ 2 item → `index, follow`; < 2 item → `noindex, follow` | `CollectionPage` + `BreadcrumbList` |
| `GET /sitemap.xml` | Crawler | `X-Robots-Tag: noindex` (cached 6h, chunked jika > 1000 URL) | XML Sitemap |
| `GET /robots.txt` | Crawler | `Disallow: /admin`, `/portal`, `/cek-kelulusan`, `/skl` | Plain text |
| `GET /verify/{verification_code}` | HRD | **`noindex, nofollow`** (`X-Robots-Tag`) | None |
| `GET/POST /cek-kelulusan` | Siswa | **`noindex, nofollow`**, throttle 5/15m, NISN + PIN 6-digit + DOB | None |
| `GET /skl/download` | Siswa | **`noindex, nofollow`** | None |
| `GET /portal/*` & `/admin/*` | Auth | **`noindex, nofollow`** | None |

---

## 6. Threshold SEO & Testing Criteria

- **Syarat `seo_indexable = true`:** `visibility == 'public'` AND `consent_by_guardian == true` AND `bio_narrative` ≥ 100 kata AND min. 1 karya `approved` (narasi ≥ 120 kata) AND min. 1 endorsement guru atau sertifikat terverifikasi.
- **Test Wajib (`php artisan test`):** RBAC isolation (`403` lintas jurusan), Privacy leak guard (`private` → `404`, nol NISN/DOB/PIN di HTML & JSON-LD), Immutable lock (`403` edit karya/sertifikat terkunci vs `200` update karir alumni), Gate rate-limit (`429`) & PDF download, Valid JSON-LD + sitemap filtering.
