<?php

use App\Enums\AnnouncementCategory;
use App\Enums\ApprovalStatus;
use App\Enums\CareerStatus;
use App\Enums\GraduationStatus;
use App\Enums\LifecycleStatus;
use App\Enums\PortfolioCategory;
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
use Illuminate\Support\Facades\Hash;

test('home page displays school profile, stats, majors, featured works, and published announcements', function () {
    $rpl = Major::factory()->create([
        'code' => 'RPL',
        'name' => 'Rekayasa Perangkat Lunak',
        'slug' => 'rekayasa-perangkat-lunak',
        'competency_summary' => 'Fullstack Web & Basis Data',
    ]);

    $admin = User::factory()->admin()->create(['email' => 'tu.home@smkn1.sch.id']);

    $alumniUser = User::factory()->student('0071110001')->create(['name' => 'Raka Pratama']);
    $alumniProfile = StudentProfile::factory()->create([
        'user_id' => $alumniUser->id,
        'major_id' => $rpl->id,
        'cohort_year' => 2025,
        'current_grade' => 'ALUMNI',
        'lifecycle_status' => LifecycleStatus::Graduated,
        'career_status' => CareerStatus::Working,
        'public_slug' => 'raka-pratama-rpl-2025',
        'bio_narrative' => implode(' ', array_fill(0, 110, 'pengalaman')),
        'visibility' => ProfileVisibility::Public,
        'consent_by_guardian' => true,
        'seo_indexable' => true,
    ]);

    PortfolioItem::factory()->create([
        'student_profile_id' => $alumniProfile->id,
        'title' => 'Aplikasi Perpustakaan Digital',
        'slug' => 'aplikasi-perpustakaan-digital',
        'approval_status' => ApprovalStatus::Approved,
        'is_hidden_by_owner' => false,
    ]);

    SchoolAnnouncement::create([
        'title' => 'Jadwal Pengambilan SKL Resmi 2026',
        'slug' => 'jadwal-pengambilan-skl-resmi-2026',
        'category' => AnnouncementCategory::Kelulusan,
        'summary' => 'Siswa dapat mengakses SKL digital sesuai jadwal.',
        'body' => 'Detail pengumuman resmi sekolah.',
        'is_pinned' => true,
        'published_at' => now()->subHour(),
        'author_id' => $admin->id,
    ]);

    SchoolAnnouncement::create([
        'title' => 'Draft Pengumuman Internal',
        'slug' => 'draft-pengumuman-internal',
        'category' => AnnouncementCategory::Agenda,
        'summary' => 'Belum terbit.',
        'body' => 'Isi draft.',
        'is_pinned' => false,
        'published_at' => null,
        'author_id' => $admin->id,
    ]);

    $response = $this->get('/');
    $response->assertOk();

    $response->assertSee('SMK Negeri 1 Purwokerto')
        ->assertSee('NPSN 20219312')
        ->assertSee('Rekayasa Perangkat Lunak')
        ->assertSee('Aplikasi Perpustakaan Digital')
        ->assertSee('Jadwal Pengambilan SKL Resmi 2026')
        ->assertSee('Raka Pratama')
        ->assertDontSee('Draft Pengumuman Internal');
});

