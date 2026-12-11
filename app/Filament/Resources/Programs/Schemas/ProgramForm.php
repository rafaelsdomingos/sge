<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set; 
use App\Models\ProgramType;


class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('institution_id')
                    ->relationship('institution', 'name')
                    ->required(),
                Select::make('coordination_id')
                    ->relationship('coordination', 'name')
                    ->required(),
                Select::make('program_type_id')
                    ->label('Tipo de ação formativa')
                    ->relationship('type', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {
                        $type = ProgramType::find($state);

                        $set('cycle_type', $type?->default_cycle_type);
                        $set('enrollment_mode', $type?->default_enrollment_mode);
                    }),

                TextInput::make('name')
                    ->required(),
                TextInput::make('code'), 
                Textarea::make('description')
                    ->columnSpanFull(),

                Select::make('cycle_type')
                    ->label('Tipo de ciclo')
                    ->options([
                        'annual'    => 'Anual',
                        'semester'  => 'Semestral',
                        'quarterly' => 'Trimestral',
                        'monthly'   => 'Mensal',
                        'weekly'    => 'Semanal',
                        'custom'    => 'Personalizado',
                    ])
                    ->required()
                    ->live(),   


                TextInput::make('custom_cycle_days')
                    ->label('Duração do ciclo (dias)')
                    ->numeric()
                    ->visible(fn (Get $get) => $get('cycle_type') === 'custom')
                    ->required(fn (Get $get) => $get('cycle_type') === 'custom'),



                Select::make('enrollment_mode')
                    ->label('Modo de matrícula')
                    ->options([
                        'by_period' => 'Por turma (período)',
                        'by_module' => 'Por módulo',
                        'anytime'   => 'Contínua (a qualquer momento)',
                    ])
                    ->required(),
                    
                TextInput::make('cycles_count')
                    ->numeric(),
                TextInput::make('total_workload_hours')
                    ->numeric(),
                TextInput::make('settings'),
                TextInput::make('status')
                    ->required()
                    ->default('active'),
            ]);
    }
}
