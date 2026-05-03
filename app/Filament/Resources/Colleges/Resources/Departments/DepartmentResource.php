<?php

namespace App\Filament\Resources\Colleges\Resources\Departments;

use App\Filament\Resources\Colleges\CollegeResource;
use App\Filament\Resources\Colleges\Resources\Departments\Pages\CreateDepartment;
use App\Filament\Resources\Colleges\Resources\Departments\Pages\EditDepartment;
use App\Filament\Resources\Colleges\Resources\Departments\Schemas\DepartmentForm;
use App\Filament\Resources\Colleges\Resources\Departments\Tables\DepartmentsTable;
use App\Models\Department;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = CollegeResource::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return DepartmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DepartmentsTable::configure($table);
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
            'create' => CreateDepartment::route('/create'),
            'edit' => EditDepartment::route('/{record}/edit'),
        ];
    }
}
