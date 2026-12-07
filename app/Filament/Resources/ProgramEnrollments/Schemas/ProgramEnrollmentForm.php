<?php

namespace App\Filament\Resources\ProgramEnrollments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProgramEnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->relationship('student', 'name')
                    ->required(),
                Select::make('program_id')
                    ->relationship('program', 'name')
                    ->required(),
                Select::make('curriculum_id')
                    ->relationship('curriculum', 'name'),
                TextInput::make('program_track_id')
                    ->numeric(),
                Select::make('current_cycle_id')
                    ->relationship('currentCycle', 'name'),
                TextInput::make('registration_number'),
                DatePicker::make('enrolled_on')
                    ->required(),
                DatePicker::make('expected_end_on'),
                DatePicker::make('completed_on'),
                TextInput::make('status')
                    ->required()
                    ->default('active'),
            ]);
    }
}
