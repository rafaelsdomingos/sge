<?php

namespace App\Filament\Resources\ProgramTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProgramTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('default_cycle_type'),
                TextInput::make('default_enrollment_mode'),
                Toggle::make('uses_cycles')
                    ->required(),
                Toggle::make('uses_curriculum')
                    ->required(),
            ]);
    }
}
