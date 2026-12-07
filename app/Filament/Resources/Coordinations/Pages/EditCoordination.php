<?php

namespace App\Filament\Resources\Coordinations\Pages;

use App\Filament\Resources\Coordinations\CoordinationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditCoordination extends EditRecord
{
    protected static string $resource = CoordinationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
