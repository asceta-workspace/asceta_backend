<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The public recruitment form (asceta_frontend) collects a different, richer
 * set of fields than the original admin-facing schema assumed: it has no
 * next-of-kin section, allows "Other" as a marital status, and captures the
 * advertised position, salary scale and NYSC details.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            // The public form does not collect next of kin.
            $table->string('next_of_kin_name', 100)->nullable()->change();
            $table->string('next_of_kin_relationship', 50)->nullable()->change();
            $table->string('next_of_kin_phone', 20)->nullable()->change();
            $table->text('next_of_kin_address')->nullable()->change();

            // The public form offers Single / Married / Other.
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed', 'other'])
                ->default('single')
                ->change();

            // Fields the public form captures that the original schema lacked.
            $table->string('position_id', 100)->nullable()->after('position_applied');
            $table->string('salary_scale', 50)->nullable()->after('position_id');
            $table->string('nysc_status', 30)->nullable()->after('employment_type');
            $table->string('nysc_certificate_no', 100)->nullable()->after('nysc_status');
        });
    }

    public function down(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->dropColumn(['position_id', 'salary_scale', 'nysc_status', 'nysc_certificate_no']);

            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])
                ->default('single')
                ->change();

            $table->string('next_of_kin_name', 100)->nullable(false)->change();
            $table->string('next_of_kin_relationship', 50)->nullable(false)->change();
            $table->string('next_of_kin_phone', 20)->nullable(false)->change();
            $table->text('next_of_kin_address')->nullable(false)->change();
        });
    }
};
