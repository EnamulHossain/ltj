<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('design_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_design_id')->constrained('community_designs')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['community_design_id', 'user_id']);
        });

        Schema::create('creator_royalty_agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('community_design_id')->constrained('community_designs')->cascadeOnDelete();
            $table->decimal('royalty_rate', 5, 2)->default(2.50);
            $table->string('contract_ref', 64)->unique();
            $table->enum('status', ['draft', 'active', 'expired'])->default('draft');
            $table->timestamps();
        });

        Schema::create('collection_pipeline_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('stage_order');
            $table->string('stage_name', 120);
            $table->unsignedTinyInteger('target_day');
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['collection_id', 'stage_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_pipeline_stages');
        Schema::dropIfExists('creator_royalty_agreements');
        Schema::dropIfExists('design_votes');
    }
};
