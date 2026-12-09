<?php

namespace Database\Seeders;

use App\Enums\AnnouncementCategory;
use App\Enums\ApprovalStatus;
use App\Enums\CareerStatus;
use App\Enums\CertificateIssuerType;
use App\Enums\GraduationStatus;
use App\Enums\LifecycleStatus;
use App\Enums\PortfolioCategory;
use App\Enums\PortfolioSourceType;
use App\Enums\ProfileVisibility;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Certificate;
use App\Models\GraduationRecord;
use App\Models\Major;
use App\Models\PortfolioItem;
use App\Models\SchoolAnnouncement;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSchoolSeeder extends Seeder
{
    public function run(): void
    {
        $rpl = Major::where('code', 'RPL')->firstOrFail();
        $tkj = Major::where('code', 'TKJ')->firstOrFail();
        $dkv = Major::where('code', 'DKV')->firstOrFail();
        $akl = Major::where('code', 'AKL')->firstOrFail();

        $admin = User::updateOrCreate(
            ['email' => 'tu@smkn1.sch.id'],
            [
                'name' => 'Admin TU SMKN 1',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $teacherRpl = User::updateOrCreate(
            ['email' => 'guru.rpl@smkn1.sch.id'],
            [
                'name' => 'Pak Hendra Wijaya, S.Kom',
                'password' => Hash::make('password'),
                'role' => UserRole::Teacher,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $teacherRpl->assignedMajors()->sync([$rpl->id]);

        $teacherTkj = User::updateOrCreate(
            ['email' => 'guru.tkj@smkn1.sch.id'],
            [
                'name' => 'Bu Ratna Sari, S.T',
                'password' => Hash::make('password'),
                'role' => UserRole::Teacher,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $teacherTkj->assignedMajors()->sync([$tkj->id]);

        $teacherDkv = User::updateOrCreate(
            ['email' => 'guru.dkv@smkn1.sch.id'],
            [
                'name' => 'Pak Bagus Prakoso, S.Sn',
                'password' => Hash::make('password'),
                'role' => UserRole::Teacher,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $teacherDkv->assignedMajors()->sync([$dkv->id]);

        $teacherAkl = User::updateOrCreate(
            ['email' => 'guru.akl@smkn1.sch.id'],
            [
                'name' => 'Bu Dewi Lestari, S.E',
                'password' => Hash::make('password'),
                'role' => UserRole::Teacher,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $teacherAkl->assignedMajors()->sync([$akl->id]);

        // Siswa Aktif Kelas XII RPL
        $activeStudentUser = User::updateOrCreate(
            ['nisn' => '0081234561'],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@gmail.com',
                'password' => Hash::make('password'),
                'role' => UserRole::Student,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $activeProfile = StudentProfile::updateOrCreate(
            ['user_id' => $activeStudentUser->id],
            [
                'major_id' => $rpl->id,
                'cohort_year' => 2026,
                'current_grade' => 'XII',
                'lifecycle_status' => LifecycleStatus::Active,
                'public_slug' => 'budi-santoso-rpl-2026',
                'headline' => 'Calon Fullstack Web Developer Kelas XII RPL',
                'bio_narrative' => 'Siswa kelas XII jurusan Rekayasa Perangkat Lunak yang aktif membangun aplikasi berbasis Laravel dan MySQL untuk kebutuhan administrasi sekolah serta proyek PKL di industri perangkat lunak lokal.',
                'visibility' => ProfileVisibility::Private,
                'consent_by_guardian' => false,
                'seo_indexable' => false,
                'birth_date' => '2008-04-12',
                'personal_email_bound_at' => now(),
            ]
        );

        // Alumni Lulus 2025 dengan profil SEO lengkap (existing)
        $alumniUser = User::updateOrCreate(
            ['nisn' => '0079876543'],
            [
                'name' => 'Aulia Rahmawati',
                'email' => 'aulia.rahmawati@gmail.com',
                'password' => Hash::make('password'),
                'role' => UserRole::Student,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $bioLong = implode(' ', array_fill(0, 18, 'Lulusan Rekayasa Perangkat Lunak SMK Negeri 1 yang berpengalaman merancang aplikasi sistem informasi sekolah, REST API Laravel, serta pengelolaan basis data MySQL pada proyek PKL dan UKK.'));

        $alumniProfile = StudentProfile::updateOrCreate(
            ['user_id' => $alumniUser->id],
            [
                'major_id' => $rpl->id,
                'cohort_year' => 2025,
                'current_grade' => 'ALUMNI',
                'lifecycle_status' => LifecycleStatus::Graduated,
                'public_slug' => 'aulia-rahmawati-rpl-2025',
                'headline' => 'Junior Laravel Backend Developer',
                'bio_narrative' => $bioLong,
                'career_status' => CareerStatus::Working,
                'current_company_or_campus' => 'PT Solusi Digital Nusantara',
                'current_role_or_major' => 'Junior Backend Developer',
                'external_links' => ['github' => 'https://github.com/aulia-rpl'],
                'visibility' => ProfileVisibility::Public,
                'consent_given_at' => now()->subMonths(6),
                'consent_by_guardian' => true,
                'seo_indexable' => true,
                'birth_date' => '2007-08-17',
                'personal_email_bound_at' => now()->subMonths(6),
            ]
        );

        $laravelSkill = Skill::firstOrCreate(['slug' => 'laravel'], ['name' => 'Laravel', 'category' => 'Pemrograman']);
        $mysqlSkill = Skill::firstOrCreate(['slug' => 'mysql'], ['name' => 'MySQL', 'category' => 'Basis Data']);
        $mikrotikSkill = Skill::firstOrCreate(['slug' => 'mikrotik'], ['name' => 'MikroTik', 'category' => 'Jaringan']);
        $linuxSkill = Skill::firstOrCreate(['slug' => 'linux-server'], ['name' => 'Linux Server', 'category' => 'Infrastruktur']);
        $figmaSkill = Skill::firstOrCreate(['slug' => 'figma-uiux'], ['name' => 'Figma UI/UX', 'category' => 'Desain']);
        $illustratorSkill = Skill::firstOrCreate(['slug' => 'adobe-illustrator'], ['name' => 'Adobe Illustrator', 'category' => 'Desain']);
        $accountingSkill = Skill::firstOrCreate(['slug' => 'accurate-accounting'], ['name' => 'Accurate Accounting', 'category' => 'Keuangan']);
        $taxSkill = Skill::firstOrCreate(['slug' => 'perpajakan'], ['name' => 'Perpajakan', 'category' => 'Keuangan']);

        $alumniProfile->skills()->sync([
            $laravelSkill->id => ['is_verified' => true],
            $mysqlSkill->id => ['is_verified' => true],
        ]);
        $activeProfile->skills()->sync([
            $laravelSkill->id => ['is_verified' => false],
        ]);

        $portfolio = PortfolioItem::firstOrCreate(
            ['slug' => 'sistem-inventaris-lab-rpl-smkn1'],
            [
                'student_profile_id' => $alumniProfile->id,
                'title' => 'Sistem Inventaris Lab RPL SMKN 1',
                'category' => PortfolioCategory::Ukk,
                'source_type' => PortfolioSourceType::SchoolLogbook,
                'period_label' => 'UKK 2025',
                'organization_name' => 'SMK Negeri 1 Nusantara',
                'problem_statement' => implode(' ', array_fill(0, 12, 'Pencatatan peminjaman perangkat keras dan inventaris laboratorium RPL sebelumnya masih dilakukan secara manual menggunakan buku catatan kertas sehingga rawan selisih stok.')),
                'process_and_role' => implode(' ', array_fill(0, 12, 'Saya merancang skema basis data MySQL, membuat modul peminjaman berbasis Laravel Blade SSR, autentikasi petugas lab, serta pencetakan laporan stok harian otomatis.')),
                'outcome_summary' => implode(' ', array_fill(0, 12, 'Aplikasi berhasil memangkas waktu rekapitulasi barang hingga tujuh puluh persen dan digunakan langsung oleh teknisi laboratorium pada ujian kompetensi keahlian.')),
                'approval_status' => ApprovalStatus::Approved,
                'reviewed_by' => $teacherRpl->id,
                'reviewed_at' => now()->subMonths(7),
                'teacher_endorsement_note' => 'Karya UKK terbaik dengan struktur database rapi dan pengujian lengkap.',
                'is_locked' => true,
                'is_hidden_by_owner' => false,
            ]
        );
        $portfolio->skills()->sync([$laravelSkill->id, $mysqlSkill->id]);

        Certificate::firstOrCreate(
            [
                'student_profile_id' => $alumniProfile->id,
                'credential_number' => 'BNSP-RPL-2025-0012',
            ],
            [
                'title' => 'Sertifikat Kompetensi Pemrograman Web Madya',
                'issuer_name' => 'LSP P1 SMKN 1 Nusantara',
                'issuer_type' => CertificateIssuerType::Lsp,
                'issued_at' => '2025-04-20',
                'verification_status' => VerificationStatus::Verified,
                'verified_by' => $teacherRpl->id,
                'verified_at' => now()->subMonths(7),
                'is_locked' => true,
                'show_on_public_profile' => true,
            ]
        );

        $this->seedGraduationRecord(
            profile: $alumniProfile,
            majorName: $rpl->name,
            studentName: $alumniUser->name,
            sklNumber: '421.5/012/SMK/2025',
            predicate: 'Sangat Memuaskan',
            verificationCode: '01JSMKN1ALUMNI2025VERIF001',
            adminId: $admin->id
        );

        // 3 Alumni tambahan terkurasi (TKJ, DKV, AKL)
        $additionalAlumni = [
            [
                'nisn' => '0079876544',
                'name' => 'Dimas Pratama',
                'email' => 'dimas.pratama@gmail.com',
                'major' => $tkj,
                'teacher' => $teacherTkj,
                'slug' => 'dimas-pratama-tkj-2025',
                'headline' => 'Network Operations Engineer (NOC)',
                'bio' => implode(' ', array_fill(0, 14, 'Lulusan Teknik Komputer dan Jaringan SMK Negeri 1 Nusantara yang terbiasa menangani konfigurasi routing MikroTik, manajemen VLAN gedung bertingkat, serta administrasi Linux Server untuk layanan monitoring jaringan sekolah dan mitra ISP.')),
                'career_status' => CareerStatus::Working,
                'company' => 'PT Akses Lintas Data',
                'role' => 'Junior Network Engineer',
                'links' => ['linkedin' => 'https://linkedin.com/in/dimas-tkj'],
                'birth_date' => '2007-05-14',
                'skills' => [$mikrotikSkill, $linuxSkill],
                'work_slug' => 'implementasi-failover-mikrotik-vlan-smkn1',
                'work_title' => 'Implementasi Failover Dual-ISP MikroTik & VLAN Sekolah',
                'work_category' => PortfolioCategory::Pkl,
                'work_period' => 'PKL 2025',
                'work_org' => 'PT Akses Lintas Data',
                'work_problem' => implode(' ', array_fill(0, 8, 'Jaringan laboratorium dan administrasi sekolah kerap mengalami gangguan koneksi saat jalur utama ISP mengalami penurunan kualitas maupun putus mendadak di jam belajar.')),
                'work_process' => implode(' ', array_fill(0, 8, 'Saya merancang topologi VLAN terpisah per unit, menerapkan failover gateway otomatis pada router MikroTik, serta memasang server monitoring berbasis Linux untuk memantau latensi harian.')),
                'work_outcome' => implode(' ', array_fill(0, 8, 'Ketersediaan jaringan meningkat hingga sembilan puluh sembilan persen selama masa uji coba dan dokumentasi topologi dijadikan standar operasional teknisi lab.')),
                'endorsement' => 'Topologi jaringan solid, konfigurasi firewall dan failover berjalan stabil saat uji beban.',
                'cert_number' => 'BNSP-TKJ-2025-0044',
                'cert_title' => 'Sertifikat Kompetensi Administrasi Infrastruktur Jaringan',
                'skl_number' => '421.5/044/SMK/2025',
                'predicate' => 'Sangat Memuaskan',
                'verification_code' => '01JSMKN1ALUMNI2025VERIF002',
            ],
            [
                'nisn' => '0079876545',
                'name' => 'Nayla Putri Maharani',
                'email' => 'nayla.putri@gmail.com',
                'major' => $dkv,
                'teacher' => $teacherDkv,
                'slug' => 'nayla-putri-maharani-dkv-2025',
                'headline' => 'Founder Studio Desain & UI/UX Freelancer',
                'bio' => implode(' ', array_fill(0, 14, 'Lulusan Desain Komunikasi Visual SMK Negeri 1 Nusantara yang berfokus pada perancangan identitas merek UMKM, sistem desain antarmuka Figma UI/UX, dan produksi aset vektor komersial dengan pendekatan riset pengguna yang terukur.')),
                'career_status' => CareerStatus::Entrepreneur,
                'company' => 'Karsa Visual Studio',
                'role' => 'Brand & UI/UX Designer',
                'links' => ['behance' => 'https://behance.net/nayla-dkv'],
                'birth_date' => '2007-11-03',
                'skills' => [$figmaSkill, $illustratorSkill],
                'work_slug' => 'rebranding-kemasan-umkm-batik-nusantara',
                'work_title' => 'Rebranding Identitas & Prototipe Katalog Digital UMKM Batik',
                'work_category' => PortfolioCategory::Project,
                'work_period' => 'Proyek XII 2025',
                'work_org' => 'Sentra Batik Nusantara',
                'work_problem' => implode(' ', array_fill(0, 8, 'Produk UMKM batik lokal memiliki kualitas kain unggul namun kemasan dan katalog pemesanannya masih belum seragam sehingga sulit menembus pasar ritel modern.')),
                'work_process' => implode(' ', array_fill(0, 8, 'Saya menyusun pedoman identitas visual di Adobe Illustrator, merancang prototipe katalog interaktif menggunakan Figma, dan melakukan uji keterbacaan bersama pemilik usaha.')),
                'work_outcome' => implode(' ', array_fill(0, 8, 'Sistem kemasan baru meningkatkan daya tarik display pameran sekolah serta mempercepat alur pemesanan grosir melalui katalog digital yang siap pakai.')),
                'endorsement' => 'Eksekusi tipografi, hierarki visual, dan komponen prototipe sangat matang untuk tingkat SMK.',
                'cert_number' => 'BNSP-DKV-2025-0045',
                'cert_title' => 'Sertifikat Kompetensi Desain Grafis & Antarmuka Digital',
                'skl_number' => '421.5/045/SMK/2025',
                'predicate' => 'Sangat Memuaskan',
                'verification_code' => '01JSMKN1ALUMNI2025VERIF003',
            ],
            [
                'nisn' => '0079876546',
                'name' => 'Rizky Maulana',
                'email' => 'rizky.maulana@gmail.com',
                'major' => $akl,
                'teacher' => $teacherAkl,
                'slug' => 'rizky-maulana-akl-2025',
                'headline' => 'Mahasiswa Akuntansi & Asisten Pembukuan',
                'bio' => implode(' ', array_fill(0, 14, 'Lulusan Akuntansi dan Keuangan Lembaga SMK Negeri 1 Nusantara yang menempuh studi sarjana akuntansi sambil membantu penyusunan laporan keuangan UMKM, rekonsiliasi bank, dan pelaporan perpajakan menggunakan Accurate Accounting.')),
                'career_status' => CareerStatus::Studying,
                'company' => 'Politeknik Negeri Jakarta',
                'role' => 'D4 Akuntansi Keuangan',
                'links' => ['linkedin' => 'https://linkedin.com/in/rizky-akl'],
                'birth_date' => '2007-02-22',
                'skills' => [$accountingSkill, $taxSkill],
                'work_slug' => 'digitalisasi-siklus-akuntansi-koperasi-sekolah',
                'work_title' => 'Digitalisasi Siklus Akuntansi & Pajak Koperasi Sekolah',
                'work_category' => PortfolioCategory::Ukk,
                'work_period' => 'UKK 2025',
                'work_org' => 'Koperasi Siswa SMKN 1 Nusantara',
                'work_problem' => implode(' ', array_fill(0, 8, 'Rekapitulasi transaksi penjualan harian dan perhitungan sisa hasil usaha koperasi sekolah sebelumnya sering terlambat karena pencatatan masih tersebar di beberapa buku kas.')),
                'work_process' => implode(' ', array_fill(0, 8, 'Saya memigrasikan daftar akun ke sistem Accurate Accounting, menyusun jurnal penyesuaian akhir periode, serta menyiapkan lembar kerja perhitungan pajak sederhana.')),
                'work_outcome' => implode(' ', array_fill(0, 8, 'Laporan laba rugi dan neraca saldo kini dapat diterbitkan tepat waktu setiap akhir bulan dengan selisih rekonsiliasi kas nol rupiah.')),
                'endorsement' => 'Ketelitian jurnal penyesuaian dan kepatuhan klasifikasi akun pajak dinilai sangat baik.',
                'cert_number' => 'BNSP-AKL-2025-0046',
                'cert_title' => 'Sertifikat Kompetensi Teknisi Akuntansi Yunior',
                'skl_number' => '421.5/046/SMK/2025',
                'predicate' => 'Memuaskan',
                'verification_code' => '01JSMKN1ALUMNI2025VERIF004',
            ],
        ];

        foreach ($additionalAlumni as $data) {
            $user = User::updateOrCreate(
                ['nisn' => $data['nisn']],
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make('password'),
                    'role' => UserRole::Student,
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            $profile = StudentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'major_id' => $data['major']->id,
                    'cohort_year' => 2025,
                    'current_grade' => 'ALUMNI',
                    'lifecycle_status' => LifecycleStatus::Graduated,
                    'public_slug' => $data['slug'],
                    'headline' => $data['headline'],
                    'bio_narrative' => $data['bio'],
                    'career_status' => $data['career_status'],
                    'current_company_or_campus' => $data['company'],
                    'current_role_or_major' => $data['role'],
                    'external_links' => $data['links'],
                    'visibility' => ProfileVisibility::Public,
                    'consent_given_at' => now()->subMonths(6),
                    'consent_by_guardian' => true,
                    'seo_indexable' => true,
                    'birth_date' => $data['birth_date'],
                    'personal_email_bound_at' => now()->subMonths(6),
                ]
            );

            $skillSync = [];
            foreach ($data['skills'] as $skill) {
                $skillSync[$skill->id] = ['is_verified' => true];
            }
            $profile->skills()->sync($skillSync);

            $work = PortfolioItem::firstOrCreate(
                ['slug' => $data['work_slug']],
                [
                    'student_profile_id' => $profile->id,
                    'title' => $data['work_title'],
                    'category' => $data['work_category'],
                    'source_type' => PortfolioSourceType::SchoolLogbook,
                    'period_label' => $data['work_period'],
                    'organization_name' => $data['work_org'],
                    'problem_statement' => $data['work_problem'],
                    'process_and_role' => $data['work_process'],
                    'outcome_summary' => $data['work_outcome'],
                    'approval_status' => ApprovalStatus::Approved,
                    'reviewed_by' => $data['teacher']->id,
                    'reviewed_at' => now()->subMonths(7),
                    'teacher_endorsement_note' => $data['endorsement'],
                    'is_locked' => true,
                    'is_hidden_by_owner' => false,
                ]
            );
            $work->skills()->sync(collect($data['skills'])->pluck('id')->all());

            Certificate::firstOrCreate(
                [
                    'student_profile_id' => $profile->id,
                    'credential_number' => $data['cert_number'],
                ],
                [
                    'title' => $data['cert_title'],
                    'issuer_name' => 'LSP P1 SMKN 1 Nusantara',
                    'issuer_type' => CertificateIssuerType::Lsp,
                    'issued_at' => '2025-04-22',
                    'verification_status' => VerificationStatus::Verified,
                    'verified_by' => $data['teacher']->id,
                    'verified_at' => now()->subMonths(7),
                    'is_locked' => true,
                    'show_on_public_profile' => true,
                ]
            );

            $this->seedGraduationRecord(
                profile: $profile,
                majorName: $data['major']->name,
                studentName: $user->name,
                sklNumber: $data['skl_number'],
                predicate: $data['predicate'],
                verificationCode: $data['verification_code'],
                adminId: $admin->id
            );
        }

        // 4 Pengumuman Resmi Sekolah
        $announcements = [
            [
                'slug' => 'pengumuman-kelulusan-dan-unduh-skl-digital-2026',
                'title' => 'Pengumuman Kelulusan & Panduan Unduh SKL Digital Ber-QR',
                'category' => AnnouncementCategory::Kelulusan,
                'summary' => 'Siswa kelas XII dapat memeriksa status kelulusan dan mengunduh SKL PDF ber-QR resmi melalui gerbang NISN dan PIN 6-digit.',
                'body' => "Tata Usaha SMK Negeri 1 Nusantara mengumumkan bahwa layanan pemeriksaan status kelulusan dan pengunduhan Surat Keterangan Lulus (SKL) Digital telah aktif.\n\nSiswa wajib menyiapkan NISN 10-digit, tanggal lahir, serta PIN akses 6-digit yang dibagikan oleh wali kelas atau admin TU. Dokumen SKL PDF dilengkapi kode QR terverifikasi SHA-256 yang dapat dipindai langsung oleh perguruan tinggi maupun tim rekrutmen perusahaan tanpa memaparkan data pribadi siswa.",
                'is_pinned' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'slug' => 'rekrutmen-bersama-mitra-bkk-industri-teknologi-2026',
                'title' => 'Rekrutmen Bersama Mitra Industri BKK SMK Negeri 1 Nusantara',
                'category' => AnnouncementCategory::Bkk,
                'summary' => 'Bursa Kerja Khusus membuka pendaftaran seleksi teknisi jaringan, developer Laravel, desainer UI/UX, dan staf akuntansi untuk alumni.',
                'body' => "Bursa Kerja Khusus (BKK) SMK Negeri 1 Nusantara bekerja sama dengan mitra industri membuka kesempatan rekrutmen bagi lulusan jurusan RPL, TKJ, DKV, dan AKL.\n\nPelamar sangat dianjurkan melengkapi portofolio karya tervalidasi guru serta mengaktifkan tautan profil publik pada Portal Alumni agar tim HRD dapat meninjau bukti kompetensi secara langsung.",
                'is_pinned' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'slug' => 'jadwal-verifikasi-logbook-ukk-dan-sertifikat-lsp',
                'title' => 'Batas Akhir Pengajuan Logbook UKK & Verifikasi Sertifikat LSP P1',
                'category' => AnnouncementCategory::Akademik,
                'summary' => 'Siswa kelas XII diminta menyelesaikan unggahan studi kasus UKK dan sertifikat kompetensi sebelum penguncian data kelulusan.',
                'body' => "Guru Produktif masing-masing kompetensi keahlian akan melakukan peninjauan akhir terhadap logbook karya UKK, laporan PKL, dan dokumen sertifikat LSP P1.\n\nPastikan deskripsi masalah, peran pengerjaan, dan capaian hasil ditulis lengkap minimal 120 kata agar karya memenuhi standar publikasi portofolio sekolah.",
                'is_pinned' => false,
                'published_at' => now()->subDay(),
            ],
            [
                'slug' => 'tracer-study-alumni-dan-temu-industri-tahunan',
                'title' => 'Pembaruan Tracer Study Alumni & Agenda Temu Industri Tahunan',
                'category' => AnnouncementCategory::Agenda,
                'summary' => 'Alumni diharapkan memperbarui status karir (bekerja, studi lanjut, atau wirausaha) di portal sebagai dasar pemetaan serapan lulusan.',
                'body' => "Sekolah mengundang seluruh alumni untuk memperbarui status karir terkini melalui menu Profil & Privasi pada Portal Alumni menggunakan email pribadi masing-masing.\n\nData tracer study digunakan secara agregat tanpa membuka data pribadi untuk mengevaluasi relevansi kurikulum dan program kemitraan industri.",
                'is_pinned' => false,
                'published_at' => now()->subHours(6),
            ],
        ];

        foreach ($announcements as $item) {
            SchoolAnnouncement::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'summary' => $item['summary'],
                    'body' => $item['body'],
                    'is_pinned' => $item['is_pinned'],
                    'published_at' => $item['published_at'],
                    'author_id' => $admin->id,
                ]
            );
        }
    }

    private function seedGraduationRecord(
        StudentProfile $profile,
        string $majorName,
        string $studentName,
        string $sklNumber,
        string $predicate,
        string $verificationCode,
        int $adminId
    ): void {
        $snapshotPayload = [
            'student_name' => $studentName,
            'major' => $majorName,
            'graduation_year' => 2025,
            'skl_number' => $sklNumber,
            'graduation_status' => 'passed',
            'predicate' => $predicate,
        ];
        $snapshotPayload['sha256'] = hash(
            'sha256',
            json_encode($snapshotPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: ''
        );

        GraduationRecord::firstOrCreate(
            ['student_profile_id' => $profile->id],
            [
                'graduation_year' => 2025,
                'skl_number' => $sklNumber,
                'graduation_status' => GraduationStatus::Passed,
                'predicate' => $predicate,
                'access_pin_hash' => Hash::make('654321'),
                'verification_code' => $verificationCode,
                'published_at' => now()->subMonths(6),
                'immutable_snapshot' => $snapshotPayload,
                'locked_at' => now()->subMonths(6),
                'locked_by' => $adminId,
            ]
        );
    }
}
