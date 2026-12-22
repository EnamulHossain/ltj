<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country', 100)->index();
            $table->string('specialty');
            $table->unsignedTinyInteger('target_allocation_pct')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 64)->unique();
            $table->string('name');
            $table->string('category', 60)->default('fabric');
            $table->unsignedInteger('stock_days_coverage')->default(60);
            $table->string('unit', 30)->default('meters');
            $table->decimal('quantity_on_hand', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('community_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('campaign', 80)->default('My LTJ Look')->index();
            $table->string('title');
            $table->text('body');
            $table->unsignedInteger('likes_count')->default(0);
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('delivery_mode', 40)->default('standard')->after('humanity_contribution_id');
            $table->date('preferred_delivery_date')->nullable()->after('delivery_mode');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['delivery_mode', 'preferred_delivery_date']);
        });

        Schema::dropIfExists('community_posts');
        Schema::dropIfExists('materials');
        Schema::dropIfExists('factories');
    }
};
