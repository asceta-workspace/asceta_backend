<?php

namespace App\Filament\Resources\Forms\AccaddAuths;

use App\Filament\Resources\Forms\AccaddAuths\Pages\ListAccaddAuths;
use App\Filament\Resources\Forms\AccaddAuths\Tables\AccaddAuthsTable;
use App\Models\AccaddAuth;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AccaddAuthResource extends Resource
{
    protected static ?string $model = AccaddAuth::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?string $navigationLabel = 'ACCADD Accounts';

    protected static ?string $pluralModelLabel = 'ACCADD Accounts';

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return AccaddAuthsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAccaddAuths::route('/'),
        ];
    }
}
