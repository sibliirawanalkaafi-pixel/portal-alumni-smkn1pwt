<?php

use App\Enums\ApprovalStatus;
use App\Enums\CertificateIssuerType;
use App\Enums\LifecycleStatus;
use App\Enums\PortfolioCategory;
use App\Enums\ProfileVisibility;
use App\Enums\VerificationStatus;
use App\Models\Certificate;
use App\Models\Major;
use App\Models\PortfolioItem;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('teacher from major A receives 403 when reviewing or verifying major B student', function () {
    $majorA = Major::factory()->create(['code' => 'RPL', 'slug' => 'rpl']);
    $majorB = Major::factory()->create(['code' => 'TKJ', 'slug' => 'tkj']);

    $teacherA = User::factory()->teacher()->create();
    $teacherA->assignedMajors()->sync([$majorA->id]);

    $teacherB = User::factory()->teacher()->create();
    $teacherB->assignedMajors()->sync([$majorB->id]);

    $studentB = User::factory()->student()->create();
    $profileB = StudentProfile::factory()->create([
        'user_id' => $studentB->id,
        'major_id' => $majorB->id,
    ]);

    $portfolioB = PortfolioItem::factory()->create([
        'student_profile_id' => $profileB->id,
        'approval_status' => ApprovalStatus::Submitted,
    ]);

    $certB = Certificate::factory()->create([
        'student_profile_id' => $profileB->id,
        'verification_status' => VerificationStatus::Pending,
    ]);

    // Teacher A -> 403 on Major B
    $this->actingAs($teacherA)
        ->post(route('teacher.portfolios.decide', $portfolioB), [
            'decision' => 'approved',
            'teacher_endorsement_note' => 'Bagus',
        ])
        ->assertForbidden();

    $this->actingAs($teacherA)
        ->post(route('teacher.certificates.verify', $certB), [
            'decision' => 'verified',
        ])
        ->assertForbidden();

    // Teacher B -> allowed on Major B
    $this->actingAs($teacherB)
        ->post(route('teacher.portfolios.decide', $portfolioB), [
            'decision' => 'approved',
            'teacher_endorsement_note' => 'Proyek sangat baik.',
        ])
        ->assertRedirect(route('teacher.dashboard'));

    expect($portfolioB->fresh()->approval_status)->toBe(ApprovalStatus::Approved);
});

test('portfolio upload converts image to webp on public disk and certificate stays on private disk', function () {
    Storage::fake('public');
    Storage::fake('private');

    $major = Major::factory()->create();
    $student = User::factory()->student()->create();
    $profile = StudentProfile::factory()->create([
        'user_id' => $student->id,
        'major_id' => $major->id,
        'lifecycle_status' => LifecycleStatus::Active,
    ]);

    $otherStudent = User::factory()->student()->create();
    StudentProfile::factory()->create([
        'user_id' => $otherStudent->id,
        'major_id' => $major->id,
    ]);

    $image = UploadedFile::fake()->image('karya.png', 1600, 900);

    $this->actingAs($student)
        ->post(route('portal.portfolios.store'), [
            'title' => 'Aplikasi Kasir Kantin',
            'category' => PortfolioCategory::Project->value,
            'problem_statement' => str_repeat('masalah ', 45),
            'process_and_role' => str_repeat('proses ', 45),
            'outcome_summary' => str_repeat('hasil ', 45),
            'cover_image' => $image,
            'submit_now' => '1',
        ])
        ->assertRedirect(route('portal.portfolios.index'));

    $item = PortfolioItem::firstOrFail();
    expect($item->cover_image_path)->toEndWith('.webp')
        ->and($item->approval_status)->toBe(ApprovalStatus::Submitted);

    Storage::disk('public')->assertExists($item->cover_image_path);
    Storage::disk('public')->assertExists($item->gallery_paths[0]);

    // Certificate stored on private disk
    $pdf = UploadedFile::fake()->create('sertifikat.pdf', 200, 'application/pdf');
    $this->actingAs($student)
        ->post(route('portal.certificates.store'), [
            'title' => 'Sertifikat BNSP',
            'issuer_name' => 'LSP P1',
            'issuer_type' => CertificateIssuerType::Lsp->value,
            'document' => $pdf,
        ])
        ->assertRedirect(route('portal.certificates.index'));

    $cert = Certificate::firstOrFail();
    Storage::disk('private')->assertExists($cert->document_path);
    Storage::disk('public')->assertMissing($cert->document_path);

    // Other student cannot download private certificate
    $this->actingAs($otherStudent)
        ->get(route('portal.certificates.download', $cert))
        ->assertForbidden();

    // Owner can download
    $this->actingAs($student)
        ->get(route('portal.certificates.download', $cert))
        ->assertOk();
});

test('seo indexability gate requires all 5 quality and UU PDP conditions', function () {
    $major = Major::factory()->create();
    $teacher = User::factory()->teacher()->create();
    $teacher->assignedMajors()->sync([$major->id]);

    $student = User::factory()->student()->create();
    $profile = StudentProfile::factory()->create([
        'user_id' => $student->id,
        'major_id' => $major->id,
        'visibility' => ProfileVisibility::Private,
        'consent_by_guardian' => false,
        'bio_narrative' => 'Bio masih pendek.',
        'seo_indexable' => false,
    ]);

    // Update profile with 110 words & public & guardian consent, but no approved work yet
    $longBio = implode(' ', array_fill(0, 110, 'pengalaman'));
    $this->actingAs($student)
        ->put(route('portal.profile.update'), [
            'headline' => 'Web Developer SMK',
            'bio_narrative' => $longBio,
            'career_status' => 'seeking',
            'visibility' => ProfileVisibility::Public->value,
            'consent_by_guardian' => '1',
        ])
        ->assertRedirect(route('portal.profile.edit'));

    expect($profile->fresh()->seo_indexable)->toBeFalse();

    // Student adds >= 120-word portfolio and submits
    $portfolio = PortfolioItem::factory()->create([
        'student_profile_id' => $profile->id,
        'problem_statement' => implode(' ', array_fill(0, 45, 'masalah')),
        'process_and_role' => implode(' ', array_fill(0, 45, 'proses')),
        'outcome_summary' => implode(' ', array_fill(0, 45, 'dampak')),
        'approval_status' => ApprovalStatus::Submitted,
    ]);

    // Teacher approves with endorsement note -> seo_indexable becomes true!
    $this->actingAs($teacher)
        ->post(route('teacher.portfolios.decide', $portfolio), [
            'decision' => 'approved',
            'teacher_endorsement_note' => 'Direkomendasikan sebagai portofolio unggulan.',
        ])
        ->assertRedirect(route('teacher.dashboard'));

    expect($profile->fresh()->seo_indexable)->toBeTrue();

    // Hiding the only qualifying portfolio flips seo_indexable back to false
    $this->actingAs($student)
        ->post(route('portal.portfolios.toggle-hidden', $portfolio))
        ->assertRedirect(route('portal.portfolios.index'));

    expect($profile->fresh()->seo_indexable)->toBeFalse();
});
