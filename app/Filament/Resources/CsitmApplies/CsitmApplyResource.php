<?php

namespace App\Filament\Resources\CsitmApplies;

use App\Filament\Resources\CsitmApplies\Pages\ListCsitmApplies;
use App\Filament\Resources\CsitmApplies\Pages\ViewCsitmApply;
use App\Filament\Resources\CsitmApplies\Schemas\CsitmApplyForm;
use App\Filament\Resources\CsitmApplies\Schemas\CsitmApplyInfolist;
use App\Filament\Resources\CsitmApplies\Tables\CsitmAppliesTable;
use App\Models\CsitmApply;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CsitmApplyResource extends Resource
{
    protected static ?string $model = CsitmApply::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?string $navigationLabel = 'CSITM';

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
        return CsitmApplyForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CsitmApplyInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CsitmAppliesTable::configure($table);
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
            'index' => ListCsitmApplies::route('/'),
            'view' => ViewCsitmApply::route('/{record}'),
        ];
    }
}
