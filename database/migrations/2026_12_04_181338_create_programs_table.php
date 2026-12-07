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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained()->cascadeOnDelete();
            $table->foreignId('coordination_id')->constrained()->restrictOnDelete(); // 1 coordenação : N ações formativas
            $table->foreignId('program_type_id')->constrained();
            $table->string('name');
            $table->string('code')->nullable();
            $table->text('description')->nullable();
            // Comportamento configurável
            $table->string('cycle_type');       // annual|semester|quarterly|monthly|weekly|custom
            $table->unsignedSmallInteger('custom_cycle_days')->nullable(); // só para cycle_type = custom
            $table->string('enrollment_mode');  // by_period|by_module|anytime
            $table->unsignedSmallInteger('cycles_count')->nullable(); // duração padrão (nº de ciclos)
            $table->unsignedInteger('total_workload_hours')->nullable();
            $table->json('settings')->nullable(); // média, frequência mínima, escala de notas...

            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['institution_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