test('karya gallery shows approved public works with filters and hides drafts or private profiles', function () {
    $rpl = Major::factory()->create(['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak', 'slug' => 'rpl']);
    $tkj = Major::factory()->create(['code' => 'TKJ', 'name' => 'Teknik Komputer dan Jaringan', 'slug' => 'tkj']);
    $laravel = Skill::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);

    $publicUser = User::factory()->student('0071110002')->create(['name' => 'Sinta Dewi']);
    $publicProfile = StudentProfile::factory()->create([
        'user_id' => $publicUser->id,
        'major_id' => $rpl->id,
        'visibility' => ProfileVisibility::Public,
    ]);

    $privateUser = User::factory()->student('0071110003')->create(['name' => 'Siswa Privat']);
    $privateProfile = StudentProfile::factory()->create([
        'user_id' => $privateUser->id,
        'major_id' => $tkj->id,
        'visibility' => ProfileVisibility::Private,
    ]);

    $approvedRpl = PortfolioItem::factory()->create([
        'student_profile_id' => $publicProfile->id,
        'title' => 'Portal Kasir Kantin Laravel',
        'slug' => 'portal-kasir-kantin-laravel',
        'category' => PortfolioCategory::Ukk,
        'approval_status' => ApprovalStatus::Approved,
        'is_hidden_by_owner' => false,
    ]);
    $approvedRpl->skills()->sync([$laravel->id]);

    PortfolioItem::factory()->create([
        'student_profile_id' => $publicProfile->id,
        'title' => 'Karya Masih Draft',
        'slug' => 'karya-masih-draft',
        'category' => PortfolioCategory::Project,
        'approval_status' => ApprovalStatus::Draft,
        'is_hidden_by_owner' => false,
    ]);

    PortfolioItem::factory()->create([
        'student_profile_id' => $privateProfile->id,
        'title' => 'Karya Milik Profil Privat',
        'slug' => 'karya-milik-profil-privat',
        'category' => PortfolioCategory::Pkl,
        'approval_status' => ApprovalStatus::Approved,
        'is_hidden_by_owner' => false,
    ]);

    $this->get(route('public.karya.index'))
        ->assertOk()
        ->assertSee('Portal Kasir Kantin Laravel')
        ->assertDontSee('Karya Masih Draft')
        ->assertDontSee('Karya Milik Profil Privat');

    $this->get(route('public.karya.index', ['jurusan' => 'rpl', 'kategori' => PortfolioCategory::Ukk->value, 'q' => 'Kasir']))
        ->assertOk()
        ->assertSee('Portal Kasir Kantin Laravel');

    $this->get(route('public.karya.index', ['jurusan' => 'tkj']))
        ->assertOk()
        ->assertDontSee('Portal Kasir Kantin Laravel');
});

test('pengumuman pages show published articles without author email and return 404 for drafts', function () {
    $admin = User::factory()->admin()->create([
        'name' => 'Admin TU Utama',
        'email' => 'rahasia.tu@smkn1.sch.id',
    ]);

    $published = SchoolAnnouncement::create([
        'title' => 'Info Lowongan BKK Mitra Industri',
        'slug' => 'info-lowongan-bkk-mitra-industri',
        'category' => AnnouncementCategory::Bkk,
        'summary' => 'Pembukaan seleksi kerja lulusan baru.',
        'body' => 'Silakan daftar melalui Bursa Kerja Khusus sekolah.',
        'is_pinned' => true,
        'published_at' => now()->subHour(),
        'author_id' => $admin->id,
    ]);

    $draft = SchoolAnnouncement::create([
        'title' => 'Pengumuman Belum Terbit',
        'slug' => 'pengumuman-belum-terbit',
        'category' => AnnouncementCategory::Agenda,
        'summary' => 'Draft internal.',
        'body' => 'Isi draft.',
        'is_pinned' => false,
        'published_at' => null,
        'author_id' => $admin->id,
    ]);

    $this->get(route('public.pengumuman.index'))
        ->assertOk()
        ->assertSee('Info Lowongan BKK Mitra Industri')
        ->assertDontSee('Pengumuman Belum Terbit');

    $detailRes = $this->get(route('public.pengumuman.show', $published->slug));
    $detailRes->assertOk()
        ->assertSee('Info Lowongan BKK Mitra Industri')
        ->assertSee('Admin TU Utama')
        ->assertDontSee('rahasia.tu@smkn1.sch.id');

    $this->get(route('public.pengumuman.show', $draft->slug))->assertNotFound();
});

