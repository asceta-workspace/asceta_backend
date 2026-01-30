<?php

namespace App\Filament\Resources\Admissions;

use App\Filament\Resources\Admissions\Pages\ListAdmissionForms;
use App\Filament\Resources\Admissions\Pages\ViewAdmissionForm;
use App\Filament\Resources\Admissions\Schemas\AdmissionFormInfolist;
use App\Filament\Resources\Admissions\Tables\AdmissionFormsTable;
use App\Models\AdmissionForm;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AdmissionResource extends Resource
{
    protected static ?string $model = AdmissionForm::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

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

    public static function infolist(Schema $schema): Schema
    {
        return AdmissionFormInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdmissionFormsTable::configure($table);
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
            'index' => ListAdmissionForms::route('/'),
            'view' => ViewAdmissionForm::route('/{record}'),
        ];
    }
}
