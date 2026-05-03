<?php

namespace App\Filament\Resources\Colleges\Schemas;

use App\Models\College;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CollegeForm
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
                        ->unique(College::class, 'slug', ignoreRecord: true),

                    RichEditor::make('about')
                        ->required()
                        ->columnSpanFull(),

                    FileUpload::make('photo')
                        ->label('College Photo')
                        ->disk('public')
                        ->directory('colleges/photos')
                        ->image()
                        ->nullable(),

                    TextInput::make('dean_name')
                        ->label("Dean's Name")
                        ->maxLength(255)
                        ->nullable(),

                    FileUpload::make('dean_photo')
                        ->label("Dean's Photo")
                        ->disk('public')
                        ->directory('colleges/deans')
                        ->image()
                        ->nullable(),

                    RichEditor::make('dean_about')
                        ->label('About the Dean')
                        ->columnSpanFull()
                        ->nullable(),
                ])->columnSpanFull(),
            ]);
    }
}
