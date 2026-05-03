<?php

namespace App\Filament\Resources\News\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('category')
                    ->maxLength(255),

                FileUpload::make('image_url')
                    ->label('Cover Image')
                    ->disk('public')
                    ->directory('news/images')
                    ->image()
                    ->nullable(),

                FileUpload::make('content')
                    ->label('Document (PDF / Word)')
                    ->disk('public')
                    ->directory('news/documents')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    ])
                    ->maxSize(10240)
                    ->required()
                    ->columnSpanFull(),

                Select::make('status')
                    ->options(['draft' => 'Draft', 'published' => 'Published'])
                    ->default('draft')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, ?string $state) {
                        if ($state === 'published' && ! $get('publish_date')) {
                            $set('publish_date', now());
                        }
                    }),

                DateTimePicker::make('publish_date')
                    ->label('Published Date')
                    ->visible(fn (Get $get) => $get('status') === 'published')
                    ->nullable(),

                Hidden::make('author_id')
                    ->default(fn () => auth()->id()),
            ]);
    }
}
