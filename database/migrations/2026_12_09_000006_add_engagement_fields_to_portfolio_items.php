<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->string('keywords')->nullable()->after('cover_image_path');
            $table->unsignedBigInteger('views_count')->default(0)->after('is_hidden_by_owner');
            $table->unsignedBigInteger('likes_count')->default(0)->after('views_count');
        });

        Schema::create('portfolio_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_item_id')->constrained('portfolio_items')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('author_name', 100);
            $table->string('author_role', 80)->nullable();
            $table->text('body');
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_comments');

        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->dropColumn(['keywords', 'views_count', 'likes_count']);
        });
    }
};
