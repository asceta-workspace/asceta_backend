<?php

namespace App\Filament\Resources\Forms\NceForms;

use App\Filament\Resources\Forms\NceForms\Pages\ListNceForms;
use App\Filament\Resources\Forms\NceForms\Pages\ViewNceForm;
use App\Filament\Resources\Forms\NceForms\Schemas\NceFormForm;
use App\Filament\Resources\Forms\NceForms\Schemas\NceFormInfolist;
use App\Filament\Resources\Forms\NceForms\Tables\NceFormsTable;
use App\Models\NceForm;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NceFormResource extends Resource
{
    protected static ?string $model = NceForm::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'NCE Forms';

    protected static ?string $pluralModelLabel = 'NCE Applications';

    protected static ?string $recordTitleAttribute = 'full_name';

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
        return NceFormForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return NceFormInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NceFormsTable::configure($table);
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
            'index' => ListNceForms::route('/'),
            'view' => ViewNceForm::route('/{record}'),
        ];
    }
}
