<?php

namespace App\Filament\Resources\News\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                    TextInput::make('title')
                        ->required(),
                    RichEditor::make('content')
                        ->required()
                        ->columnSpanFull(),
                    FileUpload::make('image_url')
                        ->image(),
                    TextInput::make('category'),
                    Select::make('status')
                        ->options(['draft' => 'Draft', 'published' => 'Published'])
                        ->default('draft')
                        ->required(),
                    DateTimePicker::make('publish_date'),
                    Hidden::make('author_id')
                        ->default(fn() => auth()->id()),
                ]);
    }
}
