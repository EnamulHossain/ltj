<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('humanity_territories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('region', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('humanity_partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained('humanity_territories')->cascadeOnDelete();
            $table->string('name');
            $table->string('partner_type', 60)->default('ngo');
            $table->boolean('is_verified')->default(true);
            $table->timestamps();
        });

        Schema::create('humanity_donation_rules', function (Blueprint $table) {
            $table->id();
            $table->string('purchased_category', 100)->unique();
            $table->string('donated_item_category', 120);
            $table->decimal('estimated_cost_min', 8, 2)->default(2.00);
            $table->decimal('estimated_cost_max', 8, 2)->default(12.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('humanity_fund_ledger', function (Blueprint $table) {
            $table->id();
            $table->foreignId('humanity_impact_id')->nullable()->constrained('humanity_impacts')->nullOnDelete();
            $table->enum('entry_type', ['allocation', 'procurement', 'distribution', 'adjustment'])->index();
            $table->decimal('amount', 12, 2);
            $table->string('notes')->nullable();
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('humanity_fund_ledger');
        Schema::dropIfExists('humanity_donation_rules');
        Schema::dropIfExists('humanity_partners');
        Schema::dropIfExists('humanity_territories');
    }
};
