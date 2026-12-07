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
        Schema::create('program_cycles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('name');                    // 1º ano, 2º semestre, Semana 1
            $table->unsignedSmallInteger('position')->default(1);
            $table->unsignedSmallInteger('duration_days')->nullable(); // opcional, p/ custom
            $table->timestamps();
            $table->unique(['program_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_cycles');
    }
};
