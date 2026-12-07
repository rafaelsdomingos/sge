<?php

namespace App\Filament\Resources\Coordinations;

use App\Filament\Resources\Coordinations\Pages\CreateCoordination;
use App\Filament\Resources\Coordinations\Pages\EditCoordination;
use App\Filament\Resources\Coordinations\Pages\ListCoordinations;
use App\Filament\Resources\Coordinations\Schemas\CoordinationForm;
use App\Filament\Resources\Coordinations\Tables\CoordinationsTable;
use App\Models\Coordination;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CoordinationResource extends Resource
{
    protected static ?string $model = Coordination::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $modelLabel = 'Coordenação';

    protected static ?string $pluralModelLabel = 'Coordenações';

    protected static string | UnitEnum | null $navigationGroup = 'Administração';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return CoordinationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoordinationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCoordinations::route('/'),
            'create' => CreateCoordination::route('/create'),
            'edit' => EditCoordination::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