test('hrd verifikasi lookup form has private headers and validates verification codes', function () {
    $major = Major::factory()->create();
    $student = User::factory()->student('0071110004')->create(['name' => 'Bagas Putra']);
    $profile = StudentProfile::factory()->create([
        'user_id' => $student->id,
        'major_id' => $major->id,
    ]);

    $publishedRecord = GraduationRecord::factory()->create([
        'student_profile_id' => $profile->id,
        'graduation_status' => GraduationStatus::Passed,
        'published_at' => now()->subHour(),
    ]);

    $otherStudent = User::factory()->student('0071110005')->create();
    $otherProfile = StudentProfile::factory()->create([
        'user_id' => $otherStudent->id,
        'major_id' => $major->id,
    ]);

    $unpublishedRecord = GraduationRecord::factory()->create([
        'student_profile_id' => $otherProfile->id,
        'graduation_status' => GraduationStatus::Passed,
        'published_at' => now()->addDays(2),
    ]);

    $formRes = $this->get(route('verify.lookup'));
    $formRes->assertOk();
    $formRes->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    expect($formRes->headers->get('Cache-Control'))->toContain('no-store');

    $this->post(route('verify.lookup.submit'), [
        'verification_code' => $publishedRecord->verification_code,
    ])->assertRedirect(route('verify.show', $publishedRecord->verification_code));

    $this->post(route('verify.lookup.submit'), [
        'verification_code' => $unpublishedRecord->verification_code,
    ])->assertSessionHasErrors('verification_code');

    $this->post(route('verify.lookup.submit'), [
        'verification_code' => 'KODETIDAKVALID000000000000',
    ])->assertSessionHasErrors('verification_code');
});

test('portal dashboard displays metrics and never leaks graduation status before published_at', function () {
    $major = Major::factory()->create();
    $student = User::factory()->student('0081110006')->create(['name' => 'Larasati']);
    $profile = StudentProfile::factory()->create([
        'user_id' => $student->id,
        'major_id' => $major->id,
        'lifecycle_status' => LifecycleStatus::Active,
    ]);

    $record = GraduationRecord::factory()->create([
        'student_profile_id' => $profile->id,
        'graduation_year' => 2026,
        'graduation_status' => GraduationStatus::Passed,
        'published_at' => now()->addDays(3),
    ]);

    $beforeRes = $this->actingAs($student)->get(route('portal.dashboard'));
    $beforeRes->assertOk()
        ->assertSee('Pengumuman Kelulusan Belum Dibuka')
        ->assertDontSee('Cek &amp; Unduh SKL Digital', false)
        ->assertDontSee('Status resmi Anda tercatat sebagai');

    $record->update(['published_at' => now()->subHour()]);

    $afterRes = $this->actingAs($student)->get(route('portal.dashboard'));
    $afterRes->assertOk()
        ->assertSee('Pengumuman Kelulusan 2026 Telah Dibuka')
        ->assertSee('Lulus')
        ->assertSee('Cek &amp; Unduh SKL Digital', false);
});

test('teacher dashboard filters work and cross-major isolation remains 403', function () {
    $majorA = Major::factory()->create(['code' => 'RPL', 'slug' => 'rpl']);
    $majorB = Major::factory()->create(['code' => 'TKJ', 'slug' => 'tkj']);

    $teacherA = User::factory()->teacher()->create();
    $teacherA->assignedMajors()->sync([$majorA->id]);

    $studentA = User::factory()->student('0081110007')->create(['name' => 'Siswa RPL']);
    $profileA = StudentProfile::factory()->create(['user_id' => $studentA->id, 'major_id' => $majorA->id]);

    $studentB = User::factory()->student('0081110008')->create(['name' => 'Siswa TKJ']);
    $profileB = StudentProfile::factory()->create(['user_id' => $studentB->id, 'major_id' => $majorB->id]);

    PortfolioItem::factory()->create([
        'student_profile_id' => $profileA->id,
        'title' => 'Aplikasi Absensi RPL',
        'approval_status' => ApprovalStatus::Submitted,
    ]);
    PortfolioItem::factory()->create([
        'student_profile_id' => $profileA->id,
        'title' => 'Sistem Kasir Disetujui',
        'approval_status' => ApprovalStatus::Approved,
    ]);
    $workB = PortfolioItem::factory()->create([
        'student_profile_id' => $profileB->id,
        'title' => 'Routing BGP TKJ',
        'approval_status' => ApprovalStatus::Submitted,
    ]);

    $this->actingAs($teacherA)
        ->get(route('teacher.dashboard', ['status' => 'submitted', 'q' => 'Absensi']))
        ->assertOk()
        ->assertSee('Aplikasi Absensi RPL')
        ->assertDontSee('Sistem Kasir Disetujui')
        ->assertDontSee('Routing BGP TKJ');

    $this->actingAs($teacherA)
        ->get(route('teacher.portfolios.show', $workB))
        ->assertForbidden();
});

