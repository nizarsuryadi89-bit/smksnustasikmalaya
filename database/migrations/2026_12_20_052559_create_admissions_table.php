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
        Schema::create('admissions', function (Blueprint $table): void {
            $table->id();
            $table->string('registration_number', 32)->unique();
            $table->string('academic_year', 20)->default('2027/2028')->index();
            $table->string('major', 20)->index();
            $table->string('full_name', 150);
            $table->string('nisn', 20)->nullable();
            $table->string('gender', 1);
            $table->string('birth_place', 100);
            $table->date('birth_date');
            $table->string('origin_school', 150);
            $table->string('parent_name', 150);
            $table->string('phone', 30);
            $table->text('address');
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('menunggu')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
