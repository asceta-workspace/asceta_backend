<?php

namespace App\Filament\Resources\StudentGov\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SugForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(150),

                    TextInput::make('position')
                        ->label('Office')
                        ->required()
                        ->maxLength(150)
                        ->placeholder('e.g. President, Secretary General'),

                    TextInput::make('department')
                        ->maxLength(150),

                    TextInput::make('level')
                        ->maxLength(50)
                        ->placeholder('e.g. HND 2'),

                    TextInput::make('phone')
                        ->tel()
                        ->maxLength(20),

                    TextInput::make('email')
                        ->email()
                        ->maxLength(150),

                    TextInput::make('tenure')
                        ->label('Tenure')
                        ->maxLength(50)
                        ->placeholder('e.g. 2025/2026 session'),

                    FileUpload::make('image_url')
                        ->label('Photo')
                        ->disk('public')
                        ->directory('sug/photos')
                        ->image()
                        ->nullable(),

                    Textarea::make('bio')
                        ->label('Biography')
                        ->rows(4)
                        ->columnSpanFull(),

                    TextInput::make('sort_order')
                        ->label('Sort Order')
                        ->numeric()
                        ->default(0),

                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),
                ])->columnSpanFull(),
            ]);
    }
}
