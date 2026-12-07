<?php

namespace App\Filament\Resources\SchoolClasses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SchoolClassForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('program_id')
                    ->relationship('program', 'name')
                    ->required(),
                Select::make('curriculum_id')
                    ->relationship('curriculum', 'name'),
                Select::make('start_cycle_id')
                    ->relationship('startCycle', 'name'),
                Select::make('academic_term_id')
                    ->relationship('academicTerm', 'name'),
                TextInput::make('name')
                    ->required(),
                TextInput::make('code'),
                TextInput::make('shift'),
                DatePicker::make('starts_on')
                    ->required(),
                TextInput::make('periods_count')
                    ->required()
                    ->numeric()
                    ->default(1),
                DatePicker::make('ends_on'),
                TextInput::make('capacity')
                    ->numeric(),
                DatePicker::make('enrollment_opens_on'),
                DatePicker::make('enrollment_closes_on'),
                TextInput::make('status')
                    ->required()
                    ->default('planned'),
            ]);
    }
}
