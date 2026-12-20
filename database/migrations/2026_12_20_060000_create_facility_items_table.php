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
        Schema::create('facility_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('building_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('room_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('item_type')->index();
            $table->string('category')->index();
            $table->string('brand')->nullable();
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->string('unit', 24)->default('unit');
            $table->string('condition')->default('baik')->index();
            $table->unsignedSmallInteger('acquisition_year')->nullable();
            $table->boolean('render_in_3d')->default(true);
            $table->json('placement')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facility_items');
    }
};
