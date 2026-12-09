# Prompt Pack untuk Teman (Portal Kelulusan, Logbook Karya & SEO Alumni SMK)

## Cara Pakai Singkat
1. Pastikan di PC sudah terpasang **Laragon / XAMPP (Windows + Apache)** dengan **PHP 8.3+**, **MySQL 8.0+**, **Composer**, dan **Node.js**.
2. Buat folder project kosong (misal `portal-alumni-smk`), lalu salin `PRD.md` ke root project (misal `docs/PRD.md`).
3. Jika memakai AI Agent yang mendukung Skills (Antigravity / Claude Code / Cursor):
   - Salin folder `skills/smk-alumni-seo-portal/` ke direktori skills global/project (misal `~/.gemini/config/skills/smk-alumni-seo-portal/` atau `.claude/skills/smk-alumni-seo-portal/`).
4. Nyalakan **Apache + MySQL** di Laragon, lalu paste salah satu prompt di bawah ini.

---

## Opsi A — Prompt Lengkap (Rencana dulu, lalu bangun bertahap)

```text
Kamu adalah Senior Laravel Fullstack Engineer. Baca dokumen `docs/PRD.md` dan ikuti seluruh aturan di skill `smk-alumni-seo-portal`.

Kita akan membangun aplikasi **Portal Kelulusan, Logbook Karya & SEO Alumni SMK** dengan stack:
- Laravel 13.x (PHP 8.3+), Blade SSR + Tailwind CSS + Alpine.js
- MySQL 8.0 (target server Windows + Apache / Laragon)
- Package inti: `barryvdh/laravel-dompdf`, `bacon/bacon-qr-code` (SVG QR), `intervention/image` v3 (GD WebP sync), dan `pestphp/pest` untuk automated testing.

Aturan wajib sebelum dan selama pengerjaan:
1. Jangan langsung menulis semua kode sekaligus. Pertama, buat Implementation Plan bertahap (Phase 1: Foundation & DB -> Phase 2: Logbook, Credential Vault & Consent -> Phase 3: Graduation Lock, SKL PDF & HRD Verify -> Phase 4: Programmatic SEO & Directory) lalu minta konfirmasi saya sebelum mulai eksekusi Phase 1.
2. Patuhi prinsip modular monolith tanpa over-engineering (jangan pakai React/Inertia/SPA atau background worker Linux `supervisor` karena targetnya Windows + Apache).
3. Pisahkan ketat Zona Publik SEO (`/alumni/*`, `/karya/*`, hub direktori), Zona Verifikasi HRD (`/verify/{code}` berheader `X-Robots-Tag: noindex, nofollow`), dan Zona Privat (`/cek-kelulusan`, `/skl/download`, `/portal/*`, `/admin/*`).
4. Jangan pernah membocorkan PII sensitif (`nisn`, `birth_date`, PIN, nilai angka rapor) ke halaman publik, JSON-LD, sitemap, atau `/verify/{code}`.
5. Setiap selesai 1 phase, wajib tulis dan jalankan Feature Test Pest (`php artisan test`) sesuai Acceptance Criteria phase tersebut dan pastikan semuanya pass sebelum lanjut ke phase berikutnya.

Mulai sekarang dengan memeriksa versi PHP/Composer/MySQL di environment ini, lalu susun Implementation Plan-nya untuk saya review.
```

---

## Opsi B — Prompt Cepat (Jika AI Agent tidak pakai folder Skills)

```text
Baca `docs/PRD.md` sebagai spesifikasi tunggal proyek ini. Bangun aplikasi Laravel 13 (PHP 8.3+, Blade SSR + Tailwind CSS + Alpine.js, MySQL 8.0, kompatibel Windows + Apache / Laragon) dengan prinsip berikut:

1. **Anti-Cold Start:** Siswa kelas XI–XII mengisi logbook karya (`portfolio_items`) dan sertifikat (`certificates`) secara bertahap dan di-review Guru Produktif sesuai jurusan binaannya (`teacher_major`).
2. **Immutable School Record + Living Alumni:** Saat admin TU mengunci kelulusan (`LockGraduationBatchAction`), status lulus `passed`, karya `approved`, dan sertifikat `verified` dikunci permanen (`is_locked = true` + snapshot JSON SHA-256), sedangkan alumni tetap bisa login via `personal_email` untuk memperbarui status karir dan menambah karya mandiri (`alumni_self`).
3. **Privasi & UU PDP:** Default profil `private`. Profil masuk indeks Google (`seo_indexable = true`) hanya jika `visibility = public`, `consent_by_guardian = true`, `bio_narrative` >= 100 kata, punya >= 1 karya `approved` (>= 120 kata), dan >= 1 endorsement guru atau sertifikat terverifikasi.
4. **Gate & Verifikasi:** `/cek-kelulusan` memakai NISN + PIN 6-digit + Tanggal Lahir (throttle 5x/15m), output PDF SKL via `dompdf` + QR SVG (`bacon/bacon-qr-code`) menuju `/verify/{ulid_code}` yang berheader `X-Robots-Tag: noindex, nofollow`.
5. **SEO Blade SSR:** Profil `/alumni/{slug}`, `/karya/{slug}`, hub `/angkatan/{tahun}`, `/jurusan/{slug}`, `/keahlian/{slug}`, JSON-LD valid (`ProfilePage`, `Person`, `CreativeWork`, `EducationalOccupationalCredential`), serta cached `sitemap.xml` (auto-invalidate tanpa daemon queue Linux).

Kerjakan per fase (mulai dari scaffold, migrasi MySQL, dan seeder dulu), dan verifikasi setiap fase dengan `php artisan test`.
```
