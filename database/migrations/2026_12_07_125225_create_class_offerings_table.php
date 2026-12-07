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
        Schema::create('class_offerings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('curriculum_module_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('name')->nullable();                      // obrigatório se não há módulo de matriz
            $table->unsignedInteger('workload_hours')->nullable();   // idem; senão herda da matriz
            // Entre habilitações do MESMO programa não precisa de flag. Só serve para
            // abrir a oferta a alunos de OUTROS programas (cenário "computação + química").
            $table->boolean('is_shared')->default(false);
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->date('starts_on')->nullable();     // sobrescreve a turma, se necessário
            $table->date('ends_on')->nullable();
            $table->string('status')->default('planned');
            $table->timestamps();
            $table->unique(['school_class_id', 'curriculum_module_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_offerings');
    }
};
