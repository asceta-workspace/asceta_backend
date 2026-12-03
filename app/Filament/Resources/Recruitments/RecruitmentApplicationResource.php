<?php

namespace App\Filament\Resources\Recruitments;

use App\Filament\Resources\Recruitments\Pages\CreateRecruitmentApplication;
use App\Filament\Resources\Recruitments\Pages\EditRecruitmentApplication;
use App\Filament\Resources\Recruitments\Pages\ListRecruitmentApplications;
use App\Filament\Resources\Recruitments\Pages\ViewRecruitmentApplication;
use App\Filament\Resources\Recruitments\Schemas\RecruitmentApplicationForm;
use App\Filament\Resources\Recruitments\Schemas\RecruitmentApplicationInfolist;
use App\Filament\Resources\Recruitments\Tables\RecruitmentApplicationsTable;
use App\Models\RecruitmentApplication;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RecruitmentApplicationResource extends Resource
{
    protected static ?string $model = RecruitmentApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $navigationLabel = 'Recruitment';

    protected static ?string $pluralModelLabel = 'Recruitment Applications';

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function form(Schema $schema): Schema
    {
        return RecruitmentApplicationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RecruitmentApplicationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RecruitmentApplicationsTable::configure($table);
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
            'index' => ListRecruitmentApplications::route('/'),
            'create' => CreateRecruitmentApplication::route('/create'),
            'edit' => EditRecruitmentApplication::route('/{record}/edit'),
            'view' => ViewRecruitmentApplication::route('/{record}'),
        ];
    }
}
