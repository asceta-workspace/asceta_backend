<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['recruitment_applications', 'pde_applications'] as $tableName) {
            if (!Schema::hasColumn($tableName, 'confirmation_email_sent_at')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->timestamp('confirmation_email_sent_at')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['recruitment_applications', 'pde_applications'] as $tableName) {
            if (Schema::hasColumn($tableName, 'confirmation_email_sent_at')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->dropColumn('confirmation_email_sent_at');
                });
            }
        }
    }
};
