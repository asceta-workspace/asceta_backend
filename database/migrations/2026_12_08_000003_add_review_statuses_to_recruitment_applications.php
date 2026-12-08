<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->enum('application_status', [
                'submitted',
                'pending',
                'under_review',
                'shortlisted',
                'approved',
                'rejected',
            ])->default('submitted')->change();
        });
    }

    public function down(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->enum('application_status', [
                'pending',
                'shortlisted',
                'approved',
                'rejected',
            ])->default('pending')->change();
        });
    }
};
