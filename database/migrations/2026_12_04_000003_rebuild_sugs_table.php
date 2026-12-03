<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * The original sugs table was a bare stub (id + timestamps only).
     * Rebuild it as a proper SUG executives/officers table.
     */
    public function up(): void
    {
        Schema::dropIfExists('sugs');

        Schema::create('sugs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('position', 150)->comment('SUG office, e.g. President, Secretary');
            $table->string('department', 150)->nullable();
            $table->string('level', 50)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('image_url')->nullable();
            $table->text('bio')->nullable();
            $table->string('tenure', 50)->nullable()->comment('e.g. 2025/2026 session');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sugs');

        Schema::create('sugs', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }
};
