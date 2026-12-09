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
use App\Models\PortfolioComment;
use App\Models\PortfolioItem;
use App\Models\SchoolAnnouncement;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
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

        $bioLong = 'Saya adalah lulusan kompetensi keahlian Rekayasa Perangkat Lunak (RPL) SMK Negeri 1 Purwokerto angkatan 2025 yang memiliki fokus kuat pada pengembangan aplikasi web berbasis Laravel dan manajemen basis data MySQL. Selama menempuh pendidikan dari kelas XI hingga XII, saya aktif mengerjakan berbagai proyek sistem informasi sekolah, merancang arsitektur REST API yang terstruktur, serta menerapkan pengujian otomatis untuk memastikan keandalan fitur sebelum dirilis. Pengalaman Praktik Kerja Lapangan (PKL) di industri perangkat lunak lokal melatih saya bekerja dalam tim menggunakan alur Git, menyusun dokumentasi teknis, serta menerjemahkan kebutuhan operasional pengguna menjadi antarmuka yang cepat, aman, dan mudah digunakan oleh staf administrasi maupun teknisi laboratorium.';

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
                'organization_name' => 'SMK Negeri 1 Purwokerto',
                'cover_image_path' => 'images/karya/rpl-inventaris.jpg',
                'keywords' => 'Laravel, MySQL, Inventaris Lab, UKK RPL, Sistem Informasi',
                'problem_statement' => implode(' ', array_fill(0, 12, 'Pencatatan peminjaman perangkat keras dan inventaris laboratorium RPL sebelumnya masih dilakukan secara manual menggunakan buku catatan kertas sehingga rawan selisih stok.')),
                'process_and_role' => implode(' ', array_fill(0, 12, 'Saya merancang skema basis data MySQL, membuat modul peminjaman berbasis Laravel Blade SSR, autentikasi petugas lab, serta pencetakan laporan stok harian otomatis.')),
                'outcome_summary' => implode(' ', array_fill(0, 12, 'Aplikasi berhasil memangkas waktu rekapitulasi barang hingga tujuh puluh persen dan digunakan langsung oleh teknisi laboratorium pada ujian kompetensi keahlian.')),
                'approval_status' => ApprovalStatus::Approved,
                'reviewed_by' => $teacherRpl->id,
                'reviewed_at' => now()->subMonths(7),
                'teacher_endorsement_note' => 'Karya UKK terbaik dengan struktur database rapi dan pengujian lengkap.',
                'is_locked' => true,
                'is_hidden_by_owner' => false,
                'views_count' => 148,
                'likes_count' => 24,
            ]
        );
        $portfolio->skills()->sync([$laravelSkill->id, $mysqlSkill->id]);
        DB::table('portfolio_items')
            ->where('id', $portfolio->id)
            ->update([
                'cover_image_path' => 'images/karya/rpl-inventaris.jpg',
                'keywords' => 'Laravel, MySQL, Inventaris Lab, UKK RPL, Sistem Informasi',
                'views_count' => max(148, (int) $portfolio->views_count),
                'likes_count' => max(24, (int) $portfolio->likes_count),
            ]);
        PortfolioComment::firstOrCreate(
            ['portfolio_item_id' => $portfolio->id, 'author_name' => 'Pak Hendra Wijaya, S.Kom'],
            [
                'user_id' => $teacherRpl->id,
                'author_role' => 'Guru Pembimbing',
                'body' => 'Implementasi pencatatan barang keluar-masuk sudah dipakai langsung oleh teknisi lab selama ujian berlangsung.',
                'is_approved' => true,
            ]
        );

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
                'bio' => 'Saya merupakan lulusan jurusan Teknik Komputer dan Jaringan (TKJ) SMK Negeri 1 Purwokerto angkatan 2025 yang mendalami administrasi infrastruktur jaringan, routing MikroTik, serta pengelolaan server berbasis Linux. Selama mengikuti program Praktik Kerja Lapangan di penyedia layanan internet dan proyek Uji Kompetensi Keahlian, saya terbiasa merancang segmentasi VLAN untuk gedung bertingkat, mengonfigurasi firewall dan manajemen bandwidth, serta membangun sistem pemantauan latensi secara real-time. Kini saya berkarya sebagai Network Operations Engineer (NOC) yang menangani pemeliharaan jalur backbone, troubleshooting gangguan koneksi pelanggan korporasi, serta memastikan tingkat ketersediaan layanan jaringan tetap stabil sepanjang hari.',
                'career_status' => CareerStatus::Working,
                'company' => 'PT Akses Lintas Data',
                'role' => 'Junior Network Engineer',
                'links' => ['linkedin' => 'https://linkedin.com/in/dimas-tkj'],
                'birth_date' => '2007-05-14',
                'skills' => [$mikrotikSkill, $linuxSkill],
                'work_slug' => 'implementasi-failover-mikrotik-vlan-smkn1',
                'work_title' => 'Implementasi Failover Dual-ISP MikroTik & VLAN Sekolah',
                'work_cover' => 'images/karya/tkj-mikrotik.jpg',
                'work_keywords' => 'MikroTik, VLAN, Failover Dual-ISP, Linux Server, Jaringan TKJ',
                'work_views' => 214,
                'work_likes' => 31,
                'work_category' => PortfolioCategory::Pkl,
                'work_period' => 'PKL 2025',
                'work_org' => 'PT Akses Lintas Data',
                'work_problem' => 'Jaringan laboratorium praktik dan ruang administrasi SMK Negeri 1 Purwokerto kerap mengalami gangguan koneksi saat jalur utama ISP mengalami penurunan kualitas maupun putus mendadak di jam belajar efektif, sehingga menghambat ujian berbasis komputer dan aktivitas layanan tata usaha.',
                'work_process' => 'Saya merancang ulang topologi jaringan dengan memisahkan segmen VLAN per unit ruang, menerapkan mekanisme failover dual-ISP otomatis pada router MikroTik menggunakan pengecekan gateway berkala, serta memasang server monitoring berbasis Linux untuk memantau trafik dan latensi harian.',
                'work_outcome' => 'Setelah diimplementasikan dan diuji beban penuh, ketersediaan koneksi jaringan meningkat hingga sembilan puluh sembilan persen dengan perpindahan jalur cadangan di bawah lima detik. Dokumentasi topologi ini kemudian dijadikan standar operasional bagi teknisi laboratorium sekolah.',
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
                'bio' => 'Sebagai lulusan Desain Komunikasi Visual (DKV) SMK Negeri 1 Purwokerto angkatan 2025, saya berfokus pada perancangan identitas merek untuk pelaku UMKM lokal, sistem desain antarmuka UI/UX menggunakan Figma, serta produksi aset vektor komersial di Adobe Illustrator. Sejak kelas XI saya rutin mengikuti pameran karya jurusan dan proyek kolaborasi industri yang melatih kepekaan tipografi, komposisi warna, dan riset kebutuhan pengguna. Saat ini saya merintis Karsa Visual Studio untuk membantu usaha kecil membangun tampilan kemasan produk, katalog digital interaktif, dan pedoman merek yang konsisten agar lebih kompetitif di pasar ritel modern maupun lokapasar.',
                'career_status' => CareerStatus::Entrepreneur,
                'company' => 'Karsa Visual Studio',
                'role' => 'Brand & UI/UX Designer',
                'links' => ['behance' => 'https://behance.net/nayla-dkv'],
                'birth_date' => '2007-11-03',
                'skills' => [$figmaSkill, $illustratorSkill],
                'work_slug' => 'rebranding-kemasan-umkm-batik-nusantara',
                'work_title' => 'Rebranding Identitas & Prototipe Katalog Digital UMKM Batik',
                'work_cover' => 'images/karya/dkv-batik.jpg',
                'work_keywords' => 'UI/UX Figma, Branding UMKM, Adobe Illustrator, Katalog Digital, DKV',
                'work_views' => 186,
                'work_likes' => 29,
                'work_category' => PortfolioCategory::Project,
                'work_period' => 'Proyek XII 2025',
                'work_org' => 'Sentra Batik Nusantara',
                'work_problem' => 'Banyak produk UMKM batik lokal di Purwokerto memiliki kualitas kain dan motif yang unggul, namun kemasan produk serta katalog pemesanan grosirnya masih dibuat seadanya dan belum seragam sehingga menyulitkan mitra ritel modern memahami spesifikasi produk.',
                'work_process' => 'Saya melakukan wawancara singkat dengan perajin batik, menyusun pedoman identitas visual dan desain kemasan di Adobe Illustrator, lalu merancang prototipe katalog pemesanan digital yang interaktif di Figma lengkap dengan panduan ukuran dan varian motif.',
                'work_outcome' => 'Sistem kemasan baru berhasil meningkatkan daya tarik display produk saat pameran karya sekolah dan mempercepat alur pemesanan grosir melalui katalog digital yang langsung digunakan oleh mitra usaha untuk mempresentasikan koleksinya ke pembeli luar kota.',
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
                'bio' => 'Saya adalah lulusan Akuntansi dan Keuangan Lembaga (AKL) SMK Negeri 1 Purwokerto angkatan 2025 yang saat ini melanjutkan studi D4 Akuntansi Keuangan sekaligus aktif sebagai asisten pembukuan untuk usaha mikro dan koperasi. Selama bersekolah, saya menguasai siklus akuntansi perusahaan dagang dan jasa, rekonsiliasi kas dan bank, penyusunan laporan laba rugi serta neraca, hingga pelaporan perpajakan dasar menggunakan Accurate Accounting. Melalui berbagai studi kasus Uji Kompetensi Keahlian, saya terbiasa menjaga ketelitian pencatatan transaksi, melakukan audit silang dokumen bukti kas, dan menyajikan laporan keuangan bulanan yang tepat waktu dan akuntabel.',
                'career_status' => CareerStatus::Studying,
                'company' => 'Politeknik Negeri Jakarta',
                'role' => 'D4 Akuntansi Keuangan',
                'links' => ['linkedin' => 'https://linkedin.com/in/rizky-akl'],
                'birth_date' => '2007-02-22',
                'skills' => [$accountingSkill, $taxSkill],
                'work_slug' => 'digitalisasi-siklus-akuntansi-koperasi-sekolah',
                'work_title' => 'Digitalisasi Siklus Akuntansi & Pajak Koperasi Sekolah',
                'work_cover' => 'images/karya/akl-akuntansi.jpg',
                'work_keywords' => 'Accurate Accounting, Siklus Akuntansi, Perpajakan, Koperasi Sekolah, AKL',
                'work_views' => 132,
                'work_likes' => 19,
                'work_category' => PortfolioCategory::Ukk,
                'work_period' => 'UKK 2025',
                'work_org' => 'Koperasi Siswa SMKN 1 Purwokerto',
                'work_problem' => 'Rekapitulasi transaksi penjualan harian, kartu persediaan barang, dan perhitungan sisa hasil usaha pada koperasi siswa sekolah sebelumnya sering terlambat disusun karena pencatatan masih tersebar di beberapa buku kas manual yang rawan salah hitung.',
                'work_process' => 'Saya melakukan inventarisasi saldo awal, memigrasikan daftar kode akun ke dalam sistem Accurate Accounting, mencatat jurnal transaksi harian beserta jurnal penyesuaian akhir periode, serta menyiapkan lembar kerja perhitungan kewajiban pajak sederhana.',
                'work_outcome' => 'Laporan laba rugi, neraca saldo, dan rincian arus kas koperasi kini dapat diterbitkan tepat waktu setiap akhir bulan dengan selisih rekonsiliasi kas nol rupiah sehingga memudahkan pengurus melakukan evaluasi stok barang.',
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
                    'cover_image_path' => $data['work_cover'],
                    'keywords' => $data['work_keywords'],
                    'problem_statement' => $data['work_problem'],
                    'process_and_role' => $data['work_process'],
                    'outcome_summary' => $data['work_outcome'],
                    'approval_status' => ApprovalStatus::Approved,
                    'reviewed_by' => $data['teacher']->id,
                    'reviewed_at' => now()->subMonths(7),
                    'teacher_endorsement_note' => $data['endorsement'],
                    'is_locked' => true,
                    'is_hidden_by_owner' => false,
                    'views_count' => $data['work_views'],
                    'likes_count' => $data['work_likes'],
                ]
            );
            $work->skills()->sync(collect($data['skills'])->pluck('id')->all());
            DB::table('portfolio_items')
                ->where('id', $work->id)
                ->update([
                    'cover_image_path' => $data['work_cover'],
                    'keywords' => $data['work_keywords'],
                    'views_count' => max($data['work_views'], (int) $work->views_count),
                    'likes_count' => max($data['work_likes'], (int) $work->likes_count),
                ]);
            PortfolioComment::firstOrCreate(
                ['portfolio_item_id' => $work->id, 'author_name' => $data['teacher']->name],
                [
                    'user_id' => $data['teacher']->id,
                    'author_role' => 'Guru Pembimbing',
                    'body' => $data['endorsement'],
                    'is_approved' => true,
                ]
            );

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
