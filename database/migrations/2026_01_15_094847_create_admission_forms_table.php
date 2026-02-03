<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admission_forms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('application_id')->unique();

            // Personal Information
            $table->string('surname');
            $table->string('full_name');
            $table->string('sex');
            $table->string('marital_status');
            $table->date('date_of_birth');
            $table->string('phone_number');
            $table->string('email')->unique();

            // Origin Information
            $table->string('state_of_origin');
            $table->string('local_government_area');
            $table->text('permanent_home_address');

            // Next of Kin Information
            $table->string('next_of_kin_name');
            $table->string('next_of_kin_relationship');
            $table->string('next_of_kin_phone');
            $table->text('next_of_kin_address');

            // Academic Information
            $table->string('college');
            $table->string('department');
            $table->string('exam_type');
            $table->string('jamb_regno')->nullable();
            $table->uuid('payment_id')->nullable();

            // Files
            $table->string('passport_photo_path')->nullable();
            $table->string('result_file_path')->nullable();

            // Status
            $table->string('application_status')->default('pending');
            $table->boolean('paid')->default(false);
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_forms');
    }
};
