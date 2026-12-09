<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['project', 'pkl', 'ukk', 'competition', 'alumni_work'])->index();
            $table->enum('source_type', ['school_logbook', 'alumni_self'])->default('school_logbook')->index();
            $table->string('period_label', 100)->nullable();
            $table->string('organization_name')->nullable();
            $table->text('problem_statement')->nullable();
            $table->text('process_and_role')->nullable();
            $table->text('outcome_summary')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('repo_url')->nullable();
            $table->string('cover_image_path')->nullable();
            $table->json('gallery_paths')->nullable();
            $table->enum('approval_status', ['draft', 'submitted', 'approved', 'revision_needed', 'rejected'])->default('draft')->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('teacher_endorsement_note')->nullable();
            $table->boolean('is_locked')->default(false)->index();
            $table->boolean('is_hidden_by_owner')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->fullText(['title', 'problem_statement', 'outcome_summary'], 'portfolio_items_fulltext_idx');
        });

        Schema::create('portfolio_skill', function (Blueprint $table) {
            $table->foreignId('portfolio_item_id')->constrained('portfolio_items')->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained('skills')->cascadeOnDelete();
            $table->primary(['portfolio_item_id', 'skill_id']);
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('issuer_name');
            $table->enum('issuer_type', ['lsp', 'industry', 'school', 'competition'])->index();
            $table->string('credential_number')->nullable();
            $table->date('issued_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->string('document_path')->nullable();
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->boolean('is_locked')->default(false)->index();
            $table->boolean('show_on_public_profile')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('portfolio_skill');
        Schema::dropIfExists('portfolio_items');
    }
};
