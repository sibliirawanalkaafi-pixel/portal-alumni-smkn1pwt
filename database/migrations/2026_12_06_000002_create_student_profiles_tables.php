<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('major_id')->constrained('majors')->restrictOnDelete();
            $table->year('cohort_year')->index();
            $table->enum('current_grade', ['XI', 'XII', 'ALUMNI'])->default('XI')->index();
            $table->enum('lifecycle_status', ['active', 'graduated', 'dropped'])->default('active')->index();
            $table->string('public_slug')->unique();
            $table->string('headline')->nullable();
            $table->text('bio_narrative')->nullable();
            $table->string('avatar_path')->nullable();
            $table->enum('career_status', ['studying', 'working', 'entrepreneur', 'seeking', 'unspecified'])->default('unspecified')->index();
            $table->string('current_company_or_campus')->nullable();
            $table->string('current_role_or_major')->nullable();
            $table->json('external_links')->nullable();
            $table->enum('visibility', ['public', 'unlisted', 'private'])->default('private')->index();
            $table->timestamp('consent_given_at')->nullable();
            $table->boolean('consent_by_guardian')->default(false);
            $table->boolean('seo_indexable')->default(false)->index();
            $table->date('birth_date')->nullable();
            $table->timestamp('personal_email_bound_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('student_skill', function (Blueprint $table) {
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained('skills')->cascadeOnDelete();
            $table->boolean('is_verified')->default(false);
            $table->primary(['student_profile_id', 'skill_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_skill');
        Schema::dropIfExists('student_profiles');
    }
};
