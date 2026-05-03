<?php

namespace App\Filament\Resources\Gallery\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            FileUpload::make('image')
                ->label('Image')
                ->disk('public')
                ->directory('gallery')
                ->image()
                ->imageEditor()
                ->required()
                ->columnSpanFull(),

            TextInput::make('sort_order')
                ->label('Display Order')
                ->numeric()
                ->default(0)
                ->helperText('Lower numbers appear first.'),
        ]);
    }
}
