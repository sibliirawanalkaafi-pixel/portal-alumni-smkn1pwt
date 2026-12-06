<?php

namespace Database\Seeders;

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
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSchoolSeeder extends Seeder
{
    public function run(): void
    {
        $rpl = Major::where('code', 'RPL')->firstOrFail();
        $tkj = Major::where('code', 'TKJ')->firstOrFail();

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

        // Alumni Lulus 2025 dengan profil SEO lengkap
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

        $laravelSkill = Skill::where('slug', 'laravel')->first();
        $mysqlSkill = Skill::where('slug', 'mysql')->first();
        if ($laravelSkill && $mysqlSkill) {
            $alumniProfile->skills()->sync([
                $laravelSkill->id => ['is_verified' => true],
                $mysqlSkill->id => ['is_verified' => true],
            ]);
            $activeProfile->skills()->sync([
                $laravelSkill->id => ['is_verified' => false],
            ]);
        }

        $portfolio = PortfolioItem::updateOrCreate(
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

        if ($laravelSkill && $mysqlSkill) {
            $portfolio->skills()->sync([$laravelSkill->id, $mysqlSkill->id]);
        }

        Certificate::updateOrCreate(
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

        $snapshotPayload = [
            'student_name' => $alumniUser->name,
            'major' => $rpl->name,
            'graduation_year' => 2025,
            'skl_number' => '421.5/012/SMK/2025',
            'graduation_status' => 'passed',
            'predicate' => 'Sangat Memuaskan',
        ];
        $snapshotPayload['sha256'] = hash('sha256', json_encode($snapshotPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        GraduationRecord::updateOrCreate(
            ['student_profile_id' => $alumniProfile->id],
            [
                'graduation_year' => 2025,
                'skl_number' => '421.5/012/SMK/2025',
                'graduation_status' => GraduationStatus::Passed,
                'predicate' => 'Sangat Memuaskan',
                'access_pin_hash' => Hash::make('654321'),
                'verification_code' => '01JSMKN1ALUMNI2025VERIF001',
                'published_at' => now()->subMonths(6),
                'immutable_snapshot' => $snapshotPayload,
                'locked_at' => now()->subMonths(6),
                'locked_by' => $admin->id,
            ]
        );
    }
}
