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
        Schema::create('curriculum_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_id')->constrained('curricula')->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->restrictOnDelete();
            $table->foreignId('program_cycle_id')->nullable()->constrained()->nullOnDelete(); // ciclo/série em que o módulo é cursado
            // nulo = comum a todas as habilitações. RESTRICT (não SET NULL): apagar uma
            // habilitação não pode transformar seus módulos em "comuns".
            $table->foreignId('program_track_id')->nullable()->constrained()->restrictOnDelete();
            // Coluna gerada: unique com NULL não barra duplicata do mesmo módulo comum.
            $table->unsignedBigInteger('program_track_key')->storedAs('coalesce(program_track_id, 0)');
            $table->string('kind')->default('required'); // required|elective|optional
            $table->unsignedInteger('workload_hours')->nullable();
            $table->decimal('credits', 4, 1)->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
            $table->unique(['curriculum_id', 'module_id', 'program_track_key'], 'curriculum_module_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_modules');
    }
};
