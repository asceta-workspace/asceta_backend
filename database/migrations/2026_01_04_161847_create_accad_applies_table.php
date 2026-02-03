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
        Schema::create('accad_applies', function (Blueprint $table) {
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

            // Origin Information
            $table->string('state_of_origin', 100);
            $table->string('local_government_area', 100);
            $table->text('permanent_home_address');

            // Next of Kin Information
            $table->string('next_of_kin_name', 100);
            $table->string('next_of_kin_relationship', 50);
            $table->string('next_of_kin_phone', 20);
            $table->text('next_of_kin_address');

            // Passport Photo
            $table->string('passport_photo_url')->nullable();

            //coursee information
            $table->string('course', 100);
            $table->string('sub_course', 100)->nullable();

            // Application Status
            $table->enum('application_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->uuid('payment_id')->nullable();

            // Payment Status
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
        Schema::dropIfExists('accad_applies');
    }
};
