<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('following_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['follower_id', 'following_id']);
        });

        Schema::create('parliament_polls', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->string('topic', 60)->default('collection');
            $table->json('options');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('parliament_poll_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parliament_poll_id')->constrained('parliament_polls')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('option_index');
            $table->timestamps();

            $table->unique(['parliament_poll_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parliament_poll_votes');
        Schema::dropIfExists('parliament_polls');
        Schema::dropIfExists('user_follows');
    }
};
