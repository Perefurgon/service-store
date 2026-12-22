<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Каталог: категории, теги, сервисы, связь сервисов с тегами и скриншоты. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 100)->unique();
            $table->string('description', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->string('slug', 50)->unique();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            // restrict: категорию, в которой есть сервисы, удалить нельзя
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->string('short_description', 300);
            $table->mediumText('description')->nullable();
            $table->string('website_url', 500)->nullable();
            $table->string('logo_url', 500)->nullable();
            $table->string('pricing_model', 20);
            $table->decimal('price_from', 10, 2)->nullable();
            // рейтинг хранится готовым, чтобы не считать его при каждом показе каталога
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->timestamps();

            $table->index('name');
            $table->index('created_at');
        });

        Schema::create('service_tag', function (Blueprint $table) {
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['service_id', 'tag_id']);
        });

        Schema::create('screenshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('file_path', 500);
            $table->string('caption', 200)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screenshots');
        Schema::dropIfExists('service_tag');
        Schema::dropIfExists('services');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('categories');
    }
};
