<?php

namespace App\Filament\Resources\ProgramEnrollments;

use App\Filament\Resources\ProgramEnrollments\Pages\CreateProgramEnrollment;
use App\Filament\Resources\ProgramEnrollments\Pages\EditProgramEnrollment;
use App\Filament\Resources\ProgramEnrollments\Pages\ListProgramEnrollments;
use App\Filament\Resources\ProgramEnrollments\Schemas\ProgramEnrollmentForm;
use App\Filament\Resources\ProgramEnrollments\Tables\ProgramEnrollmentsTable;
use App\Models\ProgramEnrollment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProgramEnrollmentResource extends Resource
{
    protected static ?string $model = ProgramEnrollment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ProgramEnrollmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgramEnrollmentsTable::configure($table);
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
            'index' => ListProgramEnrollments::route('/'),
            'create' => CreateProgramEnrollment::route('/create'),
            'edit' => EditProgramEnrollment::route('/{record}/edit'),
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
