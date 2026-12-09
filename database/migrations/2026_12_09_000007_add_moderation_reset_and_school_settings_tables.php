<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->timestamp('taken_down_at')->nullable()->after('is_hidden_by_owner');
            $table->foreignId('taken_down_by')->nullable()->after('taken_down_at')->constrained('users')->nullOnDelete();
            $table->string('taken_down_reason', 500)->nullable()->after('taken_down_by');
        });

        Schema::create('password_reset_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('identifier', 150);
            $table->string('requester_name', 120);
            $table->string('reason', 500)->nullable();
            $table->string('status', 30)->default('pending');
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->string('admin_note', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('school_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_settings');
        Schema::dropIfExists('password_reset_requests');

        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('taken_down_by');
            $table->dropColumn(['taken_down_at', 'taken_down_reason']);
        });
    }
};
