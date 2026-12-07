<?php

namespace App\Filament\Resources\Coordinations\Pages;

use App\Filament\Resources\Coordinations\CoordinationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCoordinations extends ListRecords
{
    protected static string $resource = CoordinationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
