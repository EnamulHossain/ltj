<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('community_designs', function (Blueprint $table) {
            $table->id();
            $table->string('design_code', 32)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('base_product_id')->constrained('products')->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->json('customization_payload')->nullable();
            $table->string('preview_image')->nullable();
            $table->enum('status', ['draft', 'pending_review', 'approved', 'rejected', 'in_production'])->default('draft')->index();
            $table->unsignedInteger('votes_count')->default(0)->index();
            $table->text('studio_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_designs');
    }
};
