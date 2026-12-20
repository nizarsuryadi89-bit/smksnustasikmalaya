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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->unsignedTinyInteger('floor')->index();
            $table->string('category')->index();
            $table->string('department')->nullable()->index();
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->decimal('area_sqm', 8, 2)->nullable();
            $table->string('status')->default('aktif')->index();
            $table->text('description')->nullable();
            $table->json('geometry')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
