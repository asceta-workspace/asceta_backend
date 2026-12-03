<?php

namespace App\Filament\Resources\StudentGov;

use App\Filament\Resources\StudentGov\Pages\CreateSug;
use App\Filament\Resources\StudentGov\Pages\EditSug;
use App\Filament\Resources\StudentGov\Pages\ListSugs;
use App\Filament\Resources\StudentGov\Schemas\SugForm;
use App\Filament\Resources\StudentGov\Tables\SugsTable;
use App\Models\Sug;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SugResource extends Resource
{
    protected static ?string $model = Sug::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'SUG';

    protected static ?string $pluralModelLabel = 'SUG Executives';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SugForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SugsTable::configure($table);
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
            'index' => ListSugs::route('/'),
            'create' => CreateSug::route('/create'),
            'edit' => EditSug::route('/{record}/edit'),
        ];
    }
}
