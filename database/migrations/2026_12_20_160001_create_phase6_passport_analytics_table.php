<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Strategic plan §15: Strictly anonymous fitting-room analytics (no post-purchase tracking)
        Schema::create('rfid_fitting_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('store_code', 40)->default('OMAN-01')->index();
            $table->enum('event_type', ['interaction', 'try', 'purchase'])->index();
            $table->timestamp('occurred_at')->useCurrent()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfid_fitting_events');
    }
};
