<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            // Звʼязок з категорією
            $table->foreignId('category_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Заголовок статті
            $table->string('title');

            // URL (napr: yak-ekonomyty-na-yizhi-studentu)
            $table->string('slug')->unique();

            // Короткий опис (для списків і SEO)
            $table->text('excerpt')->nullable();

            // Основний контент (HTML або Markdown)
            $table->longText('content');

            // Опубліковано чи ні
            $table->boolean('is_published')->default(false);

            // Дата публікації
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
