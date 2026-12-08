<?php

namespace App\Filament\Resources\Pde;

use App\Filament\Resources\Pde\Pages\EditPdeApplication;
use App\Filament\Resources\Pde\Pages\ListPdeApplications;
use App\Filament\Resources\Pde\Pages\ViewPdeApplication;
use App\Filament\Resources\Pde\Schemas\PdeApplicationForm;
use App\Filament\Resources\Pde\Schemas\PdeApplicationInfolist;
use App\Filament\Resources\Pde\Tables\PdeApplicationsTable;
use App\Models\PdeApplication;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PdeApplicationResource extends Resource
{
    protected static ?string $model = PdeApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'PDE Applications';

    protected static ?string $modelLabel = 'PDE Application';

    protected static ?string $pluralModelLabel = 'PDE Applications';

    protected static ?string $recordTitleAttribute = 'application_id';

    public static function form(Schema $schema): Schema
    {
        return PdeApplicationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PdeApplicationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PdeApplicationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPdeApplications::route('/'),
            'edit' => EditPdeApplication::route('/{record}/edit'),
            'view' => ViewPdeApplication::route('/{record}'),
        ];
    }
}
