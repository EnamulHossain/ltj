<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 40)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('order_type', ['standard', 'custom_studio', 'bargain', 'early_bird', 'auction', 'exchange'])->default('standard')->index();
            $table->decimal('subtotal', 12, 2)->default(0.00);
            $table->unsignedBigInteger('points_redeemed')->default(0);
            $table->decimal('total_amount', 12, 2)->default(0.00);
            $table->string('payment_status', 30)->default('pending')->index();
            $table->string('fulfillment_status', 30)->default('pending')->index();
            $table->string('humanity_contribution_id', 40)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('wallet_type', ['ltj_points', 'ltj_365_credit'])->index();
            $table->enum('type', ['credit', 'debit'])->index();
            $table->decimal('amount', 12, 2);
            $table->string('reason');
            $table->string('reference_type', 100)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->timestamps();

            $table->index(['reference_type', 'reference_id']);
        });

        Schema::create('humanity_impacts', function (Blueprint $table) {
            $table->id();
            $table->string('contribution_code', 40)->unique();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('donated_item_category', 100);
            $table->string('territory', 100)->index();
            $table->string('partner_name');
            $table->enum('status', ['allocated', 'procured', 'distributed', 'verified'])->default('allocated')->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('humanity_impacts');
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('orders');
    }
};
