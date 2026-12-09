<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('graduation_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->unique()->constrained('student_profiles')->restrictOnDelete();
            $table->year('graduation_year')->index();
            $table->string('skl_number')->nullable()->unique();
            $table->enum('graduation_status', ['passed', 'delayed', 'failed'])->index();
            $table->string('predicate', 100)->nullable();
            $table->string('access_pin_hash')->nullable();
            $table->char('verification_code', 26)->unique();
            $table->timestamp('published_at')->nullable()->index();
            $table->json('immutable_snapshot')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->foreignId('locked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100)->index();
            $table->string('subject_type', 150)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('graduation_records');
    }
};
