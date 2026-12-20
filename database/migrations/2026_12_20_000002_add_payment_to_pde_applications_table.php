<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pde_applications', function (Blueprint $table) {
            // Application number is now generated only after payment succeeds.
            $table->string('application_id')->nullable()->change();
            $table->uuid('payment_id')->nullable()->after('application_id');
            $table->boolean('paid')->default(false)->after('payment_id');
            $table->timestamp('paid_at')->nullable()->after('paid');
        });

        // Applications created before the fee was introduced already have a number; treat them as paid.
        DB::table('pde_applications')
            ->whereNotNull('application_id')
            ->update([
                'paid' => true,
                'paid_at' => DB::raw('created_at'),
            ]);
    }

    public function down(): void
    {
        Schema::table('pde_applications', function (Blueprint $table) {
            $table->dropColumn(['payment_id', 'paid', 'paid_at']);
            $table->string('application_id')->nullable(false)->change();
        });
    }
};