test('admin CRUD routes for announcements, majors, and users work for admin and return 403 for student or teacher', function () {
    $major = Major::factory()->create(['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak', 'slug' => 'rpl']);
    $admin = User::factory()->admin()->create();
    $teacher = User::factory()->teacher()->create();
    $teacher->assignedMajors()->sync([$major->id]);
    $student = User::factory()->student('0081110009')->create();
    StudentProfile::factory()->create([
        'user_id' => $student->id,
        'major_id' => $major->id,
        'lifecycle_status' => LifecycleStatus::Active,
    ]);

    foreach ([$student, $teacher] as $nonAdmin) {
        $this->actingAs($nonAdmin)->get(route('admin.announcements.index'))->assertForbidden();
        $this->actingAs($nonAdmin)->get(route('admin.majors.index'))->assertForbidden();
        $this->actingAs($nonAdmin)->get(route('admin.users.index'))->assertForbidden();
    }

    // Admin creates announcement
    $this->actingAs($admin)
        ->post(route('admin.announcements.store'), [
            'title' => 'Agenda Uji Kompetensi 2026',
            'category' => AnnouncementCategory::Akademik->value,
            'summary' => 'Pelaksanaan UKK dimulai bulan depan.',
            'body' => 'Detail jadwal UKK per jurusan.',
            'is_pinned' => '1',
            'published_at' => now()->subMinute()->format('Y-m-d H:i:s'),
        ])
        ->assertRedirect(route('admin.announcements.index'));

    expect(SchoolAnnouncement::where('title', 'Agenda Uji Kompetensi 2026')->exists())->toBeTrue();

    // Admin creates major
    $this->actingAs($admin)
        ->post(route('admin.majors.store'), [
            'code' => 'TJKT',
            'name' => 'Teknik Jaringan Komputer',
            'description' => 'Fokus jaringan modern.',
            'competency_summary' => 'Routing, Switching, Cloud',
        ])
        ->assertRedirect(route('admin.majors.index'));

    $newMajor = Major::where('code', 'TJKT')->firstOrFail();

    // Admin creates student & teacher, and toggles active
    $this->actingAs($admin)
        ->post(route('admin.users.store'), [
            'role' => 'student',
            'name' => 'Siswa Baru TJKT',
            'nisn' => '0089991112',
            'password' => 'password123',
            'major_id' => $newMajor->id,
            'cohort_year' => 2026,
            'current_grade' => 'XII',
        ])
        ->assertRedirect(route('admin.users.index'));

    $createdStudent = User::where('nisn', '0089991112')->firstOrFail();
    expect($createdStudent->studentProfile)->not->toBeNull()
        ->and($createdStudent->studentProfile->major_id)->toBe($newMajor->id);

    $this->actingAs($admin)
        ->post(route('admin.users.toggle-active', $createdStudent))
        ->assertRedirect(route('admin.users.index'));
    expect($createdStudent->fresh()->is_active)->toBeFalse();

    // Admin cannot deactivate self
    $this->actingAs($admin)
        ->post(route('admin.users.toggle-active', $admin))
        ->assertSessionHasErrors('user');
    expect($admin->fresh()->is_active)->toBeTrue();
});
