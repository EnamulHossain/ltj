<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->enum('vesting_status', ['vested', 'unvested', 'expired'])->default('vested')->after('reason')->index();
            $table->timestamp('vests_at')->nullable()->after('vesting_status')->index();
        });

        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['pending', 'qualified', 'rewarded', 'flagged'])->default('pending')->index();
            $table->unsignedInteger('reward_points')->default(500);
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropColumn(['vesting_status', 'vests_at']);
        });
    }
};
