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
        Schema::create('program_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // Curso de longa duração, curta duração, Oficina
            $table->string('slug')->unique();
            $table->string('default_cycle_type')->nullable();
            $table->string('default_enrollment_mode')->nullable();
            $table->boolean('uses_cycles')->default(true);     // oficinas: false
            $table->boolean('uses_curriculum')->default(true); // oficinas: false (ofertas avulsas)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_types');
    }
};
