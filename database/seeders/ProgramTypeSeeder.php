<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProgramType;


class ProgramTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Curso de longa duração anual', 'slug' => 'longa-duracao-anual',
            'default_cycle_type' => 'anual', 'default_enrollment_mode' => 'por_module',
            'uses_cycles' => true, 'uses_curriculum' => true],
            
            ['name' => 'Curso de longa duração semestral', 'slug' => 'longa-duracao-semestral',
            'default_cycle_type' => 'semestral', 'default_enrollment_mode' => 'por_module',
            'uses_cycles' => true, 'uses_curriculum' => true],
            
            ['name' => 'Curso de curta duração', 'slug' => 'curta-duracao',
            'default_cycle_type' => 'mensal', 'default_enrollment_mode' => 'por_periodo',
            'uses_cycles' => true, 'uses_curriculum' => true],
            
            ['name' => 'Oficina', 'slug' => 'oficina',
            'default_cycle_type' => 'semanal', 'default_enrollment_mode' => 'continua',
            'uses_cycles' => false, 'uses_curriculum' => false],
        ];

        foreach ($types as $type) {
            ProgramType::updateOrCreate(['slug' => $type['slug']], $type);
        }
    }
}
