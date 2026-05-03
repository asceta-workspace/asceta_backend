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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('college_id')->constrained('colleges');
            $table->string('name');
            $table->string('slug');
            $table->text('about');
            $table->string('photo')->nullable();
            $table->string('hod_name')->nullable();
            $table->string('hod_photo')->nullable();
            $table->text('hod_about')->nullable();
            $table->json('adm_requirements')->nullable();
            $table->json('dept_curriculum')->nullable();
            $table->text('staff_profiles')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
