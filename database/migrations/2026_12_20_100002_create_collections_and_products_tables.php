<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('type', ['every_45', 'micro', 'prestige', 'legacy'])->default('every_45')->index();
            $table->timestamp('launch_date')->nullable()->index();
            $table->boolean('is_early_bird_active')->default(false)->index();
            $table->string('status', 30)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sku', 64)->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image_url')->nullable();
            $table->enum('tier', ['fast', 'prestige'])->default('fast')->index();
            $table->decimal('base_price', 12, 2);
            $table->decimal('min_bargain_price', 12, 2)->nullable();
            $table->decimal('auto_accept_bargain_price', 12, 2)->nullable();
            $table->boolean('is_customizable')->default(false)->index();
            $table->json('brand_locked_config')->nullable();
            $table->json('customizable_zones_config')->nullable();
            $table->unsignedInteger('stock_qty')->default(0);
            $table->string('status', 30)->default('active')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('collections');
    }
};
