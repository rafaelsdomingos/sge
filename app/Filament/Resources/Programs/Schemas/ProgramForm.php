<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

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
                TextInput::make('program_type_id')
                    ->required()
                    ->numeric(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('code'),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('cycle_type')
                    ->required(),
                TextInput::make('custom_cycle_days')
                    ->numeric(),
                TextInput::make('enrollment_mode')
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
