<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DepartmentResource\Pages;
use App\Models\Department;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Resources\ParentResourceRegistration;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $navigationLabel = 'Departments';

    public static function getParentResourceRegistration(): ?ParentResourceRegistration
    {
        return CollegeResource::asParent()
            ->relationship('departments')
            ->inverseRelationship('college');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->live(debounce: 500)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),

            TextInput::make('slug')
                ->required()
                ->maxLength(255)
                ->unique(Department::class, 'slug', ignoreRecord: true),

            RichEditor::make('about')
                ->required()
                ->columnSpanFull(),

            TextInput::make('hod_name')
                ->label('HoD Name')
                ->maxLength(255)
                ->nullable(),

            FileUpload::make('hod_photo')
                ->label('HoD Photo')
                ->disk('public')
                ->directory('departments/hods')
                ->image()
                ->nullable(),

            RichEditor::make('hod_about')
                ->label('About the HoD')
                ->columnSpanFull()
                ->nullable(),

            RichEditor::make('adm_requirements')
                ->label('Admission Requirements')
                ->columnSpanFull()
                ->nullable(),

            RichEditor::make('dept_curriculum')
                ->label('Department Curriculum')
                ->columnSpanFull()
                ->nullable(),

            RichEditor::make('staff_profiles')
                ->label('Staff Profiles')
                ->columnSpanFull()
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('hod_name')
                    ->label('HoD')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDepartments::route('/'),
            'create' => Pages\CreateDepartment::route('/create'),
            'edit' => Pages\EditDepartment::route('/{record}/edit'),
        ];
    }
}
