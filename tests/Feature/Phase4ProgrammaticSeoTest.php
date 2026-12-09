<?php

use App\Enums\ApprovalStatus;
use App\Enums\GraduationStatus;
use App\Enums\ProfileVisibility;
use App\Enums\VerificationStatus;
use App\Models\Certificate;
use App\Models\GraduationRecord;
use App\Models\Major;
use App\Models\PortfolioItem;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Models\User;

test('privacy leak guard enforces 404 on private, noindex on unlisted, and zero PII in public HTML or JSON-LD', function () {
    $major = Major::factory()->create(['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak', 'slug' => 'rpl']);

    // 1. Private profile -> 404
    $privateUser = User::factory()->student('0084000001')->create(['name' => 'Siswa Rahasia']);
    $privateProfile = StudentProfile::factory()->create([
        'user_id' => $privateUser->id,
        'major_id' => $major->id,
        'public_slug' => 'siswa-rahasia-rpl-2026',
        'visibility' => ProfileVisibility::Private,
        'seo_indexable' => false,
    ]);

    $this->get('/alumni/'.$privateProfile->public_slug)->assertNotFound();

    // 2. Unlisted profile -> 200 with noindex, nofollow, absent from /alumni and sitemap.xml
    $unlistedUser = User::factory()->student('0084000002')->create(['name' => 'Siswa Unlisted']);
    $unlistedProfile = StudentProfile::factory()->create([
        'user_id' => $unlistedUser->id,
        'major_id' => $major->id,
        'public_slug' => 'siswa-unlisted-rpl-2026',
        'visibility' => ProfileVisibility::Unlisted,
        'seo_indexable' => false,
        'birth_date' => '2008-03-09',
    ]);

    $unlistedRes = $this->get('/alumni/'.$unlistedProfile->public_slug);
    $unlistedRes->assertOk();
    $unlistedRes->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    expect($unlistedRes->getContent())
        ->toContain('content="noindex, nofollow"')
        ->not->toContain('0084000002')
        ->not->toContain('2008-03-09');

    $this->get('/alumni')
        ->assertOk()
        ->assertDontSee('siswa-unlisted-rpl-2026');

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex')
        ->assertDontSee('siswa-unlisted-rpl-2026')
        ->assertDontSee('siswa-rahasia-rpl-2026');
});

