<?php

namespace App\Filament\Resources\TetfundPublications;

use App\Filament\Resources\TetfundPublications\Pages\CreateTetfundPublication;
use App\Filament\Resources\TetfundPublications\Pages\EditTetfundPublication;
use App\Filament\Resources\TetfundPublications\Pages\ListTetfundPublications;
use App\Filament\Resources\TetfundPublications\Schemas\TetfundPublicationForm;
use App\Filament\Resources\TetfundPublications\Tables\TetfundPublicationsTable;
use App\Models\TetfundPublication;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TetfundPublicationResource extends Resource
{
    protected static ?string $model = TetfundPublication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'TETFund';

    protected static ?string $modelLabel = 'TETFund upload';

    protected static ?string $pluralModelLabel = 'TETFund';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return TetfundPublicationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TetfundPublicationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTetfundPublications::route('/'),
            'create' => CreateTetfundPublication::route('/create'),
            'edit' => EditTetfundPublication::route('/{record}/edit'),
        ];
    }
}
