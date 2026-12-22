<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bargain_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('offered_price', 12, 2);
            $table->decimal('counter_price', 12, 2)->nullable();
            $table->enum('status', ['pending', 'countered', 'accepted', 'rejected', 'expired'])->default('pending')->index();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('auctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->decimal('starting_bid', 12, 2);
            $table->decimal('reserve_price', 12, 2)->nullable();
            $table->decimal('current_bid', 12, 2)->default(0.00);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable()->index();
            $table->enum('status', ['scheduled', 'active', 'ended', 'cancelled'])->default('scheduled')->index();
            $table->timestamps();
        });

        Schema::create('auction_bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('bid_amount', 12, 2);
            $table->boolean('is_winning')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('exchange_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->enum('listing_type', ['resale', 'swap', 'trade_in', 'repair'])->default('resale')->index();
            $table->decimal('asking_price', 12, 2)->nullable();
            $table->string('condition_grade', 40)->default('mint');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'in_escrow', 'completed', 'cancelled'])->default('active')->index();
            $table->timestamps();
        });

        Schema::create('product_passports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('rfid_uid', 100)->unique()->nullable();
            $table->string('nfc_token', 120)->unique()->nullable();
            $table->string('qr_code', 120)->unique();
            $table->string('origin_country', 100)->default('Italy');
            $table->foreignId('designer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_authentic')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_passports');
        Schema::dropIfExists('exchange_listings');
        Schema::dropIfExists('auction_bids');
        Schema::dropIfExists('auctions');
        Schema::dropIfExists('bargain_offers');
    }
};
