<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pde_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('application_id')->unique();

            // Personal information
            $table->string('surname', 100);
            $table->string('first_name', 100);
            $table->string('other_names', 100)->nullable();
            $table->enum('sex', ['male', 'female']);
            $table->date('date_of_birth');
            $table->string('phone_number', 20);
            $table->string('email', 100)->unique();
            $table->string('marital_status', 20)->nullable();

            // Origin and contact
            $table->string('state_of_origin', 100);
            $table->string('local_government_area', 100);
            $table->text('contact_address');

            // Next of kin
            $table->string('next_of_kin_name', 100)->nullable();
            $table->string('next_of_kin_relationship', 50)->nullable();
            $table->string('next_of_kin_phone', 20)->nullable();

            // Entry qualification
            $table->enum('highest_qualification', ['hnd', 'bachelor', 'master', 'doctorate', 'other']);
            $table->string('qualification_other', 150)->nullable();
            $table->string('course_of_study', 150);
            $table->string('institution_attended', 200);
            $table->string('year_of_graduation', 10);
            $table->string('nysc_status', 30)->nullable();

            // Applicant category and study preference
            $table->enum('applicant_category', ['non_education_graduate', 'serving_teacher', 'career_change', 'technical_vocational', 'other']);
            $table->enum('study_mode', ['physical', 'online', 'blended']);
            $table->string('study_centre', 150)->nullable();
            $table->string('employer', 200)->nullable();
            $table->string('teaching_subject_area', 150)->nullable();

            // Uploaded documents
            $table->string('passport_photo_path')->nullable();
            $table->string('degree_certificate_path')->nullable();
            $table->string('transcript_path')->nullable();
            $table->string('lga_identification_path')->nullable();

            // Review
            $table->enum('application_status', ['submitted', 'pending', 'under_review', 'shortlisted', 'approved', 'rejected'])->default('submitted');
            $table->text('admin_remarks')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->index('application_status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pde_applications');
    }
};
