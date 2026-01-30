<?php

namespace App\Filament\Resources\AccadApplies;

use App\Filament\Resources\AccadApplies\Pages\ListAccadApplies;
use App\Filament\Resources\AccadApplies\Pages\ViewAccadApply;
use App\Filament\Resources\AccadApplies\Schemas\AccadApplyForm;
use App\Filament\Resources\AccadApplies\Schemas\AccadApplyInfolist;
use App\Filament\Resources\AccadApplies\Tables\AccadAppliesTable;
use App\Models\AccadApply;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AccadApplyResource extends Resource
{
    protected static ?string $model = AccadApply::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $navigationLabel = 'Accad';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return AccadApplyForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AccadApplyInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AccadAppliesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\Payments\PaymentResource\RelationManagers\PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAccadApplies::route('/'),
            'view' => ViewAccadApply::route('/{record}'),
        ];
    }
}
