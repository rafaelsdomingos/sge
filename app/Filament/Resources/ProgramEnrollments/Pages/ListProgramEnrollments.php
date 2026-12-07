<?php

namespace App\Filament\Resources\ProgramEnrollments\Pages;

use App\Filament\Resources\ProgramEnrollments\ProgramEnrollmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgramEnrollments extends ListRecords
{
    protected static string $resource = ProgramEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
