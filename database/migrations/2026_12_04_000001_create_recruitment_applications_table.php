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
        Schema::create('recruitment_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('application_id')->unique();

            // Personal Information
            $table->string('surname', 100);
            $table->string('full_name', 100);
            $table->enum('sex', ['male', 'female']);
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed']);
            $table->date('date_of_birth');
            $table->string('phone_number', 20);
            $table->string('email', 100)->unique();

            // Origin / Address
            $table->string('state_of_origin', 100);
            $table->string('local_government_area', 100);
            $table->text('permanent_home_address');

            // Next of Kin
            $table->string('next_of_kin_name', 100);
            $table->string('next_of_kin_relationship', 50);
            $table->string('next_of_kin_phone', 20);
            $table->text('next_of_kin_address');

            // Position applied for
            $table->enum('staff_category', ['academic', 'non_academic', 'ad_hoc']);
            $table->string('position_applied', 150);
            $table->string('department_or_school', 150)->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'contract'])->nullable();

            // Qualifications & Experience (repeaters stored as JSON)
            $table->json('education_history')->nullable();
            $table->json('professional_certificates')->nullable();
            $table->json('work_experience')->nullable();
            $table->text('skills')->nullable();
            $table->text('publications')->nullable();

            // Uploaded documents
            $table->string('passport_photo_path')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('credentials_path')->nullable();
            $table->string('id_document_path')->nullable();

            // Review status
            $table->enum('application_status', ['pending', 'shortlisted', 'approved', 'rejected'])->default('pending');
            $table->text('admin_remarks')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recruitment_applications');
    }
};