test('incomplete public profile emits noindex follow and complete profile emits valid JSON-LD without PII', function () {
    $major = Major::factory()->create(['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak', 'slug' => 'rpl']);
    $skillA = Skill::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
    $skillB = Skill::factory()->create(['name' => 'MySQL', 'slug' => 'mysql']);

    // Incomplete public profile -> noindex, follow, omitted from sitemap
    $incompleteUser = User::factory()->student('0085000001')->create(['name' => 'Rafi Pendek']);
    $incompleteProfile = StudentProfile::factory()->create([
        'user_id' => $incompleteUser->id,
        'major_id' => $major->id,
        'public_slug' => 'rafi-pendek-rpl-2026',
        'bio_narrative' => 'Terlalu singkat.',
        'visibility' => ProfileVisibility::Public,
        'consent_by_guardian' => true,
        'seo_indexable' => false,
    ]);

    $incompleteRes = $this->get('/alumni/'.$incompleteProfile->public_slug);
    $incompleteRes->assertOk();
    expect($incompleteRes->getContent())->toContain('content="noindex, follow"');
    $this->get('/sitemap.xml')->assertDontSee('rafi-pendek-rpl-2026');

    // Complete public profile -> index, follow + valid decodable JSON-LD + zero PII/SKL leak
    $completeUser = User::factory()->student('0085000002')->create([
        'name' => 'Nadia Kusuma',
        'email' => 'nadia.pribadi@gmail.com',
    ]);
    $completeProfile = StudentProfile::factory()->create([
        'user_id' => $completeUser->id,
        'major_id' => $major->id,
        'cohort_year' => 2025,
        'public_slug' => 'nadia-kusuma-rpl-2025',
        'headline' => 'Fullstack Web Developer',
        'bio_narrative' => implode(' ', array_fill(0, 110, 'portofolio')),
        'visibility' => ProfileVisibility::Public,
        'consent_by_guardian' => true,
        'seo_indexable' => true,
        'birth_date' => '2007-12-20',
    ]);
    $completeProfile->skills()->sync([
        $skillA->id => ['is_verified' => true],
        $skillB->id => ['is_verified' => true],
    ]);

    $work = PortfolioItem::factory()->create([
        'student_profile_id' => $completeProfile->id,
        'title' => 'Sistem E-Raport SMK',
        'slug' => 'sistem-e-raport-smk',
        'problem_statement' => implode(' ', array_fill(0, 45, 'masalah')),
        'process_and_role' => implode(' ', array_fill(0, 45, 'proses')),
        'outcome_summary' => implode(' ', array_fill(0, 45, 'dampak')),
        'approval_status' => ApprovalStatus::Approved,
        'teacher_endorsement_note' => 'Implementasi arsitektur sangat baik.',
        'is_hidden_by_owner' => false,
    ]);
    $work->skills()->sync([$skillA->id, $skillB->id]);

    Certificate::factory()->create([
        'student_profile_id' => $completeProfile->id,
        'title' => 'Sertifikat Web Developer BNSP',
        'verification_status' => VerificationStatus::Verified,
        'show_on_public_profile' => true,
    ]);

    GraduationRecord::factory()->create([
        'student_profile_id' => $completeProfile->id,
        'graduation_year' => 2025,
        'skl_number' => '421.5/RAHASIA-SKL/2025',
        'graduation_status' => GraduationStatus::Passed,
    ]);

    $res = $this->get('/alumni/'.$completeProfile->public_slug);
    $res->assertOk();
    $html = $res->getContent();

    expect($html)
        ->toContain('content="index, follow"')
        ->toContain('Nadia Kusuma')
        ->toContain('Sertifikat Web Developer BNSP')
        ->not->toContain('0085000002')
        ->not->toContain('2007-12-20')
        ->not->toContain('nadia.pribadi@gmail.com')
        ->not->toContain('421.5/RAHASIA-SKL/2025');

    // Parse & verify JSON-LD block
    preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
    expect($matches)->toHaveCount(2);
    $decoded = json_decode($matches[1], true);
    expect($decoded)->toBeArray()
        ->and($decoded['@type'])->toBe('ProfilePage')
        ->and($decoded['mainEntity']['@type'])->toBe('Person')
        ->and($decoded['mainEntity']['name'])->toBe('Nadia Kusuma')
        ->and($decoded['mainEntity']['hasCredential'][0]['@type'])->toBe('EducationalOccupationalCredential');

    // Karya page emits CreativeWork + BreadcrumbList JSON-LD
    $workRes = $this->get('/karya/'.$work->slug);
    $workRes->assertOk();
    preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $workRes->getContent(), $workMatches);
    $workDecoded = json_decode($workMatches[1], true);
    expect($workDecoded['@graph'][0]['@type'])->toBe('CreativeWork')
        ->and($workDecoded['@graph'][1]['@type'])->toBe('BreadcrumbList');

    // Sitemap includes complete profile & work; hubs & robots.txt match rules
    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee('nadia-kusuma-rpl-2025')
        ->assertSee('sistem-e-raport-smk')
        ->assertSee('/jurusan/rpl')
        ->assertSee('/angkatan/2025')
        ->assertSee('/keahlian/laravel');

    // Skill with < 2 items gets noindex, follow; >= 2 gets index, follow
    $this->get('/keahlian/laravel')->assertOk()->assertSee('content="index, follow"', false);
    $skillRare = Skill::factory()->create(['name' => 'Rust', 'slug' => 'rust']);
    $this->get('/keahlian/'.$skillRare->slug)->assertOk()->assertSee('content="noindex, follow"', false);

    // robots.txt disallows private zones, never /verify
    $robots = $this->get('/robots.txt');
    $robots->assertOk();
    expect($robots->getContent())
        ->toContain('Disallow: /admin')
        ->toContain('Disallow: /portal')
        ->toContain('Disallow: /cek-kelulusan')
        ->toContain('Disallow: /skl')
        ->not->toContain('Disallow: /verify')
        ->toContain('Sitemap:');
});
