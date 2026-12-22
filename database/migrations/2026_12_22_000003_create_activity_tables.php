<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Действия пользователей: отзывы, избранное, обращения из формы обратной связи. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('text');
            $table->boolean('hidden')->default(false);
            $table->timestamps();

            // один пользователь - один отзыв о сервисе
            $table->unique(['service_id', 'user_id']);
        });

        Schema::create('favorites', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['user_id', 'service_id']);
        });

        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            // гость тоже может написать, поэтому поле необязательное
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->string('email');
            $table->string('subject', 200);
            $table->text('message');
            $table->string('status', 20)->default('NEW')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('reviews');
    }
};
