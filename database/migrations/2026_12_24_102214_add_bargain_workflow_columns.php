<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bargain_offers', function (Blueprint $table): void {
            $table->json('suggested_prices')->nullable()->after('offered_price');
            $table->unsignedTinyInteger('attempts')->default(1)->after('status');
            $table->string('rejection_reason', 255)->nullable()->after('attempts');
            $table->timestamp('redeemed_at')->nullable()->after('expires_at');
        });

        Schema::table('cart_items', function (Blueprint $table): void {
            $table->foreignId('bargain_offer_id')
                ->nullable()
                ->after('product_id')
                ->constrained('bargain_offers')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('bargain_offer_id');
        });

        Schema::table('bargain_offers', function (Blueprint $table): void {
            $table->dropColumn(['suggested_prices', 'attempts', 'rejection_reason', 'redeemed_at']);
        });
    }
};
