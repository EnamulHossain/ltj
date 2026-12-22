<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outlets', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name');
            $table->string('country', 100)->index();
            $table->enum('outlet_type', ['flagship', 'partner_franchise'])->default('flagship');
            $table->unsignedSmallInteger('launch_year')->default(2027);
            $table->boolean('has_humanity_wall')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Strategic plan §20: Mandatory IP / celebrity rights clearance before publishing LTJ Legacy items
        Schema::create('legacy_rights_clearances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_id')->nullable()->constrained()->nullOnDelete();
            $table->string('rights_holder');
            $table->string('reference_code', 80)->unique();
            $table->enum('status', ['pending', 'cleared', 'restricted'])->default('pending')->index();
            $table->timestamp('rights_cleared_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legacy_rights_clearances');
        Schema::dropIfExists('outlets');
    }
};
