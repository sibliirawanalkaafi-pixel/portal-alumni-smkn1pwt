<?php

use App\Actions\Graduation\GenerateSklQrSvgAction;
use App\Enums\ApprovalStatus;
use App\Enums\CareerStatus;
use App\Enums\GraduationStatus;
use App\Enums\LifecycleStatus;
use App\Enums\PortfolioCategory;
use App\Enums\PortfolioSourceType;
use App\Enums\VerificationStatus;
use App\Models\Certificate;
use App\Models\GraduationRecord;
use App\Models\Major;
use App\Models\PortfolioItem;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('graduation batch lock enforces immutability on school records while allowing living alumni updates', function () {
    $major = Major::factory()->create(['code' => 'RPL', 'slug' => 'rpl']);
    $admin = User::factory()->admin()->create();

    $student = User::factory()->student('0081000001')->create([
        'email' => 'alumni.lock@gmail.com',
    ]);
    $profile = StudentProfile::factory()->create([
        'user_id' => $student->id,
        'major_id' => $major->id,
        'cohort_year' => 2026,
        'current_grade' => 'XII',
        'lifecycle_status' => LifecycleStatus::Active,
        'personal_email_bound_at' => now(),
    ]);

    $approvedWork = PortfolioItem::factory()->create([
        'student_profile_id' => $profile->id,
        'approval_status' => ApprovalStatus::Approved,
        'is_locked' => false,
    ]);

    $verifiedCert = Certificate::factory()->create([
        'student_profile_id' => $profile->id,
        'verification_status' => VerificationStatus::Verified,
        'is_locked' => false,
    ]);

    $record = GraduationRecord::factory()->create([
        'student_profile_id' => $profile->id,
        'graduation_year' => 2026,
        'skl_number' => '421.5/099/SMK/2026',
        'graduation_status' => GraduationStatus::Passed,
        'locked_at' => null,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.graduations.lock-batch'), ['graduation_year' => 2026])
        ->assertRedirect(route('admin.graduations.index'));

    $profile->refresh();
    $record->refresh();
    $approvedWork->refresh();
    $verifiedCert->refresh();

    expect($profile->lifecycle_status)->toBe(LifecycleStatus::Graduated)
        ->and($profile->current_grade)->toBe('ALUMNI')
        ->and($record->locked_at)->not->toBeNull()
        ->and($record->immutable_snapshot)->toBeArray()
        ->and($record->immutable_snapshot['sha256'])->toHaveLength(64)
        ->and($approvedWork->is_locked)->toBeTrue()
        ->and($verifiedCert->is_locked)->toBeTrue();

    // Alumni receives 403 mutating/deleting locked school work & certificate
    $this->actingAs($student)
        ->put(route('portal.portfolios.update', $approvedWork), [
            'title' => 'Judul Diubah Paksa',
            'category' => PortfolioCategory::Project->value,
            'problem_statement' => 'x',
            'process_and_role' => 'y',
            'outcome_summary' => 'z',
        ])
        ->assertForbidden();

    $this->actingAs($student)
        ->delete(route('portal.portfolios.destroy', $approvedWork))
        ->assertForbidden();

    $this->actingAs($student)
        ->delete(route('portal.certificates.destroy', $verifiedCert))
        ->assertForbidden();

    // Alumni CAN toggle is_hidden_by_owner, update career_status, and add alumni_self work
    $this->actingAs($student)
        ->post(route('portal.portfolios.toggle-hidden', $approvedWork))
        ->assertRedirect(route('portal.portfolios.index'));
    expect($approvedWork->fresh()->is_hidden_by_owner)->toBeTrue();

    $this->actingAs($student)
        ->put(route('portal.profile.update'), [
            'headline' => 'Backend Engineer',
            'bio_narrative' => $profile->bio_narrative,
            'career_status' => CareerStatus::Working->value,
            'current_company_or_campus' => 'PT Maju Jaya',
            'current_role_or_major' => 'Backend Dev',
            'visibility' => $profile->visibility->value,
        ])
        ->assertRedirect(route('portal.profile.edit'));
    expect($profile->fresh()->career_status)->toBe(CareerStatus::Working);

    $this->actingAs($student)
        ->post(route('portal.portfolios.store'), [
            'title' => 'Proyek Mandiri Alumni',
            'category' => PortfolioCategory::AlumniWork->value,
            'problem_statement' => 'Kebutuhan otomasi sistem internal perusahaan.',
            'process_and_role' => 'Membangun REST API dan dashboard admin.',
            'outcome_summary' => 'Dipakai oleh tim operasional harian.',
        ])
        ->assertRedirect(route('portal.portfolios.index'));

    $alumniWork = PortfolioItem::where('title', 'Proyek Mandiri Alumni')->firstOrFail();
    expect($alumniWork->source_type)->toBe(PortfolioSourceType::AlumniSelf)
        ->and($alumniWork->approval_status)->toBe(ApprovalStatus::Approved);
});

test('graduation gate blocks before published_at, throttles >5 bad attempts with 429, and streams valid SKL PDF with QR SVG', function () {
    $major = Major::factory()->create(['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak']);
    $student = User::factory()->student('0082000002')->create(['name' => 'Citra Dewi']);
    $profile = StudentProfile::factory()->create([
        'user_id' => $student->id,
        'major_id' => $major->id,
        'birth_date' => '2008-06-21',
    ]);

    $record = GraduationRecord::factory()->create([
        'student_profile_id' => $profile->id,
        'graduation_year' => 2026,
        'skl_number' => '421.5/120/SMK/2026',
        'graduation_status' => GraduationStatus::Passed,
        'access_pin_hash' => Hash::make('246810'),
        'published_at' => now()->addDays(2), // Not yet published
    ]);

    // Before published_at -> blocked
    $this->post('/cek-kelulusan', [
        'nisn' => '0082000002',
        'pin' => '246810',
        'birth_date' => '2008-06-21',
    ])->assertSessionHasErrors('nisn');

    $this->get('/skl/download')->assertForbidden();

    // Release schedule
    $record->update(['published_at' => now()->subHour()]);

    // 5 bad attempts, then 6th triggers 429
    for ($i = 1; $i <= 5; $i++) {
        $this->post('/cek-kelulusan', [
            'nisn' => '0082000002',
            'pin' => '000000',
            'birth_date' => '2008-06-21',
        ])->assertSessionHasErrors('nisn');
    }

    $this->post('/cek-kelulusan', [
        'nisn' => '0082000002',
        'pin' => '000000',
        'birth_date' => '2008-06-21',
    ])->assertStatus(429);

    // Valid check from fresh IP succeeds & streams PDF
    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.50'])
        ->post('/cek-kelulusan', [
            'nisn' => '0082000002',
            'pin' => '246810',
            'birth_date' => '2008-06-21',
        ])
        ->assertRedirect('/cek-kelulusan');

    $pdfResponse = $this->get('/skl/download');
    $pdfResponse->assertOk();
    expect($pdfResponse->headers->get('Content-Type'))->toContain('application/pdf')
        ->and($pdfResponse->getContent())->toStartWith('%PDF-');

    // QR SVG points to /verify/{code}
    $verifyUrl = route('verify.show', $record->verification_code);
    $svg = app(GenerateSklQrSvgAction::class)->execute($verifyUrl);
    expect($svg)->toContain('<svg')
        ->and($verifyUrl)->toEndWith('/verify/'.$record->verification_code);
});

test('hrd verify endpoint sends noindex headers and exposes zero sensitive PII', function () {
    $major = Major::factory()->create(['code' => 'TKJ', 'name' => 'Teknik Komputer dan Jaringan']);
    $student = User::factory()->student('0083000003')->create([
        'name' => 'Dimas Pratama',
        'email' => 'dimas.rahasia@gmail.com',
    ]);
    $profile = StudentProfile::factory()->create([
        'user_id' => $student->id,
        'major_id' => $major->id,
        'birth_date' => '2007-11-05',
    ]);

    Certificate::factory()->create([
        'student_profile_id' => $profile->id,
        'title' => 'Sertifikat MikroTik MTCNA',
        'verification_status' => VerificationStatus::Verified,
    ]);

    $snapshot = [
        'student_name' => 'Dimas Pratama',
        'graduation_year' => 2026,
    ];
    $snapshot['sha256'] = hash('sha256', json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    $record = GraduationRecord::factory()->create([
        'student_profile_id' => $profile->id,
        'graduation_year' => 2026,
        'skl_number' => '421.5/201/SMK/2026',
        'graduation_status' => GraduationStatus::Passed,
        'published_at' => now()->subHour(),
        'immutable_snapshot' => $snapshot,
        'locked_at' => now(),
    ]);

    $response = $this->get(route('verify.show', $record->verification_code));
    $response->assertOk();
    $response->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    expect($response->headers->get('Cache-Control'))->toContain('no-store');

    $html = $response->getContent();
    expect($html)
        ->toContain('Dimas Pratama')
        ->toContain('421.5/201/SMK/2026')
        ->toContain('Sertifikat MikroTik MTCNA')
        ->not->toContain('0083000003')
        ->not->toContain('2007-11-05')
        ->not->toContain('dimas.rahasia@gmail.com');
});
