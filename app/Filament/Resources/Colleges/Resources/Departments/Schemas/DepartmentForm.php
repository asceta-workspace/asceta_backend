<?php

namespace App\Filament\Resources\Colleges\Resources\Departments\Schemas;

use App\Models\Department;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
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

                    FileUpload::make('photo')
                        ->label('Department Photo')
                        ->disk('public')
                        ->directory('departments/photos')
                        ->image()
                        ->nullable(),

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

                    Repeater::make('adm_requirements')
                        ->label('Admission Requirements')
                        ->schema([
                            TextInput::make('title')
                                ->label('Section Title')
                                ->required()
                                ->placeholder('e.g. ND Requirements, HND Requirements'),

                            RichEditor::make('content')
                                ->label('Requirements')
                                ->required()
                                ->columnSpanFull(),
                        ])
                        ->addActionLabel('Add Requirement Section')
                        ->columnSpanFull()
                        ->nullable()
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),

                    Repeater::make('dept_curriculum')
                        ->label('Department Curriculum')
                        ->schema([
                            TextInput::make('level')
                                ->label('Level')
                                ->required()
                                ->placeholder('e.g. ND 1, ND 2, HND 1, HND 2'),

                            RichEditor::make('first_semester')
                                ->label('First Semester Courses')
                                ->required()
                                ->columnSpanFull(),

                            RichEditor::make('second_semester')
                                ->label('Second Semester Courses')
                                ->required()
                                ->columnSpanFull(),
                        ])
                        ->addActionLabel('Add Curriculum Level')
                        ->columnSpanFull()
                        ->nullable()
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['level'] ?? null),

                    RichEditor::make('staff_profiles')
                        ->label('Staff Profiles')
                        ->columnSpanFull()
                        ->nullable(),
                ])->columnSpanFull(),
            ]);
    }
}
